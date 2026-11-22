<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $qty) {
            if (! isset($products[$productId])) {
                continue;
            }

            $product = $products[$productId];
            $itemSubtotal = $product->price * $qty;
            $subtotal += $itemSubtotal;

            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $itemSubtotal,
            ];
        }

        if (empty($items)) {
            session()->forget('cart');

            return redirect()->route('cart.index')
                ->with('error', 'Produk di keranjang sudah tidak tersedia.');
        }

        $shippingServices = ShippingService::where('is_active', true)
            ->orderBy('cost')
            ->get();

        return view('checkout.index', compact('items', 'subtotal', 'shippingServices'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        $data = $request->validated();

        try {
            $order = DB::transaction(function () use ($data, $cart) {
                $shipping = ShippingService::where('id', $data['shipping_service_id'])
                    ->where('is_active', true)
                    ->firstOrFail();

                // Kunci baris produk (pessimistic lock) untuk mencegah stok minus saat transaksi bersamaan
                $products = Product::whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $orderItemsPayload = [];

                foreach ($cart as $productId => $qty) {
                    $product = $products->get($productId);

                    if (! $product || ! $product->is_active) {
                        throw new RuntimeException('Salah satu produk di keranjang sudah tidak tersedia.');
                    }

                    if ($qty > $product->stock) {
                        throw new RuntimeException("Stok produk \"{$product->name}\" tidak mencukupi (sisa: {$product->stock}).");
                    }

                    $lineSubtotal = $product->price * $qty;
                    $subtotal += $lineSubtotal;

                    $orderItemsPayload[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'qty' => $qty,
                        'subtotal' => $lineSubtotal,
                    ];

                    $product->decrement('stock', $qty);
                }

                $order = Order::create([
                    'order_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                    'user_id' => Auth::id(),
                    'shipping_service_id' => $shipping->id,
                    'recipient_name' => $data['recipient_name'],
                    'recipient_phone' => $data['recipient_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shipping->cost,
                    'total' => $subtotal + $shipping->cost,
                    'status' => 'pending',
                    'notes' => $data['notes'] ?? null,
                ]);

                $order->items()->createMany($orderItemsPayload);

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');
    }
}
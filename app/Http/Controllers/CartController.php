<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $productId => $qty) {
            if (! isset($products[$productId])) {
                continue;
            }

            $product = $products[$productId];
            $subtotal = $product->price * $qty;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Produk tidak tersedia atau stok habis.');
        }

        $data = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
        ]);

        $qtyToAdd = $data['qty'] ?? 1;
        $cart = session('cart', []);
        $currentQty = $cart[$product->id] ?? 0;
        $newQty = $currentQty + $qtyToAdd;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi. Maksimal tersedia: {$product->stock}.");
        }

        $cart[$product->id] = $newQty;
        session(['cart' => $cart]);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ]);

        $cart = session('cart', []);

        if ($data['qty'] === 0) {
            unset($cart[$product->id]);
            session(['cart' => $cart]);

            return back()->with('success', 'Item dihapus dari keranjang.');
        }

        if ($data['qty'] > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi. Maksimal tersedia: {$product->stock}.");
        }

        $cart[$product->id] = $data['qty'];
        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
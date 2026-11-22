@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
        <div>
            <div class="eyebrow">Invoice Transaksi</div>
            <h1 style="margin:0;">{{ $order->order_number }}</h1>
        </div>
        <a href="{{ route('orders.index') }}" class="btn-light">← Semua Pesanan</a>
    </div>

    <div class="card" style="padding:1.25rem; margin-bottom:1.25rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem;">
        <div>
            <div style="font-size:0.85rem; color:#6b7280;">Status Pesanan</div>
            <div style="margin-top:0.25rem;"><span class="badge">{{ $order->status_label }}</span></div>
            <div style="font-size:0.85rem; color:#6b7280; margin-top:0.75rem;">Tanggal Transaksi</div>
            <div>{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
        </div>

        <div>
            <div style="font-size:0.85rem; color:#6b7280;">Penerima & Alamat Pengiriman</div>
            <div style="font-weight:600; margin-top:0.25rem;">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</div>
            <div style="font-size:0.9rem; margin-top:0.25rem;">{{ $order->shipping_address }}</div>
        </div>

        <div>
            <div style="font-size:0.85rem; color:#6b7280;">Layanan Ekspedisi</div>
            <div style="font-weight:600; margin-top:0.25rem;">{{ $order->shippingService->name ?? '-' }}</div>
            @if($order->notes)
                <div style="font-size:0.85rem; color:#6b7280; margin-top:0.75rem;">Catatan</div>
                <div style="font-size:0.9rem;">{{ $order->notes }}</div>
            @endif
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Qty</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->product_name }}</strong></td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td style="text-align:right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;">Subtotal Produk</td>
                    <td style="text-align:right;">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right;">Ongkos Kirim</td>
                    <td style="text-align:right;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right;"><strong>Total Pembayaran</strong></td>
                    <td style="text-align:right;"><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
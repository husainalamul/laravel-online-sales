@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
        <div>
            <div class="eyebrow">Riwayat Transaksi</div>
            <h1 style="margin:0;">Pesanan Saya</h1>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn-light">← Kembali ke Katalog</a>
    </div>

    @if($orders->isEmpty())
        <div class="card" style="padding:2rem; text-align:center;">
            <p style="margin-bottom:1rem;">Kamu belum memiliki riwayat pesanan.</p>
            <a href="{{ route('catalog.index') }}" class="btn">Mulai Belanja</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Ekspedisi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $order->shippingService->name ?? '-' }}</td>
                            <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                            <td><span class="badge">{{ $order->status_label }}</span></td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn-light">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem;">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
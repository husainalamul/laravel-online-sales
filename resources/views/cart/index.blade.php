@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
        <div>
            <div class="eyebrow">Belanja</div>
            <h1 style="margin:0;">Keranjang Belanja</h1>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn-light">← Lanjut Belanja</a>
    </div>

    @if (empty($items))
        <div class="card" style="padding:2rem; text-align:center;">
            <p style="margin-bottom:1rem;">Keranjang belanja kamu masih kosong.</p>
            <a href="{{ route('catalog.index') }}" class="btn">Jelajahi Produk</a>
        </div>
    @else
        <div class="card" style="overflow-x:auto; margin-bottom:1.25rem;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid #e5e7eb; text-align:left;">
                        <th style="padding:0.75rem;">Produk</th>
                        <th style="padding:0.75rem;">Harga</th>
                        <th style="padding:0.75rem;">Jumlah</th>
                        <th style="padding:0.75rem;">Subtotal</th>
                        <th style="padding:0.75rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        @php($product = $item['product'])
                        <tr style="border-bottom:1px solid #f3f4f6;">
                            <td style="padding:0.75rem;">
                                <a href="{{ route('catalog.show', $product->slug) }}" style="font-weight:600;">
                                    {{ $product->name }}
                                </a>
                                <div style="font-size:0.85rem; color:#6b7280;">
                                    Stok tersedia: {{ $product->stock }}
                                </div>
                            </td>
                            <td style="padding:0.75rem;">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td style="padding:0.75rem;">
                                <form method="POST" action="{{ route('cart.update', $product) }}" style="display:flex; gap:0.4rem; align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="qty"
                                        value="{{ $item['qty'] }}"
                                        min="0"
                                        max="{{ $product->stock }}"
                                        style="width:70px;"
                                        required
                                    >
                                    <button type="submit" class="btn-light">Ubah</button>
                                </form>
                            </td>
                            <td style="padding:0.75rem; font-weight:600;">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </td>
                            <td style="padding:0.75rem;">
                                <form method="POST" action="{{ route('cart.remove', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card" style="padding:1.25rem; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:1rem;">
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-light">Kosongkan Keranjang</button>
            </form>

            <div style="display:flex; align-items:center; gap:1.25rem;">
                <div>
                    <span style="color:#6b7280;">Total Belanja:</span>
                    <strong style="font-size:1.25rem; margin-left:0.35rem;">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </strong>
                </div>

                @if (Route::has('checkout.index'))
                    <a href="{{ route('checkout.index') }}" class="btn">Lanjut Checkout →</a>
                @else
                    <span class="btn" style="opacity:0.6; cursor:not-allowed;">Checkout (M6)</span>
                @endif
            </div>
        </div>
    @endif
@endsection
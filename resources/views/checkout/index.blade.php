@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
        <div>
            <div class="eyebrow">Penyelesaian Belanja</div>
            <h1 style="margin:0">Checkout Pesanan</h1>
        </div>
        <a href="{{ route('cart.index') }}" class="btn-light">← Kembali ke Keranjang</a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:1.25rem;align-items:start">
        <div class="card" style="padding:1.25rem">
            <h2 style="margin-top:0">Alamat & Pengiriman</h2>

            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                <div style="margin-bottom:0.9rem">
                    <label for="recipient_name">Nama Penerima</label>
                    <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required>
                    @error('recipient_name') <small style="color:#b91c1c">{{ $message }}</small> @enderror
                </div>

                <div style="margin-bottom:0.9rem">
                    <label for="recipient_phone">Nomor Telepon / WhatsApp</label>
                    <input id="recipient_phone" type="text" name="recipient_phone" value="{{ old('recipient_phone') }}" placeholder="08xxxxxxxxxx" required>
                    @error('recipient_phone') <small style="color:#b91c1c">{{ $message }}</small> @enderror
                </div>

                <div style="margin-bottom:0.9rem">
                    <label for="shipping_address">Alamat Lengkap</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" required>{{ old('shipping_address') }}</textarea>
                    @error('shipping_address') <small style="color:#b91c1c">{{ $message }}</small> @enderror
                </div>

                <div style="margin-bottom:0.9rem">
                    <label for="shipping_service_id">Layanan Ekspedisi</label>
                    <select id="shipping_service_id" name="shipping_service_id" required>
                        <option value="">-- Pilih Ekspedisi --</option>
                        @foreach($shippingServices as $service)
                            <option value="{{ $service->id }}" @selected(old('shipping_service_id') == $service->id)>
                                {{ $service->name }} — Rp {{ number_format($service->cost, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('shipping_service_id') <small style="color:#b91c1c">{{ $message }}</small> @enderror
                </div>

                <div style="margin-bottom:1.1rem">
                    <label for="notes">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    @error('notes') <small style="color:#b91c1c">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn">Buat Pesanan</button>
            </form>
        </div>

        <div class="card" style="padding:1.25rem">
            <h2 style="margin-top:0">Ringkasan Item</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>{{ $item['product']->name }}</td>
                                <td>{{ $item['qty'] }}</td>
                                <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"><strong>Subtotal Produk</strong></td>
                            <td><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p style="font-size:0.85rem;margin-top:0.75rem">Ongkos kirim akan ditambahkan otomatis sesuai ekspedisi yang dipilih.</p>
        </div>
    </div>
@endsection
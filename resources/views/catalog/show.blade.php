@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="card">
        <div class="row" style="align-items:flex-start">
            @if ($product->image_path)
                <img
                    src="{{ asset('storage/' . $product->image_path) }}"
                    alt="{{ $product->name }}"
                    style="width:280px;max-width:100%;border-radius:8px"
                >
            @endif

            <div style="flex:1;min-width:240px">
                <small>{{ $product->category?->name }} | SKU {{ $product->sku }}</small>
                <h1>{{ $product->name }}</h1>
                <p><strong>Rp{{ number_format($product->price, 2, ',', '.') }}</strong></p>
                <p>Stok tersedia: {{ $product->stock }}</p>
                <p>{{ $product->description }}</p>

                @if ($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="row">
                        @csrf
                        <label>
                            Jumlah
                            <input
                                class="input"
                                type="number"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ $product->stock }}"
                            >
                        </label>
                        <button class="btn">Tambah ke Keranjang</button>
                    </form>
                @else
                    <p><strong>Stok habis.</strong></p>
                @endif
            </div>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <h2>Produk Terkait</h2>
        <div class="grid">
            @foreach ($relatedProducts as $related)
                <div class="card">
                    <h3>
                        <a href="{{ route('catalog.show', $related->slug) }}">{{ $related->name }}</a>
                    </h3>
                    <p>Rp{{ number_format($related->price, 2, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    @endif
@endsection
@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
    <h1>Katalog Produk</h1>

    <div class="card">
        <form class="row" method="GET" action="{{ route('catalog.index') }}">
            <label>
                Cari
                <input class="input" name="q" value="{{ request('q') }}" placeholder="Nama atau SKU">
            </label>

            <label>
                Kategori
                <select name="category">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Harga Min
                <input class="input" type="number" name="min_price" value="{{ request('min_price') }}" min="0">
            </label>

            <label>
                Harga Max
                <input class="input" type="number" name="max_price" value="{{ request('max_price') }}" min="0">
            </label>

            <label>
                Urutkan
                <select name="sort">
                    <option value="">Terbaru</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
                </select>
            </label>

            <label>
                <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>
                Stok tersedia
            </label>

            <button class="btn">Filter</button>
        </form>
    </div>

    <div class="grid">
        @forelse ($products as $product)
            <div class="card">
                @if ($product->image_path)
                    <img
                        src="{{ asset('storage/' . $product->image_path) }}"
                        alt="{{ $product->name }}"
                        style="width:100%;height:180px;object-fit:cover;border-radius:6px"
                    >
                @endif

                <small>{{ $product->category?->name }}</small>
                <h3>
                    <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                </h3>
                <p><strong>Rp{{ number_format($product->price, 2, ',', '.') }}</strong></p>
                <p>Stok: {{ $product->stock }}</p>
            </div>
        @empty
            <div class="card">Produk tidak ditemukan.</div>
        @endforelse
    </div>

    {{ $products->links() }}
@endsection
@extends('layouts.app')

@section('title', 'Katalog Peralatan')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row align-items-end g-3 mb-4">
        <div class="col-lg-5">
            <p class="text-primary fw-semibold mb-1">Sewa mudah, hasil maksimal</p>
            <h1 class="display-6 fw-bold mb-1">Katalog Peralatan</h1>
            <p class="text-secondary mb-0">Temukan perlengkapan foto dan video untuk kebutuhan Anda.</p>
        </div>
        <div class="col-lg-7">
            <form action="{{ route('katalog') }}" method="GET" class="row g-2">
                <div class="col-sm">
                    <label class="visually-hidden" for="q">Cari barang</label>
                    <input id="q" name="q" type="search" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau kode barang">
                </div>
                <div class="col-sm-4">
                    <label class="visually-hidden" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($kategoriList as $kategori)
                            <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Cari</button>
                    <a class="btn btn-outline-secondary" href="{{ route('katalog') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if ($barangs->isEmpty())
        <div class="text-center rounded bg-white border py-5">
            <h2 class="h4">Barang tidak ditemukan</h2>
            <p class="text-secondary mb-0">Coba kata kunci atau kategori yang berbeda.</p>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach ($barangs as $barang)
                <div class="col">
                    <article class="card h-100 border-0 shadow-sm">
                        @if ($barang->foto)
                            <img src="{{ asset('storage/'.$barang->foto) }}" class="card-img-top product-photo" alt="{{ $barang->nama }}">
                        @else
                            <div class="photo-placeholder d-flex align-items-center justify-content-center">Tanpa foto</div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light">{{ $barang->kategori }}</span>
                                <span class="badge {{ $barang->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $barang->stok > 0 ? 'Tersedia' : 'Habis' }}</span>
                            </div>
                            <small class="text-secondary">{{ $barang->kode }}</small>
                            <h2 class="h6 fw-bold mt-1">{{ $barang->nama }}</h2>
                            <p class="text-primary fw-semibold mt-auto mb-1">{{ $barang->tarif_format }} / hari</p>
                            <p class="small text-secondary mb-3">Sisa stok: {{ $barang->stok }} unit</p>
                            @auth
                                <a href="{{ route('transaksi.create', ['barang' => $barang->id]) }}" class="btn btn-sm {{ $barang->stok > 0 ? 'btn-primary' : 'btn-outline-secondary disabled' }}" @if ($barang->stok < 1) aria-disabled="true" tabindex="-1" @endif>Sewa</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-sm {{ $barang->stok > 0 ? 'btn-outline-primary' : 'btn-outline-secondary disabled' }}" @if ($barang->stok < 1) aria-disabled="true" tabindex="-1" @endif>Login untuk sewa</a>
                            @endauth
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $barangs->links() }}</div>
    @endif
</div>
@endsection

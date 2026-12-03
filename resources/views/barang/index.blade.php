@extends('layouts.admin')

@section('title', 'Data Barang')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">Master data</p>
            <h1 class="h2 mb-0">Daftar Barang</h1>
        </div>
        <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">Tambah Barang</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Tarif / hari</th><th>Stok</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr>
                            <td>
                                @if ($barang->foto)
                                    <img src="{{ asset('storage/'.$barang->foto) }}" alt="{{ $barang->nama }}" width="64" height="48" class="rounded object-fit-cover">
                                @else
                                    <span class="small text-secondary">Tanpa foto</span>
                                @endif
                            </td>
                            <td>{{ $barang->kode }}</td>
                            <td class="fw-semibold">{{ $barang->nama }}</td>
                            <td>{{ $barang->kategori }}</td>
                            <td>{{ $barang->tarif_format }}</td>
                            <td>{{ $barang->stok }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.barang.edit', $barang) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.barang.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-secondary">Belum ada data barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $barangs->links() }}</div>
</div>
@endsection

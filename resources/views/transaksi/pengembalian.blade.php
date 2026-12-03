@extends('layouts.app')

@section('title', 'Pengembalian Barang')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">Area petugas</p>
            <h1 class="h2 mb-0">Pengembalian Barang</h1>
        </div>
        <a href="{{ route('transaksi.create') }}" class="btn btn-outline-primary">Buat Penyewaan</a>
    </div>

    @if ($errors->has('status'))
        <div class="alert alert-danger">{{ $errors->first('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Penyewa</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Rencana Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                        <tr>
                            <td class="text-nowrap">{{ $trx->no_transaksi }}</td>
                            <td>{{ $trx->nama_penyewa }}</td>
                            <td>{{ $trx->barang->nama }}</td>
                            <td>{{ $trx->jumlah }}</td>
                            <td class="text-nowrap">{{ $trx->tgl_kembali_rencana->format('d/m/Y') }}</td>
                            <td>
                                <form action="{{ route('petugas.transaksi.kembalikan', $trx) }}" method="POST" onsubmit="return confirm('Proses pengembalian barang ini?')">
                                    @csrf
                                    <button class="btn btn-sm btn-success" type="submit">Kembalikan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-secondary">Tidak ada transaksi yang menunggu pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $transaksi->links() }}</div>
</div>
@endsection

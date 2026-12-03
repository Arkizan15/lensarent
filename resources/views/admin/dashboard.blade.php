@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">Area administrator</p>
            <h1 class="h2 mb-0">Dashboard</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-primary">Kelola Barang</a>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-primary">Semua Transaksi</a>
        </div>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Transaksi Terbaru</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Penyewa</th>
                        <th>Barang</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                        <tr>
                            <td class="text-nowrap">{{ $trx->no_transaksi }}</td>
                            <td class="text-nowrap">{{ $trx->tgl_sewa->format('d/m/Y') }}</td>
                            <td>{{ $trx->nama_penyewa }}</td>
                            <td>{{ $trx->barang->nama }}</td>
                            <td class="text-nowrap">{{ $trx->total_format }}</td>
                            <td><span class="badge {{ $trx->status === 'disewa' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($trx->status) }}</span></td>
                            <td><a href="{{ route('transaksi.nota', $trx) }}" class="btn btn-sm btn-outline-primary">Nota</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-secondary">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-3">{{ $transaksi->links() }}</div>
</div>
@endsection

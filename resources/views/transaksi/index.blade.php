@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">Laporan penyewaan</p>
            <h1 class="h2 mb-0">Riwayat Transaksi</h1>
        </div>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">Buat Penyewaan</a>
    </div>
    <form method="GET" action="{{ route('admin.transaksi.index') }}" class="card card-body border-0 shadow-sm mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-sm-4 col-lg-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="disewa" @selected(request('status') === 'disewa')>Disewa</option>
                    <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
                </select>
            </div>
            <div class="col-sm-4 col-lg-3">
                <label for="dari" class="form-label">Tanggal dari</label>
                <input id="dari" name="dari" type="date" value="{{ request('dari') }}" class="form-control">
            </div>
            <div class="col-sm-4 col-lg-3">
                <label for="sampai" class="form-label">Tanggal sampai</label>
                <input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}" class="form-control">
            </div>
            <div class="col-lg-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>
    <div class="alert alert-success d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Total Pendapatan sesuai filter</span>
        <span class="fs-5 fw-bold">{{ 'Rp '.number_format($omset, 0, ',', '.') }}</span>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>No. Transaksi</th><th>Tgl sewa</th><th>Penyewa</th><th>Barang</th><th>Jumlah</th><th>Durasi</th><th>Total</th><th>Rencana kembali</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                        <tr>
                            <td class="text-nowrap">{{ $trx->no_transaksi }}</td>
                            <td class="text-nowrap">{{ $trx->tgl_sewa->format('d/m/Y') }}</td>
                            <td>{{ $trx->nama_penyewa }}</td>
                            <td>{{ $trx->barang->nama }}</td>
                            <td>{{ $trx->jumlah }}</td>
                            <td>{{ $trx->durasi }} hari</td>
                            <td class="text-nowrap">{{ $trx->total_format }}</td>
                            <td class="text-nowrap">{{ $trx->tgl_kembali_rencana->format('d/m/Y') }}</td>
                            <td><span class="badge {{ $trx->status === 'disewa' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($trx->status) }}</span></td>
                            <td class="text-nowrap">
                                <a href="{{ route('transaksi.nota', $trx) }}" class="btn btn-sm btn-outline-primary">Nota</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-center py-4 text-secondary">Belum ada transaksi yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $transaksi->links() }}</div>
</div>
@endsection

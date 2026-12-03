@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')

@section('title', 'Nota '.$transaksi->no_transaksi)

@push('styles')
<style>
    @media print {
        body * { visibility: hidden; }
        .nota-print-area, .nota-print-area * { visibility: visible; }
        .nota-print-area {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            max-width: none !important;
            margin: 0 !important;
            border: 0 !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-end gap-2 mb-3">
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">Kembali</a>
        @else
            <a href="{{ route('transaksi.create') }}" class="btn btn-outline-secondary">Sewa Lagi</a>
        @endif
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Nota</button>
    </div>
    <article class="card border-0 shadow-sm mx-auto nota-print-area" style="max-width: 800px;">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between gap-3 border-bottom pb-4 mb-4">
                <div>
                    <h1 class="h2 fw-bold text-primary mb-1">LensaRent</h1>
                    <p class="text-secondary mb-0">Nota penyewaan peralatan</p>
                </div>
                <div class="text-md-end">
                    <div class="text-secondary small">Nomor transaksi</div>
                    <div class="h5 mb-0">{{ $transaksi->no_transaksi }}</div>
                    <div class="small text-secondary">{{ $transaksi->tgl_sewa->translatedFormat('d F Y') }}</div>
                </div>
            </div>
            <h2 class="h5 mb-3">Informasi Penyewa</h2>
            <dl class="row mb-4">
                <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $transaksi->nama_penyewa }}</dd>
                <dt class="col-sm-4">Nomor HP</dt><dd class="col-sm-8">{{ $transaksi->no_hp }}</dd>
                <dt class="col-sm-4">Petugas</dt><dd class="col-sm-8">{{ $transaksi->user->name }}</dd>
            </dl>
            <h2 class="h5 mb-3">Rincian Sewa</h2>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light"><tr><th>Barang</th><th>Tarif / hari</th><th>Jumlah</th><th>Durasi</th><th>Total</th></tr></thead>
                    <tbody><tr>
                        <td>{{ $transaksi->barang->nama }}<br><small class="text-secondary">{{ $transaksi->barang->kode }}</small></td>
                        <td>{{ 'Rp '.number_format($transaksi->tarif_saat_sewa, 0, ',', '.') }}</td>
                        <td>{{ $transaksi->jumlah }} unit</td>
                        <td>{{ $transaksi->durasi }} hari</td>
                        <td class="fw-bold">{{ $transaksi->total_format }}</td>
                    </tr></tbody>
                </table>
            </div>
            <dl class="row mt-4 mb-0">
                <dt class="col-sm-4">Tanggal kembali rencana</dt><dd class="col-sm-8">{{ $transaksi->tgl_kembali_rencana->translatedFormat('d F Y') }}</dd>
                <dt class="col-sm-4">Tanggal kembali aktual</dt><dd class="col-sm-8">{{ $transaksi->tgl_kembali_aktual?->translatedFormat('d F Y') ?? 'Belum dikembalikan' }}</dd>
                <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ ucfirst($transaksi->status) }}</dd>
            </dl>
            <p class="text-center text-secondary border-top pt-4 mt-4 mb-0">Terima kasih telah menggunakan layanan LensaRent.</p>
        </div>
    </article>
</div>
@endsection

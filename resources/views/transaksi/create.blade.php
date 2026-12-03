@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')

@section('title', 'Penyewaan Baru')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.transaksi.index') }}" class="text-decoration-none">&larr; Riwayat transaksi</a>
        @else
            <a href="{{ route('katalog') }}" class="text-decoration-none">&larr; Katalog barang</a>
        @endif
        <h1 class="h2 mt-2">Form Penyewaan Baru</h1>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form action="{{ route('transaksi.store') }}" method="POST" id="rental-form">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_penyewa" class="form-label">Nama penyewa</label>
                    <input id="nama_penyewa" name="nama_penyewa" value="{{ old('nama_penyewa') }}" maxlength="100" class="form-control @error('nama_penyewa') is-invalid @enderror" required>
                    @error('nama_penyewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="no_hp" class="form-label">Nomor HP</label>
                    <input id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="20" class="form-control @error('no_hp') is-invalid @enderror" required>
                    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label for="barang_id" class="form-label">Barang</label>
                    <select id="barang_id" name="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                        <option value="" data-stok="0" data-tarif="0">Pilih barang</option>
                        @foreach ($barangs as $barang)
                            <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}" data-tarif="{{ $barang->tarif_per_hari }}" @selected((string) old('barang_id', $barangTerpilih) === (string) $barang->id)>
                                {{ $barang->kode }} — {{ $barang->nama }} ({{ $barang->tarif_format }}/hari)
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="jumlah" class="form-label">Jumlah unit</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}" class="form-control @error('jumlah') is-invalid @enderror" required>
                    <div class="form-text" id="sisa-stok">Pilih barang untuk melihat stok.</div>
                    <div class="invalid-feedback d-block" id="stok-warning"></div>
                    @error('jumlah') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="durasi" class="form-label">Durasi (hari)</label>
                    <input id="durasi" name="durasi" type="number" min="1" value="{{ old('durasi', 1) }}" class="form-control @error('durasi') is-invalid @enderror" required>
                    <div class="form-text">Digunakan untuk menghitung biaya.</div>
                    @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="tgl_sewa" class="form-label">Tanggal sewa</label>
                    <input id="tgl_sewa" name="tgl_sewa" type="date" value="{{ old('tgl_sewa', now()->toDateString()) }}" class="form-control @error('tgl_sewa') is-invalid @enderror" required>
                    @error('tgl_sewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="tgl_kembali_rencana" class="form-label">Tanggal kembali rencana</label>
                    <input id="tgl_kembali_rencana" name="tgl_kembali_rencana" type="date" value="{{ old('tgl_kembali_rencana') }}" class="form-control @error('tgl_kembali_rencana') is-invalid @enderror" required>
                    @error('tgl_kembali_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="alert alert-primary mt-4 mb-3">
                <span class="fw-semibold">Estimasi total biaya: </span><span id="estimasi-total">Rp 0</span>
            </div>
            <button type="submit" class="btn btn-primary" id="submit-rental">Simpan &amp; Buat Nota</button>
        </form>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
    const barangSelect = document.getElementById('barang_id');
    const jumlahInput = document.getElementById('jumlah');
    const durasiInput = document.getElementById('durasi');
    const sisaStok = document.getElementById('sisa-stok');
    const stokWarning = document.getElementById('stok-warning');
    const estimasiTotal = document.getElementById('estimasi-total');
    const submitRental = document.getElementById('submit-rental');

    function updateEstimate() {
        const option = barangSelect.options[barangSelect.selectedIndex];
        const stok = Number(option.dataset.stok || 0);
        const tarif = Number(option.dataset.tarif || 0);
        const jumlah = Number(jumlahInput.value || 0);
        const durasi = Number(durasiInput.value || 0);
        const exceedsStock = jumlah > stok;

        sisaStok.textContent = barangSelect.value ? `Sisa stok: ${stok} unit` : 'Pilih barang untuk melihat stok.';
        jumlahInput.max = stok || 1;
        stokWarning.textContent = exceedsStock ? `Jumlah melebihi stok yang tersedia (${stok} unit).` : '';
        submitRental.disabled = !barangSelect.value || exceedsStock || jumlah < 1 || durasi < 1;
        estimasiTotal.textContent = `Rp ${(tarif * jumlah * durasi).toLocaleString('id-ID')}`;
    }

    barangSelect.addEventListener('change', updateEstimate);
    [jumlahInput, durasiInput].forEach((input) => input.addEventListener('input', updateEstimate));
    updateEstimate();
</script>
@endpush

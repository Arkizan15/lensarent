<div class="row g-3">
    <div class="col-md-6">
        <label for="kode" class="form-label">Kode barang</label>
        <input id="kode" name="kode" value="{{ old('kode', $barang?->kode) }}" class="form-control @error('kode') is-invalid @enderror" maxlength="20" required>
        @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="nama" class="form-label">Nama barang</label>
        <input id="nama" name="nama" value="{{ old('nama', $barang?->nama) }}" class="form-control @error('nama') is-invalid @enderror" maxlength="150" required>
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori</label>
        <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategoriList as $kategori)
                <option value="{{ $kategori }}" @selected(old('kategori', $barang?->kategori) === $kategori)>{{ $kategori }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="tarif_per_hari" class="form-label">Tarif / hari (Rp)</label>
        <input id="tarif_per_hari" name="tarif_per_hari" type="number" min="1" value="{{ old('tarif_per_hari', $barang?->tarif_per_hari) }}" class="form-control @error('tarif_per_hari') is-invalid @enderror" required>
        @error('tarif_per_hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label for="stok" class="form-label">Stok</label>
        <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $barang?->stok ?? 0) }}" class="form-control @error('stok') is-invalid @enderror" required>
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $barang?->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="foto" class="form-label">Foto barang (JPG/PNG, maks. 2 MB)</label>
        <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png" class="form-control @error('foto') is-invalid @enderror">
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($barang?->foto)
            <div class="mt-2"><img src="{{ asset('storage/'.$barang->foto) }}" alt="{{ $barang->nama }}" width="120" class="rounded"></div>
        @endif
    </div>
</div>

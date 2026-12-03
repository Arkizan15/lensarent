@extends('layouts.admin')

@section('title', 'Edit Barang')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <a href="{{ route('admin.barang.index') }}" class="text-decoration-none">&larr; Kembali ke barang</a>
        <h1 class="h2 mt-2">Edit Barang</h1>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <form action="{{ route('admin.barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('barang._form')
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div></div>
</div>
@endsection

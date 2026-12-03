<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(): View
    {
        return view('barang.index', [
            'barangs' => Barang::query()->orderBy('nama')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('barang.create', ['kategoriList' => Barang::KATEGORI]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['foto'] = $request->file('foto')?->store('barang', 'public');
        Barang::create($data);

        return to_route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        return view('barang.edit', [
            'barang' => $barang,
            'kategoriList' => Barang::KATEGORI,
        ]);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $data = $this->validatedData($request, $barang);
        $fotoLama = $barang->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        } else {
            unset($data['foto']);
        }

        $barang->update($data);

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return to_route('admin.barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->transaksi()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $foto = $barang->foto;
        $barang->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return to_route('admin.barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:20', Rule::unique('barangs', 'kode')->ignore($barang)],
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(Barang::KATEGORI)],
            'deskripsi' => ['nullable', 'string'],
            'tarif_per_hari' => ['required', 'integer', 'min:1'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);
    }
}

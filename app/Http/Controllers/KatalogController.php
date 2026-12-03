<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'in:'.implode(',', Barang::KATEGORI)],
        ]);

        $barangs = Barang::query()
            ->when($request->filled('q'), function (Builder $query) use ($request) {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function (Builder $query) use ($term) {
                    $query->where('nama', 'like', $term)
                        ->orWhere('kode', 'like', $term);
                });
            })
            ->when($request->filled('kategori'), fn (Builder $query) => $query->where('kategori', $request->input('kategori')))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('katalog.index', [
            'barangs' => $barangs,
            'kategoriList' => Barang::KATEGORI,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $transaksi = Transaksi::with(['barang', 'user'])
            ->latest('tgl_sewa')
            ->latest('id')
            ->paginate(10);

        return view('admin.dashboard', compact('transaksi'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $sampaiRules = ['nullable', 'date'];
        if ($request->filled('dari')) {
            $sampaiRules[] = 'after_or_equal:dari';
        }

        $filters = $request->validate([
            'status' => ['nullable', 'in:disewa,dikembalikan'],
            'dari' => ['nullable', 'date'],
            'sampai' => $sampaiRules,
        ]);

        $query = Transaksi::with(['barang', 'user'])
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['dari'] ?? null, fn (Builder $query, string $date) => $query->whereDate('tgl_sewa', '>=', $date))
            ->when($filters['sampai'] ?? null, fn (Builder $query, string $date) => $query->whereDate('tgl_sewa', '<=', $date));

        $omset = (clone $query)->sum('total_biaya');
        $transaksi = $query->latest('tgl_sewa')->latest('id')->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksi', 'omset'));
    }

    public function create(Request $request): View
    {
        return view('transaksi.create', [
            'barangs' => Barang::where('stok', '>', 0)->orderBy('nama')->get(),
            'barangTerpilih' => $request->query('barang'),
        ]);
    }

    public function pengembalian(): View
    {
        abort_unless(auth()->user()->role === 'petugas', 403, 'Akses ini hanya untuk petugas.');

        $transaksi = Transaksi::with('barang')
            ->where('status', 'disewa')
            ->latest('tgl_sewa')
            ->latest('id')
            ->paginate(10);

        return view('transaksi.pengembalian', compact('transaksi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_penyewa' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'barang_id' => ['required', 'exists:barangs,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'durasi' => ['required', 'integer', 'min:1'],
            'tgl_sewa' => ['required', 'date'],
        ]);

        $transaksi = DB::transaction(function () use ($data) {
            $barang = Barang::lockForUpdate()->findOrFail($data['barang_id']);

            if ($data['jumlah'] > $barang->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tidak mencukupi. Sisa stok: {$barang->stok} unit.",
                ]);
            }

            $prefix = 'TRX-'.now()->format('Ymd').'-';
            $terakhir = Transaksi::where('no_transaksi', 'like', $prefix.'%')
                ->lockForUpdate()
                ->orderByDesc('no_transaksi')
                ->value('no_transaksi');
            $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

            $transaksi = Transaksi::create([
                'no_transaksi' => $prefix.str_pad((string) $urut, 4, '0', STR_PAD_LEFT),
                'barang_id' => $barang->id,
                'user_id' => auth()->id(),
                'nama_penyewa' => $data['nama_penyewa'],
                'no_hp' => $data['no_hp'],
                'jumlah' => $data['jumlah'],
                'durasi' => $data['durasi'],
                'tarif_saat_sewa' => $barang->tarif_per_hari,
                'total_biaya' => $barang->tarif_per_hari * $data['jumlah'] * $data['durasi'],
                'tgl_sewa' => $data['tgl_sewa'],
                'tgl_kembali_rencana' => Carbon::parse($data['tgl_sewa'])->addDays((int) $data['durasi']),
                'status' => 'disewa',
            ]);

            $barang->decrement('stok', $data['jumlah']);

            return $transaksi;
        });

        return to_route('transaksi.nota', $transaksi)->with('success', 'Transaksi berhasil dibuat.');
    }

    public function nota(Transaksi $transaksi): View
    {
        if (auth()->user()->role !== 'admin' && $transaksi->user_id !== auth()->id()) {
            abort(403, 'Anda hanya dapat melihat nota transaksi sendiri.');
        }

        $transaksi->load(['barang', 'user']);

        return view('transaksi.nota', compact('transaksi'));
    }

    public function kembalikan(Transaksi $transaksi): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'petugas', 403, 'Akses ini hanya untuk petugas.');

        DB::transaction(function () use ($transaksi) {
            $trx = Transaksi::lockForUpdate()->findOrFail($transaksi->id);

            if ($trx->status === 'dikembalikan') {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi ini sudah dikembalikan.',
                ]);
            }

            $trx->update([
                'status' => 'dikembalikan',
                'tgl_kembali_aktual' => now()->toDateString(),
            ]);
            $trx->barang()->increment('stok', $trx->jumlah);
        });

        return to_route('petugas.transaksi.index')->with('success', 'Barang berhasil dikembalikan.');
    }
}

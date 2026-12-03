<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'no_transaksi',
        'barang_id',
        'user_id',
        'nama_penyewa',
        'no_hp',
        'jumlah',
        'durasi',
        'tarif_saat_sewa',
        'total_biaya',
        'tgl_sewa',
        'tgl_kembali_rencana',
        'tgl_kembali_aktual',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_sewa' => 'date',
            'tgl_kembali_rencana' => 'date',
            'tgl_kembali_aktual' => 'date',
        ];
    }

    protected function totalFormat(): Attribute
    {
        return Attribute::get(fn () => 'Rp '.number_format($this->total_biaya, 0, ',', '.'));
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

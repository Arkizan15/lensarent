<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    public const KATEGORI = [
        'Kamera',
        'Lensa',
        'Drone',
        'Lighting',
        'Audio',
        'Aksesoris',
    ];

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'deskripsi',
        'tarif_per_hari',
        'stok',
        'foto',
    ];

    protected function tarifFormat(): Attribute
    {
        return Attribute::get(fn () => 'Rp '.number_format($this->tarif_per_hari, 0, ',', '.'));
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}

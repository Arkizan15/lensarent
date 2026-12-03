<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            ['KMR-001', 'Kamera Mirrorless Sony A6400', 'Kamera', 250000, 3],
            ['KMR-002', 'Kamera DSLR Canon EOS 800D', 'Kamera', 200000, 4],
            ['LNS-001', 'Lensa Prime 50mm f/1.8', 'Lensa', 75000, 5],
            ['LNS-002', 'Lensa Zoom 24-70mm f/2.8', 'Lensa', 150000, 2],
            ['DRN-001', 'Drone DJI Mini 3', 'Drone', 400000, 2],
            ['LGT-001', 'Lampu Studio LED 100W + Softbox', 'Lighting', 100000, 4],
            ['AUD-001', 'Mic Wireless Rode Wireless GO II', 'Audio', 60000, 6],
            ['ACC-001', 'Tripod Aluminium 1,8 m', 'Aksesoris', 30000, 10],
        ];

        foreach ($barangs as [$kode, $nama, $kategori, $tarif, $stok]) {
            Barang::create([
                'kode' => $kode,
                'nama' => $nama,
                'kategori' => $kategori,
                'deskripsi' => null,
                'tarif_per_hari' => $tarif,
                'stok' => $stok,
                'foto' => null,
            ]);
        }
    }
}

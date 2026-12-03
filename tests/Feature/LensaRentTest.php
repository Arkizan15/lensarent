<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LensaRentTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_search_and_guest_auth_redirect(): void
    {
        $this->createBarang('LNS-001', 'Lensa Prime 50mm');
        $this->createBarang('KMR-001', 'Kamera Mirrorless');

        $this->get(route('katalog', ['q' => 'lensa']))
            ->assertOk()
            ->assertSee('Lensa Prime 50mm')
            ->assertDontSee('Kamera Mirrorless');

        $this->get(route('katalog', ['q' => 'zzzz']))
            ->assertOk()
            ->assertSee('Barang tidak ditemukan');

        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_invalid_login_shows_required_error_and_preserves_email(): void
    {
        $this->post(route('login.store'), [
            'email' => 'admin@lensarent.test',
            'password' => 'wrong-password',
        ])->assertRedirect()
            ->assertSessionHasErrors(['email' => 'Email atau password salah.'])
            ->assertSessionHas('_old_input.email', 'admin@lensarent.test');
    }

    public function test_rental_changes_stock_and_return_cannot_be_repeated(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji', 3, 50000);

        $response = $this->actingAs($petugas)->post(route('transaksi.store'), [
            'nama_penyewa' => 'Penyewa Uji',
            'no_hp' => '08123456789',
            'barang_id' => $barang->id,
            'jumlah' => 1,
            'durasi' => 3,
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDays(5)->toDateString(),
        ]);

        $response->assertRedirect();
        $transaksi = Transaksi::firstOrFail();
        $this->assertSame('TRX-'.now()->format('Ymd').'-0001', $transaksi->no_transaksi);
        $this->assertSame(150000, $transaksi->total_biaya);
        $this->assertSame(now()->addDays(5)->toDateString(), $transaksi->tgl_kembali_rencana->toDateString());
        $this->assertSame(2, $barang->fresh()->stok);

        $this->get(route('transaksi.nota', $transaksi))->assertOk();
        $this->get(route('petugas.transaksi.index'))
            ->assertOk()
            ->assertSee($transaksi->no_transaksi);

        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->post(route('petugas.transaksi.kembalikan', $transaksi))
            ->assertRedirect(route('petugas.transaksi.index'));
        $this->assertSame(3, $barang->fresh()->stok);

        $this->from(route('petugas.transaksi.index'))
            ->post(route('petugas.transaksi.kembalikan', $transaksi))
            ->assertRedirect(route('petugas.transaksi.index'))
            ->assertSessionHasErrors('status');
        $this->assertSame(3, $barang->fresh()->stok);

        $this->actingAs($admin)
            ->post(route('petugas.transaksi.kembalikan', $transaksi))
            ->assertForbidden();
        $this->get(route('petugas.transaksi.index'))->assertForbidden();
    }

    public function test_rental_over_available_stock_is_rejected_by_server(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji', 1);

        $this->actingAs($petugas)
            ->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'nama_penyewa' => 'Penyewa Uji',
                'no_hp' => '08123456789',
                'barang_id' => $barang->id,
                'jumlah' => 2,
                'durasi' => 1,
                'tgl_sewa' => now()->toDateString(),
                'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            ])
            ->assertRedirect(route('transaksi.create'))
            ->assertSessionHasErrors(['jumlah' => 'Stok tidak mencukupi. Sisa stok: 1 unit.']);

        $this->assertSame(1, $barang->fresh()->stok);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_planned_return_date_must_be_after_rental_date(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');

        $this->actingAs($petugas)
            ->from(route('transaksi.create'))
            ->post(route('transaksi.store'), [
                'nama_penyewa' => 'Penyewa Uji',
                'no_hp' => '08123456789',
                'barang_id' => $barang->id,
                'jumlah' => 1,
                'durasi' => 2,
                'tgl_sewa' => now()->toDateString(),
                'tgl_kembali_rencana' => now()->toDateString(),
            ])
            ->assertRedirect(route('transaksi.create'))
            ->assertSessionHasErrors('tgl_kembali_rencana');

        $this->assertSame(4, $barang->fresh()->stok);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_barang_with_transaction_cannot_be_deleted(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');
        Transaksi::create([
            'no_transaksi' => 'TRX-'.now()->format('Ymd').'-0001',
            'barang_id' => $barang->id,
            'user_id' => $petugas->id,
            'nama_penyewa' => 'Penyewa Uji',
            'no_hp' => '08123456789',
            'jumlah' => 1,
            'durasi' => 1,
            'tarif_saat_sewa' => 50000,
            'total_biaya' => 50000,
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            'status' => 'disewa',
        ]);

        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.barang.index'))
            ->delete(route('admin.barang.destroy', $barang))
            ->assertRedirect(route('admin.barang.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('barangs', ['id' => $barang->id]);
    }

    public function test_authenticated_pages_render_and_barang_edit_keeps_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('barang/kamera.jpg', 'local-image-content');

        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');
        $barang->update(['foto' => 'barang/kamera.jpg']);

        $this->actingAs($admin)
            ->get(route('admin.barang.index'))
            ->assertOk()
            ->assertSee('Kamera Uji')
            ->assertSee('<aside', false);
        $this->get(route('admin.barang.create'))->assertOk();
        $this->get(route('transaksi.create'))
            ->assertOk()
            ->assertSee('<aside', false);
        $this->get(route('admin.transaksi.index'))->assertOk();

        $this->put(route('admin.barang.update', $barang), [
            'kode' => 'KMR-001',
            'nama' => 'Kamera Uji Diperbarui',
            'kategori' => 'Kamera',
            'tarif_per_hari' => 60000,
            'stok' => 4,
        ])->assertRedirect(route('admin.barang.index'));

        $this->assertSame('barang/kamera.jpg', $barang->fresh()->foto);
        Storage::disk('public')->assertExists('barang/kamera.jpg');
    }

    public function test_authenticated_user_can_login_and_same_code_can_be_kept_when_editing(): void
    {
        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->put(route('admin.barang.update', $barang), [
            'kode' => 'KMR-001',
            'nama' => 'Kamera Uji',
            'kategori' => 'Kamera',
            'tarif_per_hari' => 50000,
            'stok' => 4,
        ])->assertRedirect(route('admin.barang.index'));
    }

    public function test_duplicate_barang_code_is_rejected_and_new_photo_replaces_old_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('barang/kamera-lama.jpg', 'old-file');

        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');
        $barangLain = $this->createBarang('KMR-002', 'Kamera Lain');
        $barang->update(['foto' => 'barang/kamera-lama.jpg']);

        $this->actingAs($admin)
            ->from(route('admin.barang.edit', $barangLain))
            ->put(route('admin.barang.update', $barangLain), [
                'kode' => 'KMR-001',
                'nama' => 'Kamera Lain',
                'kategori' => 'Kamera',
                'tarif_per_hari' => 50000,
                'stok' => 4,
            ])
            ->assertSessionHasErrors(['kode' => 'kode barang sudah digunakan.']);

        $this->put(route('admin.barang.update', $barang), [
            'kode' => 'KMR-001',
            'nama' => 'Kamera Uji',
            'kategori' => 'Kamera',
            'tarif_per_hari' => 50000,
            'stok' => 4,
            'foto' => UploadedFile::fake()->image('kamera-baru.jpg'),
        ])->assertRedirect(route('admin.barang.index'));

        $this->assertNotSame('barang/kamera-lama.jpg', $barang->fresh()->foto);
        Storage::disk('public')->assertMissing('barang/kamera-lama.jpg');
        Storage::disk('public')->assertExists($barang->fresh()->foto);
    }

    public function test_transaction_history_filter_and_printable_receipt_render(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');
        $transaksi = Transaksi::create([
            'no_transaksi' => 'TRX-'.now()->format('Ymd').'-0001',
            'barang_id' => $barang->id,
            'user_id' => $petugas->id,
            'nama_penyewa' => 'Penyewa Uji',
            'no_hp' => '08123456789',
            'jumlah' => 1,
            'durasi' => 1,
            'tarif_saat_sewa' => 50000,
            'total_biaya' => 50000,
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            'status' => 'disewa',
        ]);

        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.transaksi.index', [
                'status' => 'disewa',
                'dari' => now()->toDateString(),
                'sampai' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Rp 50.000')
            ->assertSee($transaksi->no_transaksi)
            ->assertDontSee('Kembalikan');

        $this->actingAs($admin)
            ->get(route('admin.transaksi.index', ['sampai' => now()->toDateString()]))
            ->assertOk()
            ->assertSee($transaksi->no_transaksi);

        $this->get(route('transaksi.nota', $transaksi))
            ->assertOk()
            ->assertSee('<aside', false);

        $this->actingAs($petugas);
        $this->get(route('transaksi.nota', $transaksi))
            ->assertOk()
            ->assertDontSee('<aside', false)
            ->assertSee('Cetak Nota')
            ->assertSee('window.print()', false)
            ->assertSee('Kamera Uji');
    }

    public function test_petugas_login_redirects_to_rental_form(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $this->post(route('login.store'), [
            'email' => $petugas->email,
            'password' => 'password',
        ])->assertRedirect(route('transaksi.create'));
    }

    public function test_petugas_cannot_access_admin_pages_and_dashboard_lists_transactions(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'email' => 'petugas@example.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);
        $admin = User::create([
            'name' => 'Administrator Uji',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $barang = $this->createBarang('KMR-001', 'Kamera Uji');
        $transaksi = Transaksi::create([
            'no_transaksi' => 'TRX-'.now()->format('Ymd').'-0001',
            'barang_id' => $barang->id,
            'user_id' => $petugas->id,
            'nama_penyewa' => 'Penyewa Uji',
            'no_hp' => '08123456789',
            'jumlah' => 1,
            'durasi' => 1,
            'tarif_saat_sewa' => 50000,
            'total_biaya' => 50000,
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            'status' => 'disewa',
        ]);
        $transaksiAdmin = Transaksi::create([
            'no_transaksi' => 'TRX-'.now()->format('Ymd').'-0002',
            'barang_id' => $barang->id,
            'user_id' => $admin->id,
            'nama_penyewa' => 'Penyewa Lain',
            'no_hp' => '08111111111',
            'jumlah' => 1,
            'durasi' => 1,
            'tarif_saat_sewa' => 50000,
            'total_biaya' => 50000,
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            'status' => 'disewa',
        ]);

        $this->actingAs($petugas)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
        $this->get(route('admin.barang.index'))->assertForbidden();
        $this->get(route('admin.barang.create'))->assertForbidden();
        $this->get(route('admin.transaksi.index'))->assertForbidden();
        $this->get(route('petugas.transaksi.index'))
            ->assertOk()
            ->assertSee('Pengembalian Barang');
        $this->get(route('transaksi.create'))
            ->assertOk()
            ->assertDontSee('admin-sidebar', false)
            ->assertDontSee('Dashboard')
            ->assertDontSee('Riwayat Transaksi')
            ->assertDontSee('Tambah Barang');
        $this->get(route('transaksi.nota', $transaksiAdmin))->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Transaksi Terbaru')
            ->assertSee($transaksi->no_transaksi)
            ->assertSee($transaksiAdmin->no_transaksi)
            ->assertSee('Penyewa Uji');
        $this->post(route('petugas.transaksi.kembalikan', $transaksi))->assertForbidden();
    }

    private function createBarang(string $kode, string $nama, int $stok = 4, int $tarif = 50000): Barang
    {
        return Barang::create([
            'kode' => $kode,
            'nama' => $nama,
            'kategori' => 'Kamera',
            'tarif_per_hari' => $tarif,
            'stok' => $stok,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanCrudTest extends TestCase
{
    use RefreshDatabase;

    private function dataValid(array $ganti = []): array
    {
        return array_merge([
            'nama_pelapor'     => 'Budi Santoso',
            'no_hp'            => '081234567890',
            'lokasi'           => 'Desa Citeureup, Jl. Raya No. 10',
            'kecamatan'        => 'Dayeuhkolot',
            'tinggi_air'       => 45,
            'tanggal_kejadian' => now()->toDateString(),
            'keterangan'       => 'Air masuk rumah',
            'foto'             => UploadedFile::fake()->image('banjir.jpg', 600, 400)->size(500),
        ], $ganti);
    }

    private function buatLaporan(array $ganti = []): Laporan
    {
        return Laporan::create(array_merge([
            'nama_pelapor' => 'Siti', 'no_hp' => '0812000111', 'lokasi' => 'Desa Andir', 'kecamatan' => 'Baleendah',
            'tinggi_air' => 20, 'tanggal_kejadian' => now()->toDateString(), 'status' => 'Menunggu',
        ], $ganti));
    }

    public function test_halaman_petugas_butuh_login(): void
    {
        $this->get('/laporan')->assertRedirect('/login');
        $this->get('/laporan/1')->assertRedirect('/login');
    }

    public function test_warga_dapat_mengirim_laporan_dengan_foto(): void
    {
        Storage::fake('public');

        $this->post('/lapor', $this->dataValid())->assertRedirect('/lapor/konfirmasi');

        $laporan = Laporan::firstOrFail();
        $this->assertSame('Menunggu', $laporan->status);
        $this->assertStringStartsWith('laporan/', $laporan->foto);
        Storage::disk('public')->assertExists($laporan->foto);
    }

    public function test_pesan_berhasil_tampil_setelah_laporan_dikirim(): void
    {
        Storage::fake('public');

        $this->followingRedirects()->post('/lapor', $this->dataValid())
            ->assertOk()->assertSee('Laporan banjir berhasil dikirim.');
    }

    public function test_pesan_galat_tampil_di_bawah_input_foto(): void
    {
        Storage::fake('public');

        $this->from('/lapor')->followingRedirects()
            ->post('/lapor', $this->dataValid(['foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')]))
            ->assertOk()->assertSee('Foto harus berupa gambar.');

        $this->from('/lapor')->followingRedirects()
            ->post('/lapor', $this->dataValid(['foto' => UploadedFile::fake()->image('besar.jpg')->size(3000)]))
            ->assertOk()->assertSee('Ukuran Foto maksimal 2 MB.');
    }

    public function test_validasi_kolom_lain_pada_form_warga(): void
    {
        Storage::fake('public');

        $this->post('/lapor', $this->dataValid(['nama_pelapor' => '', 'no_hp' => 'abc', 'kecamatan' => 'Antah Berantah', 'tinggi_air' => -5]))
            ->assertSessionHasErrors(['nama_pelapor', 'no_hp', 'kecamatan', 'tinggi_air']);
        $this->assertDatabaseCount('laporan', 0);
    }

    public function test_foto_wajib_diisi_dan_harus_gambar_jpg_png_maks_2mb(): void
    {
        Storage::fake('public');

        $this->post('/lapor', $this->dataValid(['foto' => null]))->assertSessionHasErrors('foto');
        $this->post('/lapor', $this->dataValid(['foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')]))->assertSessionHasErrors('foto');
        $this->post('/lapor', $this->dataValid(['foto' => UploadedFile::fake()->image('besar.jpg')->size(3000)]))->assertSessionHasErrors('foto');
        $this->assertDatabaseCount('laporan', 0);
    }

    public function test_petugas_melihat_daftar_dengan_pagination_5_per_halaman(): void
    {
        $this->actingAs(User::factory()->create());
        for ($i = 1; $i <= 7; $i++) {
            $this->buatLaporan(['nama_pelapor' => "Pelapor {$i}"]);
        }

        $this->get('/laporan')->assertOk()->assertSee('Total laporan: 7')->assertSee('Berikutnya');
        $this->get('/laporan?page=2')->assertOk()->assertSee('Pelapor 1')->assertDontSee('Pelapor 7');
    }

    public function test_petugas_melihat_detail(): void
    {
        $this->actingAs(User::factory()->create());
        $laporan = $this->buatLaporan(['keterangan' => 'Banjir setinggi lutut']);

        $this->get(route('laporan.show', $laporan))->assertOk()->assertSee('Banjir setinggi lutut');
    }

    public function test_daftar_menampilkan_thumbnail_foto(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/lapor', $this->dataValid());
        $laporan = Laporan::firstOrFail();

        $this->get('/laporan')->assertOk()->assertSee('storage/' . $laporan->foto, false);
    }

    public function test_halaman_tentang_dapat_dibuka(): void
    {
        $this->get('/tentang')->assertOk()->assertSee('Tentang LaporBanjir');
    }

    public function test_laporan_tidak_bisa_dikirim_sebagai_status_selain_menunggu(): void
    {
        Storage::fake('public');

        $this->post('/lapor', $this->dataValid(['status' => 'Selesai']));

        $this->assertSame('Menunggu', Laporan::firstOrFail()->status);
    }

    public function test_update_tanpa_foto_baru_mempertahankan_foto_lama_dan_mengubah_status(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/lapor', $this->dataValid());
        $laporan = Laporan::firstOrFail();
        $fotoLama = $laporan->foto;

        $this->put(route('laporan.update', $laporan), $this->dataValid(['foto' => null, 'status' => 'Diproses', 'lokasi' => 'Desa Baru']))
            ->assertRedirect(route('laporan.index'))->assertSessionHas('success');

        $laporan->refresh();
        $this->assertSame('Diproses', $laporan->status);
        $this->assertSame('Desa Baru', $laporan->lokasi);
        $this->assertSame($fotoLama, $laporan->foto);
        Storage::disk('public')->assertExists($fotoLama);
    }

    public function test_update_dengan_foto_baru_menghapus_foto_lama(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/lapor', $this->dataValid());
        $laporan = Laporan::firstOrFail();
        $fotoLama = $laporan->foto;

        $this->put(route('laporan.update', $laporan), $this->dataValid([
            'status' => 'Selesai',
            'foto'   => UploadedFile::fake()->image('baru.png')->size(300),
        ]))->assertRedirect(route('laporan.index'));

        $laporan->refresh();
        $this->assertNotSame($fotoLama, $laporan->foto);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($laporan->foto);
    }

    public function test_status_harus_salah_satu_dari_tiga_nilai(): void
    {
        $this->actingAs(User::factory()->create());
        $laporan = $this->buatLaporan();

        $this->put(route('laporan.update', $laporan), $this->dataValid(['foto' => null, 'status' => 'Ngawur']))
            ->assertSessionHasErrors('status');
    }

    public function test_hapus_laporan_ikut_menghapus_file_foto(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post('/lapor', $this->dataValid());
        $laporan = Laporan::firstOrFail();
        $foto = $laporan->foto;

        $this->delete(route('laporan.destroy', $laporan))->assertRedirect(route('laporan.index'))->assertSessionHas('success');

        $this->assertDatabaseCount('laporan', 0);
        Storage::disk('public')->assertMissing($foto);
    }

    public function test_hapus_laporan_lama_tanpa_foto_tidak_error(): void
    {
        $this->actingAs(User::factory()->create());
        $laporan = $this->buatLaporan(['foto' => null]);

        $this->delete(route('laporan.destroy', $laporan))->assertRedirect(route('laporan.index'));
        $this->assertDatabaseCount('laporan', 0);
    }
}

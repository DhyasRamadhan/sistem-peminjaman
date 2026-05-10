<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Peminjam;
use App\Models\Ruang;
use App\Models\Peralatan;
use App\Models\Peminjaman;

class PeminjamanTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_durasi_tidak_boleh_kurang_dari_satu()
    {
        $peminjam = Peminjam::create([
            'nama' => 'Testing',
            'nim_nik' => '1234567890',
            'no_hp' => '08123456789',
            'jenis_akun' => 'mahasiswa'
        ]);

        $ruang = Ruang::create([
            'nama_ruang' => 'Lab Komputer',
            'kapasitas' => 40,
            'gedung' => 'A',
            'lantai' => 2,
            'status' => 'tersedia'
        ]);

        $response = $this->post('/peminjaman', [
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'tanggal_pakai' => now()->format('Y-m-d H:i:s'),
            'durasi' => 0,
            'keterangan' => 'Testing'
        ]);

        $response->assertSessionHasErrors('durasi');
    }

    public function test_field_wajib_tidak_boleh_kosong()
    {
        $response = $this->post('/peminjaman', []);

        $response->assertSessionHasErrors([
            'peminjam_id',
            'ruang_id',
            'tanggal_pengajuan',
            'tanggal_pakai',
            'durasi'
        ]);
    }

    public function test_jumlah_peralatan_tidak_boleh_melebihi_stok()
    {
        $peminjam = Peminjam::create([
            'nama' => 'Testing',
            'nim_nik' => '9876543210',
            'no_hp' => '08123456789',
            'jenis_akun' => 'mahasiswa'
        ]);

        $ruang = Ruang::create([
            'nama_ruang' => 'Ruang Seminar',
            'kapasitas' => 100,
            'gedung' => 'B',
            'lantai' => 1,
            'status' => 'tersedia'
        ]);

        $peralatan = Peralatan::create([
            'kode_peralatan' => 'LCD001',
            'nama_peralatan' => 'LCD Projector',
            'stok' => 1,
            'kategori' => 'Elektronik'
        ]);

        $response = $this->post('/peminjaman', [
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'tanggal_pakai' => now()->format('Y-m-d H:i:s'),
            'durasi' => 2,
            'keterangan' => 'Testing stok',

            'peralatan' => [
                [
                    'id' => $peralatan->id,
                    'jumlah' => 5
                ]
            ]
        ]);

        $response->assertSessionHas('error');
    }

    public function test_peminjaman_berhasil_disimpan()
    {
        $peminjam = Peminjam::create([
            'nama' => 'Testing',
            'nim_nik' => '111111111',
            'no_hp' => '08123456789',
            'jenis_akun' => 'mahasiswa'
        ]);

        $ruang = Ruang::create([
            'nama_ruang' => 'Aula',
            'kapasitas' => 200,
            'gedung' => 'Utama',
            'lantai' => 1,
            'status' => 'tersedia'
        ]);

        $response = $this->post('/peminjaman', [
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'tanggal_pakai' => now()->format('Y-m-d H:i:s'),
            'durasi' => 2,
            'keterangan' => 'Testing berhasil'
        ]);

        $response->assertRedirect('/peminjaman');

        $this->assertDatabaseHas('peminjaman', [
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id
        ]);
    }

    public function test_ruang_maintenance_tidak_bisa_disetujui()
    {
        $peminjam = Peminjam::create([
            'nama' => 'Testing',
            'nim_nik' => '555555',
            'no_hp' => '08123456789',
            'jenis_akun' => 'mahasiswa'
        ]);

        $ruang = Ruang::create([
            'nama_ruang' => 'Lab Maintenance',
            'kapasitas' => 20,
            'gedung' => 'A',
            'lantai' => 1,
            'status' => 'maintenance'
        ]);

        $peminjaman = Peminjaman::create([
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pakai' => now(),
            'durasi' => 2,
            'status' => 'menunggu'
        ]);

        $response = $this->put(
            '/peminjaman/' . $peminjaman->id,
            [
                'tanggal_pakai' => now()->format('Y-m-d H:i:s'),
                'durasi' => 2,
                'status' => 'disetujui'
            ]
        );

        $response->assertSessionHas('error');
    }

    public function test_ruangan_tidak_boleh_double_booking()
    {
        $peminjam = Peminjam::create([
            'nama' => 'Testing',
            'nim_nik' => '777777',
            'no_hp' => '08123456789',
            'jenis_akun' => 'mahasiswa'
        ]);

        $ruang = Ruang::create([
            'nama_ruang' => 'Ruang Meeting',
            'kapasitas' => 50,
            'gedung' => 'B',
            'lantai' => 2,
            'status' => 'tersedia'
        ]);

        $peminjaman1 = Peminjaman::create([
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pakai' => '2026-05-10 10:00:00',
            'durasi' => 2,
            'status' => 'disetujui'
        ]);

        $peminjaman2 = Peminjaman::create([
            'peminjam_id' => $peminjam->id,
            'ruang_id' => $ruang->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pakai' => '2026-05-10 11:00:00',
            'durasi' => 2,
            'status' => 'menunggu'
        ]);

        $response = $this->put(
            '/peminjaman/' . $peminjaman2->id,
            [
                'tanggal_pakai' => '2026-05-10 11:00:00',
                'durasi' => 2,
                'status' => 'disetujui'
            ]
        );

        $response->assertSessionHas('error');
    }
}

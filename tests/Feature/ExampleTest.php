<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\KRS;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_dosen_can_access_master_data(): void
    {
        $user = User::factory()->create(['role' => 'dosen']);

        $this->actingAs($user)
            ->get(route('mahasiswa.index'))
            ->assertOk();
    }

    public function test_mahasiswa_cannot_access_dosen_master_data(): void
    {
        $user = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($user)
            ->get(route('dosen.index'))
            ->assertForbidden();
    }

    public function test_dosen_pages_render_without_missing_views_or_variables(): void
    {
        $user = User::factory()->create(['role' => 'dosen']);
        $routes = [
            route('dashboard'),
            route('dosen.index'),
            route('dosen.create'),
            route('mahasiswa.index'),
            route('mahasiswa.create'),
            route('jurusan.index'),
            route('jurusan.create'),
            route('matakuliah.index'),
            route('matakuliah.create'),
            route('kelas.index'),
            route('kelas.create'),
            route('krs.index'),
            route('krs.create'),
        ];

        foreach ($routes as $route) {
            $this->actingAs($user)->get($route)->assertOk();
        }
    }

    public function test_mahasiswa_dashboard_and_personal_krs_render(): void
    {
        $user = User::factory()->create([
            'name' => 'Mahasiswa Demo',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('krs.mine'))->assertOk();
    }

    public function test_krs_flow_updates_status_and_class_capacity(): void
    {
        $user = User::factory()->create(['role' => 'dosen']);
        $jurusan = Jurusan::create([
            'Kode_Jurusan' => 'STI',
            'Nama_Jurusan' => 'Sistem dan Teknologi Informasi',
        ]);
        $dosen = Dosen::create([
            'Fullname' => 'Dosen Penguji',
            'NIP' => 'NIP-001',
            'NIDN' => 'NIDN-001',
            'Pendidikan_Terakhir' => 'S2',
            'Jurusan_id' => $jurusan->id,
            'Tempat_Lahir' => 'Pontianak',
            'Tanggal_Lahir' => '1980-01-01',
            'Alamat' => 'Pontianak',
        ]);
        $mahasiswa = Mahasiswa::create([
            'Fullname' => 'Mahasiswa Penguji',
            'NIM' => 'NIM-001',
            'NIDN' => 'NISN-001',
            'Tempat_Lahir' => 'Pontianak',
            'Tanggal_Lahir' => '2005-01-01',
            'Alamat' => 'Pontianak',
        ]);
        $mataKuliah = MataKuliah::create([
            'Jurusan_Id' => $jurusan->id,
            'Kode_Mata_Kuliah' => 'PWL001',
            'Nama_Mata_Kuliah' => 'Pemrograman Web Lanjut',
            'SKS' => 3,
            'Dosen_Id' => $dosen->id,
        ]);
        $kelas = Kelas::create([
            'kode_kelas' => 'PWL-A',
            'kode_mata_kuliah' => $mataKuliah->id,
            'kode_dosen' => $dosen->id,
            'hari' => 'senin',
            'jam' => '07:00 - 08:40',
            'tahun_ajaran' => '2026/2027',
            'ruang_kelas' => 'A101',
            'jumlah_max' => 30,
            'jumlah_mahasiswa' => 0,
            'semester' => 'ganjil',
        ]);

        $this->actingAs($user)->get(route('jurusan.edit', $jurusan))->assertOk();
        $this->actingAs($user)->get(route('dosen.edit', $dosen))->assertOk();
        $this->actingAs($user)->get(route('mahasiswa.edit', $mahasiswa))->assertOk();
        $this->actingAs($user)->get(route('matakuliah.edit', $mataKuliah))->assertOk();

        $this->actingAs($user)
            ->post(route('krs.store'), [
                'kode_mahasiswa' => $mahasiswa->id,
                'tahun_ajaran' => '2026/2027',
                'semester' => 'ganjil',
                'kelas_ids' => [$kelas->id],
            ])
            ->assertRedirect(route('krs.index'));

        $krs = KRS::with('details')->firstOrFail();
        $this->actingAs($user)->get(route('krs.show', $krs))->assertOk();
        $this->assertSame(3, $krs->total_sks);
        $this->assertSame(1, $kelas->fresh()->jumlah_mahasiswa);

        $this->patch(route('krs.detail.update', [$krs, $krs->details->first()]), [
            'status' => 'approved',
        ])->assertSessionHasNoErrors();

        $this->assertSame('approved', $krs->fresh()->status);

        $this->delete(route('krs.destroy', $krs))
            ->assertRedirect(route('krs.index'));

        $this->assertSame(0, $kelas->fresh()->jumlah_mahasiswa);
        $this->assertDatabaseCount('table_krs', 0);
        $this->assertDatabaseCount('table_krs_detail', 0);
    }
}

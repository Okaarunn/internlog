<?php

namespace Tests\Feature;

use App\Models\Absence;
use App\Models\PermissionRequest;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 5, 18, 8, 0, 0));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_laporan_menghitung_hadir_izin_dan_alpha_per_peserta(): void
    {
        $admin = $this->createAdmin();
        $intern = $this->createIntern();

        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-04',
            'status' => 'hadir',
            'validation_status' => 'disetujui',
        ]);
        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-05',
            'status' => 'terlambat',
            'validation_status' => 'disetujui',
        ]);
        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-06',
            'status' => 'izin',
            'validation_status' => 'disetujui',
        ]);
        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-07',
            'status' => 'alpha',
            'validation_status' => 'disetujui',
        ]);
        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-08',
            'status' => 'hadir',
            'validation_status' => 'menunggu',
        ]);

        $response = $this->actingAs($admin, 'admins')
            ->get(route('admin.report', ['month' => 5, 'year' => 2026]));

        $response->assertOk();
        $response->assertViewIs('admin.report');

        $rows = $response->original->getData()['rows'];
        $row = $rows->firstWhere('intern.id', $intern->id);

        $this->assertSame(2, $row['hadir']);
        $this->assertSame(1, $row['izin']);
        $this->assertSame(1, $row['alpha']);
        $this->assertSame(1, $row['menunggu']);
    }

    public function test_laporan_tidak_menghitung_absensi_di_luar_periode(): void
    {
        $admin = $this->createAdmin();
        $intern = $this->createIntern();

        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-04-30',
            'status' => 'hadir',
            'validation_status' => 'disetujui',
        ]);
        Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-04',
            'status' => 'hadir',
            'validation_status' => 'disetujui',
        ]);

        $response = $this->actingAs($admin, 'admins')
            ->get(route('admin.report', ['month' => 5, 'year' => 2026]));

        $rows = $response->original->getData()['rows'];
        $row = $rows->firstWhere('intern.id', $intern->id);

        $this->assertSame(1, $row['hadir']);
    }

    public function test_laporan_bisa_disaring_per_departemen(): void
    {
        $admin = $this->createAdmin();

        $departemenIT = $this->createDepartment(['name' => 'IT']);
        $departemenHR = $this->createDepartment(['name' => 'HR']);

        $internIT = $this->createIntern([
            'department_id' => $departemenIT->id,
            'username' => 'internit',
            'nin' => '3516102909040101',
            'phone' => '081200000001',
        ]);
        $internHR = $this->createIntern([
            'department_id' => $departemenHR->id,
            'username' => 'internhr',
            'nin' => '3516102909040102',
            'phone' => '081200000002',
        ]);

        $response = $this->actingAs($admin, 'admins')
            ->get(route('admin.report', [
                'month' => 5,
                'year' => 2026,
                'department_id' => $departemenIT->id,
            ]));

        $rows = $response->original->getData()['rows'];

        $this->assertCount(1, $rows);
        $this->assertSame($internIT->id, $rows->first()['intern']->id);
        $this->assertNotNull($rows->firstWhere('intern.id', $internHR->id) === null ? true : null);
    }

    public function test_laporan_menghitung_pengajuan_izin_dan_yang_disetujui(): void
    {
        $admin = $this->createAdmin();
        $intern = $this->createIntern();

        PermissionRequest::create([
            'intern_id' => $intern->id,
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'izin',
            'reason' => 'Acara keluarga',
            'status' => 'approved',
        ]);
        PermissionRequest::create([
            'intern_id' => $intern->id,
            'start_date' => '2026-05-21',
            'end_date' => '2026-05-21',
            'type' => 'sakit',
            'reason' => 'Demam',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin, 'admins')
            ->get(route('admin.report', ['month' => 5, 'year' => 2026]));

        $row = $response->original->getData()['rows']->firstWhere('intern.id', $intern->id);

        $this->assertSame(2, $row['pengajuan_izin']);
        $this->assertSame(1, $row['pengajuan_disetujui']);
    }

    public function test_laporan_menampilkan_tombol_cetak(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admins')
            ->get(route('admin.report'))
            ->assertOk()
            ->assertSee('Cetak Laporan')
            ->assertSee('window.print()', false);
    }

    public function test_laporan_tetap_tampil_saat_belum_ada_peserta(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admins')
            ->get(route('admin.report'))
            ->assertOk()
            ->assertSee('Belum ada peserta pada filter ini');
    }

    public function test_bulan_dan_tahun_tidak_valid_dikembalikan_ke_periode_berjalan(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admins')
            ->get(route('admin.report', ['month' => 44, 'year' => 1200]));

        $response->assertOk();

        $data = $response->original->getData();

        $this->assertSame(5, $data['month']);
        $this->assertSame(2026, $data['year']);
    }
}

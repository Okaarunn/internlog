<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PermissionRequest;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermissionAttachmentTest extends TestCase
{
    use RefreshDatabase;

    private $intern;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 5, 18, 8, 0, 0));

        $this->intern = $this->createIntern();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_pengajuan_izin_menyimpan_lampiran_pdf(): void
    {
        Storage::fake('local');

        $this->actingAs($this->intern, 'interns');

        $file = UploadedFile::fake()->create('surat-dokter.pdf', 200, 'application/pdf');

        $this->post(route('permission.store'), [
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'sakit',
            'description' => 'Demam tinggi',
            'attachment' => $file,
        ])->assertRedirect();

        $permission = PermissionRequest::firstOrFail();

        $this->assertNotNull($permission->attachment_path);
        $this->assertSame('surat-dokter.pdf', $permission->attachment_name);
        $this->assertNotNull($permission->attachment_size);
        Storage::disk('local')->assertExists($permission->attachment_path);
    }

    public function test_pengajuan_izin_tanpa_lampiran_tetap_berhasil(): void
    {
        Storage::fake('local');

        $this->actingAs($this->intern, 'interns');

        $this->post(route('permission.store'), [
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'izin',
            'description' => 'Urusan kampus',
        ])->assertRedirect();

        $permission = PermissionRequest::firstOrFail();

        $this->assertNull($permission->attachment_path);
        $this->assertFalse($permission->hasAttachment());
    }

    public function test_lampiran_dengan_ekstensi_terlarang_ditolak(): void
    {
        Storage::fake('local');

        $this->actingAs($this->intern, 'interns');

        $this->post(route('permission.store'), [
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'izin',
            'description' => 'Coba unggah skrip',
            'attachment' => UploadedFile::fake()->create('jahat.php', 20, 'application/x-php'),
        ])->assertSessionHasErrors(['attachment']);

        $this->assertDatabaseCount('permission_requests', 0);
    }

    public function test_lampiran_melebihi_4mb_ditolak(): void
    {
        Storage::fake('local');

        $this->actingAs($this->intern, 'interns');

        $this->post(route('permission.store'), [
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'sakit',
            'description' => 'Berkas terlalu besar',
            'attachment' => UploadedFile::fake()->create('besar.pdf', 5120, 'application/pdf'),
        ])->assertSessionHasErrors(['attachment']);

        $this->assertDatabaseCount('permission_requests', 0);
    }

    public function test_admin_bisa_mengunduh_lampiran_izin(): void
    {
        Storage::fake('local');

        $permission = $this->createPermissionWithAttachment();

        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admins')
            ->get(route('admin.permission.attachment', $permission->id));

        $response->assertOk();
        $this->assertStringContainsString('surat-dokter.pdf', $response->headers->get('content-disposition'));
    }

    public function test_admin_biasa_juga_bisa_mengunduh_lampiran_izin(): void
    {
        Storage::fake('local');

        $permission = $this->createPermissionWithAttachment();
        $staff = $this->createStaffAdmin();

        $response = $this->actingAs($staff, 'admins')
            ->get(route('admin.permission.attachment', $permission->id));

        $response->assertOk();
        $this->assertStringContainsString('surat-dokter.pdf', $response->headers->get('content-disposition'));
    }

    public function test_halaman_izin_menampilkan_tautan_lampiran(): void
    {
        Storage::fake('local');

        $permission = $this->createPermissionWithAttachment();
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admins')
            ->get(route('admin.permission'))
            ->assertOk()
            ->assertSee('surat-dokter.pdf');
    }

    public function test_guest_tidak_bisa_mengunduh_lampiran(): void
    {
        Storage::fake('local');

        $permission = $this->createPermissionWithAttachment();

        $this->get(route('admin.permission.attachment', $permission->id))
            ->assertRedirect(route('admin-login.show'));
    }

    private function createPermissionWithAttachment(): PermissionRequest
    {
        $path = UploadedFile::fake()
            ->create('surat-dokter.pdf', 200, 'application/pdf')
            ->store('permission-attachments', 'local');

        return PermissionRequest::create([
            'intern_id' => $this->intern->id,
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'sakit',
            'reason' => 'Demam tinggi',
            'status' => 'pending',
            'attachment_path' => $path,
            'attachment_name' => 'surat-dokter.pdf',
            'attachment_mime' => 'application/pdf',
            'attachment_size' => 200 * 1024,
        ]);
    }
}

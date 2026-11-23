<?php

namespace Tests\Feature;

use App\Models\Absence;
use App\Models\Admin;
use App\Models\PermissionRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_bisa_membuka_semua_halaman_manajemen(): void
    {
        $superadmin = $this->createAdmin();

        $this->actingAs($superadmin, 'admins');

        $this->get(route('admin.department'))->assertOk();
        $this->get(route('admin.intern'))->assertOk();
        $this->get(route('admin.absence'))->assertOk();
        $this->get(route('admin.permission'))->assertOk();
        $this->get(route('admin.report'))->assertOk();
        $this->get(route('admin.account'))->assertOk();
    }

    public function test_admin_biasa_bisa_membuka_absensi_izin_peserta_dan_laporan(): void
    {
        $staff = $this->createStaffAdmin();

        $this->actingAs($staff, 'admins');

        $this->get(route('admin.absence'))->assertOk();
        $this->get(route('admin.permission'))->assertOk();
        $this->get(route('admin.intern'))->assertOk();
        $this->get(route('admin.report'))->assertOk();
    }

    public function test_admin_biasa_tidak_bisa_membuka_departemen_dan_kelola_akun(): void
    {
        $staff = $this->createStaffAdmin();

        $this->actingAs($staff, 'admins');

        $this->get(route('admin.department'))->assertForbidden();
        $this->get(route('admin.account'))->assertForbidden();
    }

    public function test_admin_biasa_tidak_bisa_menambah_peserta_atau_departemen(): void
    {
        $staff = $this->createStaffAdmin();

        $this->actingAs($staff, 'admins');

        $this->post(route('admin.intern.store'), [
            'department_id' => 'whatever',
            'nin' => '3516102909040002',
            'name' => 'Peserta Baru',
            'gender' => 'laki-laki',
            'address' => 'Jl. Contoh',
            'phone' => '081234567899',
            'start_date' => '2026-05-01',
            'end_date' => '2026-05-31',
            'username' => 'pesertabaru',
            'password' => 'rahasia123',
        ])->assertForbidden();

        $this->assertDatabaseCount('interns', 0);

        $this->post(route('admin.department.store'), [
            'name' => 'Marketing',
            'start_time' => '08:00',
            'end_time' => '17:00',
        ])->assertForbidden();

        $this->assertDatabaseCount('departments', 0);
    }

    public function test_admin_biasa_tetap_bisa_mengubah_absensi_dan_memutuskan_izin(): void
    {
        $staff = $this->createStaffAdmin();
        $intern = $this->createIntern();

        $absence = Absence::create([
            'intern_id' => $intern->id,
            'date' => '2026-05-19',
            'status' => 'hadir',
            'validation_status' => 'menunggu',
        ]);

        $permission = PermissionRequest::create([
            'intern_id' => $intern->id,
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-20',
            'type' => 'izin',
            'reason' => 'Acara keluarga',
            'status' => 'pending',
        ]);

        $this->actingAs($staff, 'admins');

        $this->put(route('admin.absence.update', $absence->id), [
            'status' => 'terlambat',
            'validation_status' => 'disetujui',
        ])->assertRedirect();

        $this->assertDatabaseHas('absences', [
            'id' => $absence->id,
            'status' => 'terlambat',
            'validation_status' => 'disetujui',
        ]);

        $this->put(route('admin.permission.update', $permission->id), [
            'status' => 'approved',
        ])->assertRedirect();

        $this->assertDatabaseHas('permission_requests', [
            'id' => $permission->id,
            'status' => 'approved',
            'approved_by' => $staff->id,
        ]);
    }

    public function test_admin_biasa_bisa_mengedit_dan_menghapus_peserta_tetapi_tidak_bisa_menambah(): void
    {
        $staff = $this->createStaffAdmin();
        $intern = $this->createIntern();
        $internTarget = $this->createIntern([
            'name' => 'Peserta Dihapus',
            'username' => 'hapuspeserta',
            'nin' => '3516102906240088',
            'phone' => '089681117988',
        ]);

        $this->actingAs($staff, 'admins');

        // Pastikan di halaman manajemen peserta tombol aksi edit/hapus tampil dan tombol tambah tidak tampil
        $response = $this->get(route('admin.intern'));
        $response->assertOk();
        $response->assertDontSee('Tambah Peserta');
        $response->assertDontSee('Hanya lihat');
        $response->assertSee("edit-intern-modal-{$intern->id}");
        $response->assertSee("delete-intern-modal-{$intern->id}");

        // Admin biasa berhasil mengedit peserta
        $this->put(route('admin.intern.update', $intern->id), [
            'department_id' => $intern->department_id,
            'nin'           => $intern->nin,
            'name'          => 'Attius Andrew Updated By Staff',
            'gender'        => 'laki-laki',
            'address'       => 'Jl. Baru Saja Pindah No. 10',
            'phone'         => $intern->phone,
            'start_date'    => '2026-05-01',
            'end_date'      => '2026-05-31',
            'username'      => $intern->username,
            'password'      => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('interns', [
            'id' => $intern->id,
            'name' => 'Attius Andrew Updated By Staff',
            'address' => 'Jl. Baru Saja Pindah No. 10',
        ]);

        // Admin biasa berhasil menghapus peserta
        $this->delete(route('admin.intern.destroy', $internTarget->id))->assertRedirect();

        $this->assertDatabaseMissing('interns', [
            'id' => $internTarget->id,
        ]);
    }

    public function test_superadmin_bisa_membuat_admin_baru_dengan_role_admin(): void
    {
        $superadmin = $this->createAdmin();

        $this->actingAs($superadmin, 'admins');

        $this->post(route('admin.account.store'), [
            'name' => 'Petugas Baru',
            'username' => 'petugasbaru',
            'role' => Admin::ROLE_ADMIN,
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ])->assertRedirect();

        $this->assertDatabaseHas('admins', [
            'username' => 'petugasbaru',
            'role' => Admin::ROLE_ADMIN,
        ]);
    }

    public function test_pembuatan_akun_gagal_jika_password_tidak_dikonfirmasi(): void
    {
        $superadmin = $this->createAdmin();

        $this->actingAs($superadmin, 'admins');

        $this->post(route('admin.account.store'), [
            'name' => 'Petugas Baru',
            'username' => 'petugasbaru',
            'role' => Admin::ROLE_ADMIN,
            'password' => 'rahasia12345',
            'password_confirmation' => 'beda1234567',
        ])->assertSessionHasErrors(['password']);

        $this->assertDatabaseMissing('admins', ['username' => 'petugasbaru']);
    }

    public function test_superadmin_terakhir_tidak_bisa_diturunkan_menjadi_admin(): void
    {
        $superadmin = $this->createAdmin();

        $this->actingAs($superadmin, 'admins');

        $this->put(route('admin.account.update', $superadmin->id), [
            'name' => $superadmin->name,
            'username' => $superadmin->username,
            'role' => Admin::ROLE_ADMIN,
        ])->assertRedirect();

        $this->assertDatabaseHas('admins', [
            'id' => $superadmin->id,
            'role' => Admin::ROLE_SUPERADMIN,
        ]);
    }

    public function test_superadmin_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $superadmin = $this->createSuperadminWithPeer();
        $self = $superadmin;

        $this->actingAs($self, 'admins');

        $this->delete(route('admin.account.destroy', $self->id))->assertRedirect();

        $this->assertDatabaseHas('admins', ['id' => $self->id, 'deleted_at' => null]);
    }

    public function test_superadmin_bisa_menghapus_admin_lain(): void
    {
        $superadmin = $this->createAdmin();
        $staff = $this->createStaffAdmin();

        $this->actingAs($superadmin, 'admins');

        $this->delete(route('admin.account.destroy', $staff->id))->assertRedirect();

        $this->assertSoftDeleted('admins', ['id' => $staff->id]);
    }

    public function test_admin_biasa_tidak_bisa_membuat_akun_admin(): void
    {
        $staff = $this->createStaffAdmin();

        $this->actingAs($staff, 'admins');

        $this->post(route('admin.account.store'), [
            'name' => 'Penyusup',
            'username' => 'penyusup',
            'role' => Admin::ROLE_SUPERADMIN,
            'password' => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ])->assertForbidden();

        $this->assertDatabaseMissing('admins', ['username' => 'penyusup']);
    }

    public function test_role_tidak_dikenal_tidak_mendapat_akses_apa_pun(): void
    {
        $mystery = $this->createAdmin(['username' => 'misteri', 'role' => 'entah']);

        $this->assertFalse($mystery->isSuperadmin());
        $this->assertSame([], $mystery->capabilities());

        $this->actingAs($mystery, 'admins');

        $this->get(route('admin.absence'))->assertForbidden();
    }

    private function createSuperadminWithPeer(): Admin
    {
        $this->createStaffAdmin(['username' => 'rekan', 'role' => Admin::ROLE_SUPERADMIN]);

        return $this->createAdmin();
    }
}

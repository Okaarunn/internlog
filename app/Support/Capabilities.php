<?php

namespace App\Support;

class Capabilities
{
    public const DEPARTMENT_VIEW = 'department.view';
    public const DEPARTMENT_MANAGE = 'department.manage';

    public const INTERN_VIEW = 'intern.view';
    public const INTERN_CREATE = 'intern.create';
    public const INTERN_MANAGE = 'intern.manage';

    public const ABSENCE_VIEW = 'absence.view';
    public const ABSENCE_MANAGE = 'absence.manage';

    public const PERMISSION_VIEW = 'permission.view';
    public const PERMISSION_DECIDE = 'permission.decide';

    public const REPORT_VIEW = 'report.view';

    public const ADMIN_MANAGE = 'admin.manage';

    public const ALL = [
        self::DEPARTMENT_VIEW,
        self::DEPARTMENT_MANAGE,
        self::INTERN_VIEW,
        self::INTERN_CREATE,
        self::INTERN_MANAGE,
        self::ABSENCE_VIEW,
        self::ABSENCE_MANAGE,
        self::PERMISSION_VIEW,
        self::PERMISSION_DECIDE,
        self::REPORT_VIEW,
        self::ADMIN_MANAGE,
    ];

    /**
     * Labels shown when a superadmin edits an account, so the checklist in the
     * UI uses the same wording as the capability it grants.
     */
    public const LABELS = [
        self::DEPARTMENT_VIEW => 'Lihat departemen',
        self::DEPARTMENT_MANAGE => 'Kelola departemen',
        self::INTERN_VIEW => 'Lihat peserta',
        self::INTERN_CREATE => 'Tambah peserta',
        self::INTERN_MANAGE => 'Kelola peserta (edit/hapus)',
        self::ABSENCE_VIEW => 'Lihat absensi',
        self::ABSENCE_MANAGE => 'Kelola absensi',
        self::PERMISSION_VIEW => 'Lihat izin',
        self::PERMISSION_DECIDE => 'Setujui izin',
        self::REPORT_VIEW => 'Lihat laporan',
        self::ADMIN_MANAGE => 'Kelola akun admin',
    ];
}

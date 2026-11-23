<?php

use App\Http\Controllers\Admin\AbsenceManagementController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Intern\AbsenceController;
use App\Http\Controllers\Intern\AuthController as InternAuthController;
use App\Http\Controllers\Intern\DashboardController;
use App\Http\Controllers\Intern\PermissionController;
use App\Http\Controllers\Admin\InternController;
use App\Http\Controllers\Admin\PermissionManagementController;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/*
Authentication routes admin and user
*/

// routes/web.php
Route::get('/cron/mark-alpha', function (Request $request) {
    \Log::info('Cron job started', ['timestamp' => now()]);

    // Membaca header Authorization dari Vercel: "Bearer <token>"
    $authHeader = $request->header('Authorization');
    $token = null;

    if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        $token = $matches[1];
    } else {
        // Fallback ke query parameter (opsional untuk testing manual)
        $token = $request->query('token');
    }

    // Bandingkan dengan CRON_SECRET dari Environment Variable
    if ($token !== env('CRON_SECRET') && $token !== config('app.cron_secret')) {
        \Log::error('Cron unauthorized access', ['provided_token' => $token]);
        abort(403, 'Unauthorized');
    }

    try {
        Artisan::call('absence:mark-alpha');
        $output = Artisan::output();
        \Log::info('Cron job completed successfully', ['output' => $output]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Absensi diproses',
            'output'  => $output,
            'timestamp' => now()
        ]);
    } catch (\Exception $e) {
        \Log::error('Cron job failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage(),
            'timestamp' => now()
        ], 500);
    }
});

// routes for auth intern
Route::middleware('auth:interns')->group(function () {
    // routes/web.php
    Route::get('/', [DashboardController::class, 'index'])->name('intern.dashboard');

    // logout
    Route::post('/logout', [InternAuthController::class, 'logout'])->name('logout');

    Route::post('/checkin', [AbsenceController::class, 'checkin'])->name('checkin');
    Route::post('/checkout', [AbsenceController::class, 'checkout'])->name('checkout');
    Route::post('/permission', [PermissionController::class, 'store'])->name('permission.store');
});

// routes for guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [InternAuthController::class, 'showLoginForm'])->name('login.show');
    Route::post('/login', [InternAuthController::class, 'login'])->name('login.submit');
});


// routes for auth admin
Route::middleware(['admin.auth', 'prevent.back'])->group(function () {

    // dashboard
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])
        ->name('admin.dashboard');

    // departments
    Route::middleware('capability:department.view')->group(function () {
        Route::get('/admin/department', [DepartmentController::class, 'index'])->name('admin.department');
    });
    Route::middleware('capability:department.manage')->group(function () {
        Route::post('/admin/department', [DepartmentController::class, 'store'])->name('admin.department.store');
        Route::put('/admin/department/{id}', [DepartmentController::class, 'update'])->name('admin.department.update');
        Route::delete('/admin/department/{id}', [DepartmentController::class, 'destroy'])->name('admin.department.destroy');
    });

    // intern
    Route::middleware('capability:intern.view')->group(function () {
        Route::get('/admin/intern', [InternController::class, 'index'])->name('admin.intern');
    });
    Route::middleware('capability:intern.create')->group(function () {
        Route::post('/admin/intern', [InternController::class, 'store'])->name('admin.intern.store');
    });
    Route::middleware('capability:intern.manage')->group(function () {
        Route::put('/admin/intern/{id}', [InternController::class, 'update'])->name('admin.intern.update');
        Route::delete('/admin/intern/{id}', [InternController::class, 'destroy'])->name('admin.intern.destroy');
    });

    // absence
    Route::middleware('capability:absence.view')->group(function () {
        Route::get('/admin/absence', [AbsenceManagementController::class, 'index'])->name('admin.absence');
    });
    Route::middleware('capability:absence.manage')->group(function () {
        Route::put('/admin/absence/{id}', [AbsenceManagementController::class, 'update'])->name('admin.absence.update');
    });

    // permission
    Route::middleware('capability:permission.view')->group(function () {
        Route::get('/admin/permission', [PermissionManagementController::class, 'index'])->name('admin.permission');
    });
    Route::middleware('capability:permission.decide')->group(function () {
        Route::put('/admin/permission/{id}', [PermissionManagementController::class, 'update'])->name('admin.permission.update');
    });

    // Attachment read access follows whichever page can show the request.
    Route::get('/admin/permission/{id}/attachment', [PermissionManagementController::class, 'downloadAttachment'])
        ->middleware('capability:permission.view')
        ->name('admin.permission.attachment');

    // report
    Route::get('/admin/report', [ReportController::class, 'index'])
        ->middleware('capability:report.view')
        ->name('admin.report');

    // admin accounts
    Route::middleware('capability:admin.manage')->group(function () {
        Route::get('/admin/account', [AccountController::class, 'index'])->name('admin.account');
        Route::post('/admin/account', [AccountController::class, 'store'])->name('admin.account.store');
        Route::put('/admin/account/{id}', [AccountController::class, 'update'])->name('admin.account.update');
        Route::delete('/admin/account/{id}', [AccountController::class, 'destroy'])->name('admin.account.destroy');
    });

    // logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

// routes for guest
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin-login.show');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin-login.submit');
});

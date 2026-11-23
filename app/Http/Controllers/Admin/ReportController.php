<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Department;
use App\Models\Intern;
use App\Models\PermissionRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $departmentId = $request->input('department_id');

        $month = ($month >= 1 && $month <= 12) ? $month : (int) now()->month;
        $year = ($year >= 2000 && $year <= 2100) ? $year : (int) now()->year;

        $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
        $periodEnd = $periodStart->copy()->endOfMonth();

        $departments = Department::select('id', 'name')->orderBy('name')->get();

        $interns = Intern::query()
            ->with('department:id,name')
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->orderBy('name')
            ->get();

        // One grouped query per status keeps the recap from running a query per
        // participant, which matters once a period holds a few hundred rows.
        $absenceCounts = Absence::query()
            ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->whereIn('intern_id', $interns->pluck('id'))
            ->select('intern_id', 'status', 'validation_status', DB::raw('count(*) as total'))
            ->groupBy('intern_id', 'status', 'validation_status')
            ->get();

        $permissionCounts = PermissionRequest::query()
            ->whereBetween('start_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->whereIn('intern_id', $interns->pluck('id'))
            ->select('intern_id', 'status', DB::raw('count(*) as total'))
            ->groupBy('intern_id', 'status')
            ->get();

        $rows = $interns->map(function (Intern $intern) use ($absenceCounts, $permissionCounts) {
            $mine = $absenceCounts->where('intern_id', $intern->id);
            $permissions = $permissionCounts->where('intern_id', $intern->id);

            $approved = $mine->where('validation_status', 'disetujui');
            $pending = $mine->where('validation_status', 'menunggu');

            return [
                'intern' => $intern,
                'hadir' => (int) $approved->whereIn('status', ['hadir', 'terlambat'])->sum('total'),
                'izin' => (int) $approved->whereIn('status', ['izin', 'sakit'])->sum('total'),
                'alpha' => (int) $approved->where('status', 'alpha')->sum('total'),
                'menunggu' => (int) $pending->sum('total'),
                'pengajuan_izin' => (int) $permissions->count(),
                'pengajuan_disetujui' => (int) $permissions->where('status', 'approved')->count(),
            ];
        });

        $totals = [
            'hadir' => $rows->sum('hadir'),
            'izin' => $rows->sum('izin'),
            'alpha' => $rows->sum('alpha'),
            'menunggu' => $rows->sum('menunggu'),
        ];

        $departmentName = $departmentId
            ? $departments->firstWhere('id', $departmentId)?->name
            : null;

        return view('admin.report', compact(
            'rows',
            'totals',
            'departments',
            'departmentName',
            'periodStart',
            'periodEnd',
            'month',
            'year'
        ));
    }
}

<?php

namespace App\Http\Controllers\Intern;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\PermissionRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PermissionController extends Controller
{
    private const ATTACHMENT_DISK = 'local';

    private const ATTACHMENT_MAX_KB = 4096;

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'type'        => 'required|in:izin,sakit',
            'description' => 'required|string',
            'attachment'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:' . self::ATTACHMENT_MAX_KB],
        ], [
            'attachment.mimes' => 'Lampiran harus berupa JPG, PNG, atau PDF.',
            'attachment.max' => 'Ukuran lampiran maksimal 4 MB.',
        ]);

        $internId = Auth::guard('interns')->id();

        // Cek apakah sudah ada absen di salah satu tanggal tersebut
        $alreadyAbsent = Absence::where('intern_id', $internId)
            ->whereBetween('date', [$validated['start_date'], $validated['end_date']])
            ->exists();

        if ($alreadyAbsent) {
            noty()
                ->theme('sunset')
                ->closeWith(['click', 'button'])
                ->error('Sudah ada absensi di tanggal tersebut.');
            return redirect()->back();
        }

        $attachment = $this->storeAttachment($request);

        // Buat permission request
        $permissionRequest = PermissionRequest::create([
            'intern_id'  => $internId,
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'],
            'type'       => $validated['type'],
            'reason'     => $validated['description'],
            'status'     => 'pending',
            ...$attachment,
        ]);

        // Buat record absensi untuk setiap hari (kecuali Minggu)
        $start = Carbon::parse($validated['start_date']);
        $end   = Carbon::parse($validated['end_date']);

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            if ($date->isSunday()) continue;

            Absence::create([
                'intern_id'             => $internId,
                'permission_request_id' => $permissionRequest->id,
                'date'                  => $date->format('Y-m-d'),
                'status'                => $validated['type'],
                'validation_status'     => 'menunggu',
                'notes_out'             => $validated['description'],
            ]);
        }

        noty()
            ->theme('sunset')
            ->closeWith(['click', 'button'])
            ->success('Permintaan izin atau sakit berhasil diajukan.');
        return redirect()->back();
    }

    /**
     * Attachments sit on the private disk and are only reachable through a
     * route that checks ownership, because a sick note is personal data.
     */
    private function storeAttachment(Request $request): array
    {
        if (! $request->hasFile('attachment')) {
            return [];
        }

        $file = $request->file('attachment');

        return [
            'attachment_path' => $file->store('permission-attachments', self::ATTACHMENT_DISK),
            'attachment_name' => $file->getClientOriginalName(),
            'attachment_mime' => $file->getClientMimeType(),
            'attachment_size' => $file->getSize(),
        ];
    }
}

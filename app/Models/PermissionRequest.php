<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermissionRequest extends Model
{
    use SoftDeletes, HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'intern_id',
        'approved_by',
        'start_date',
        'end_date',
        'type',
        'reason',
        'status',
        'approved_at',
        'attachment_path',
        'attachment_name',
        'attachment_mime',
        'attachment_size',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
        'attachment_size' => 'integer',
    ];

    public function hasAttachment(): bool
    {
        return filled($this->attachment_path);
    }

    public function attachmentSizeLabel(): string
    {
        $bytes = (int) $this->attachment_size;

        if ($bytes <= 0) {
            return '-';
        }

        return $bytes >= 1024 * 1024
            ? number_format($bytes / 1024 / 1024, 1, ',', '.') . ' MB'
            : number_format($bytes / 1024, 0, ',', '.') . ' KB';
    }

    public function intern(): BelongsTo
    {
        return $this->belongsTo(Intern::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approved_by')->withTrashed();
    }

    public function absences()
    {
        return $this->intern->absences()
            ->whereBetween('date', [$this->start_date, $this->end_date]);
    }
}

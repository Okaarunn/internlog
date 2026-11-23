<?php

namespace App\Models;

use App\Support\Capabilities;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use SoftDeletes, HasUuids;

    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_ADMIN = 'admin';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
    ];

    protected $hidden = ['password'];

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function approvedPermissions(): HasMany
    {
        return $this->hasMany(PermissionRequest::class, 'approved_by');
    }

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function roleLabel(): string
    {
        return config("rbac.roles.{$this->role}.label", ucfirst((string) $this->role));
    }

    /**
     * Capabilities come from the role map in config/rbac.php. An unknown role
     * grants nothing rather than falling back to superadmin.
     */
    public function capabilities(): array
    {
        return config("rbac.roles.{$this->role}.capabilities", []);
    }

    public function can_do(string $capability): bool
    {
        return in_array($capability, $this->capabilities(), true);
    }

    public function scopeSuperadmins($query)
    {
        return $query->where('role', self::ROLE_SUPERADMIN);
    }
}

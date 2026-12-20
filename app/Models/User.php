<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_REPORTER = 'reporter';
    public const ROLE_MAINTENANCE = 'maintenance';
    public const ROLE_ADMIN = 'admin';

    public const ROLES = [
        self::ROLE_REPORTER,
        self::ROLE_MAINTENANCE,
        self::ROLE_ADMIN,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
        'department_or_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Reports submitted by this user.
     */
    public function submittedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    /**
     * Reports assigned to this maintenance technician.
     */
    public function assignedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'assigned_to');
    }

    /**
     * Status update / audit log entries authored by this user.
     */
    public function reportUpdates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isMaintenance(): bool
    {
        return $this->role === self::ROLE_MAINTENANCE;
    }

    public function isReporter(): bool
    {
        return $this->role === self::ROLE_REPORTER;
    }

    /**
     * Two-letter uppercase initials for avatar fallbacks.
     */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts) - 1], 0, 1));
        }

        return strtoupper(mb_substr($this->name, 0, 2));
    }

    /**
     * Public URL for the user's profile avatar, or null if not set.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/uploads/' . $this->avatar) : null;
    }
}

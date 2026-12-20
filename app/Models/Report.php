<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_REPORTED = 'Reported';
    public const STATUS_ASSIGNED = 'Assigned';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_FIXED = 'Fixed';
    public const STATUS_REJECTED = 'Rejected';

    public const ALL_STATUSES = [
        self::STATUS_REPORTED,
        self::STATUS_ASSIGNED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_FIXED,
        self::STATUS_REJECTED,
    ];

    public const OPEN_STATUSES = [
        self::STATUS_REPORTED,
        self::STATUS_ASSIGNED,
        self::STATUS_IN_PROGRESS,
    ];

    public const CLOSED_STATUSES = [
        self::STATUS_FIXED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'ticket_code',
        'reporter_id',
        'building_id',
        'room',
        'category_id',
        'description',
        'photo_before',
        'photo_after',
        'status',
        'assigned_to',
        'assigned_at',
        'in_progress_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'in_progress_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id')->withTrashed();
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class)->withTrashed();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to')->withTrashed();
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class)->orderBy('created_at', 'asc');
    }

    /**
     * Scope to reports that are not yet Fixed or Rejected.
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::OPEN_STATUSES);
    }

    /**
     * Scope to overdue open reports (older than 7 days).
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->open()->where('created_at', '<', now()->subDays(7));
    }

    /**
     * Allowed next statuses from the current workflow state.
     *
     * @return array<int, string>
     */
    public function allowedNextStatuses(): array
    {
        return match ($this->status) {
            self::STATUS_ASSIGNED => [self::STATUS_IN_PROGRESS, self::STATUS_REJECTED],
            self::STATUS_IN_PROGRESS => [self::STATUS_FIXED, self::STATUS_REJECTED],
            default => [],
        };
    }

    /**
     * Generate the next sequential ticket code (e.g. FIX-0006).
     */
    public static function generateTicketCode(): string
    {
        $lastId = (int) static::withTrashed()->max('id');
        return 'FIX-' . str_pad((string) ($lastId + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * CSS class for the outlined status chip.
     */
    public function getStatusCssClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ASSIGNED => 'status-assigned',
            self::STATUS_IN_PROGRESS => 'status-in-progress',
            self::STATUS_FIXED => 'status-fixed',
            self::STATUS_REJECTED => 'status-rejected',
            default => 'status-reported',
        };
    }

    public function getPhotoBeforeUrlAttribute(): string
    {
        return asset('storage/uploads/' . $this->photo_before);
    }

    public function getPhotoAfterUrlAttribute(): ?string
    {
        return $this->photo_after ? asset('storage/uploads/' . $this->photo_after) : null;
    }

    public function getIsOverdueAttribute(): bool
    {
        return in_array($this->status, self::OPEN_STATUSES, true)
            && $this->created_at !== null
            && $this->created_at->lt(now()->subDays(7));
    }
}

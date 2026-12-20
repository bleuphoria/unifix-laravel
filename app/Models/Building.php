<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    /**
     * All facility reports linked to this building.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Currently open reports for this building.
     */
    public function openReports(): HasMany
    {
        return $this->hasMany(Report::class)
            ->whereNotIn('status', [Report::STATUS_FIXED, Report::STATUS_REJECTED]);
    }
}

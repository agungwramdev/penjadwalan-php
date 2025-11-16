<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resource extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'type',
        'code',
        'description',
        'email',
        'phone',
        'skills',
        'max_hours_per_week',
        'is_active',
    ];

    protected $casts = [
        'skills' => 'json',
        'is_active' => 'boolean',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function getTotalHoursAttribute()
    {
        return $this->schedules()->sum('duration_hours');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'organization_id',
        'department_id',
        'resource_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'status',
        'day_of_week',
        'duration_hours',
        'attendees',
        'location',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'attendees' => 'json',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function isConflict()
    {
        return Schedule::where('resource_id', $this->resource_id)
            ->where('id', '!=', $this->id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) {
                $query->whereBetween('start_time', [$this->start_time, $this->end_time])
                    ->orWhereBetween('end_time', [$this->start_time, $this->end_time]);
            })
            ->exists();
    }
}

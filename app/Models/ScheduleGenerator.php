<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleGenerator extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'break_start_time',
        'break_end_time',
        'assigned_resources',
        'schedule_mode',
        'is_active'
    ];

    protected $casts = [
        'assigned_resources' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean'
    ];

    /**
     * Relationship: Milik organisasi mana
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Relationship: Template slots untuk jadwal tetap
     */
    public function templates()
    {
        return $this->hasMany(ScheduleTemplate::class);
    }
}

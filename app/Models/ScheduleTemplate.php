<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleTemplate extends Model
{
    protected $table = 'schedule_template_slots';

    protected $fillable = [
        'schedule_generator_id',
        'day_of_week',
        'week_number',
        'resource_id',
        'start_time',
        'end_time'
    ];

    public function scheduleGenerator()
    {
        return $this->belongsTo(ScheduleGenerator::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}

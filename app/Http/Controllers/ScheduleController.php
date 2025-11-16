<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Organization;
use App\Models\Department;
use App\Models\Resource;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::with('organization', 'department', 'resource')->get();
        return view('schedules.index', compact('schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $organizations = Organization::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $resources = Resource::where('is_active', true)->get();
        $statuses = ['scheduled', 'ongoing', 'completed', 'cancelled'];
        $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('schedules.create', compact('organizations', 'departments', 'resources', 'statuses', 'daysOfWeek'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'department_id' => 'nullable|exists:departments,id',
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date_format:Y-m-d H:i',
            'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
            'status' => 'required|string|in:scheduled,ongoing,completed,cancelled',
            'day_of_week' => 'required|string',
            'duration_hours' => 'nullable|integer|min:1',
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Convert string datetime to Carbon instances
        $validated['start_time'] = Carbon::createFromFormat('Y-m-d H:i', $validated['start_time']);
        $validated['end_time'] = Carbon::createFromFormat('Y-m-d H:i', $validated['end_time']);

        // Calculate duration if not provided
        if (!isset($validated['duration_hours']) || is_null($validated['duration_hours'])) {
            $validated['duration_hours'] = $validated['start_time']->diffInHours($validated['end_time']);
        }

        $schedule = Schedule::create($validated);

        // Check for conflicts
        if ($schedule->isConflict()) {
            $schedule->delete();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jadwal konflik dengan jadwal lain untuk resource ini');
        }

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $schedule = Schedule::with('organization', 'department', 'resource')->findOrFail($id);
        return view('schedules.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schedule = Schedule::findOrFail($id);
        $organizations = Organization::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $resources = Resource::where('is_active', true)->get();
        $statuses = ['scheduled', 'ongoing', 'completed', 'cancelled'];
        $daysOfWeek = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        return view('schedules.edit', compact('schedule', 'organizations', 'departments', 'resources', 'statuses', 'daysOfWeek'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'department_id' => 'nullable|exists:departments,id',
            'resource_id' => 'required|exists:resources,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date_format:Y-m-d H:i',
            'end_time' => 'required|date_format:Y-m-d H:i|after:start_time',
            'status' => 'required|string|in:scheduled,ongoing,completed,cancelled',
            'day_of_week' => 'required|string',
            'duration_hours' => 'nullable|integer|min:1',
            'location' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Convert string datetime to Carbon instances
        $validated['start_time'] = Carbon::createFromFormat('Y-m-d H:i', $validated['start_time']);
        $validated['end_time'] = Carbon::createFromFormat('Y-m-d H:i', $validated['end_time']);

        // Calculate duration if not provided
        if (!isset($validated['duration_hours']) || is_null($validated['duration_hours'])) {
            $validated['duration_hours'] = $validated['start_time']->diffInHours($validated['end_time']);
        }

        $schedule->update($validated);

        // Check for conflicts
        if ($schedule->isConflict()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jadwal konflik dengan jadwal lain untuk resource ini');
        }

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }
}

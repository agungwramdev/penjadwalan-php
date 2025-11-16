<?php

namespace App\Http\Controllers;

use App\Models\ScheduleGenerator;
use App\Models\Organization;
use App\Models\Resource;
use App\Models\Department;
use App\Services\ScheduleGeneratorService;
use Illuminate\Http\Request;

class ScheduleGeneratorController extends Controller
{
    protected $generatorService;

    public function __construct(ScheduleGeneratorService $generatorService)
    {
        $this->generatorService = $generatorService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generators = ScheduleGenerator::with('organization')->paginate(10);
        return view('schedule-generators.index', compact('generators'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $organizations = Organization::where('is_active', true)->get();
        return view('schedule-generators.create', compact('organizations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i',
            'schedule_mode' => 'required|in:fixed,random',
            'resource_ids' => 'required|array|min:1',
            'resource_ids.*' => 'required|exists:resources,id',
            'hours_per_week' => 'required|array|min:1',
            'hours_per_week.*' => 'required|numeric|min:0.5|max:40'
        ]);

        // Prepare assigned_resources array
        $assignedResources = [];
        $resourceIds = $request->input('resource_ids', []);
        $hourPerWeek = $request->input('hours_per_week', []);

        foreach ($resourceIds as $index => $resourceId) {
            if (!empty($resourceId) && isset($hourPerWeek[$index])) {
                $assignedResources[] = [
                    'resource_id' => (int) $resourceId,
                    'assignment_hours_per_week' => (float) $hourPerWeek[$index]
                ];
            }
        }

        if (empty($assignedResources)) {
            return back()->withErrors(['resource_ids' => 'Minimal 1 resource harus dipilih'])->withInput();
        }

        $generator = ScheduleGenerator::create([
            'organization_id' => $validated['organization_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'break_start_time' => $validated['break_start_time'] ?? '12:00',
            'break_end_time' => $validated['break_end_time'] ?? '13:00',
            'schedule_mode' => $validated['schedule_mode'],
            'assigned_resources' => $assignedResources,
            'is_active' => true
        ]);

        return redirect()->route('schedule-generators.show', $generator)->with('success', 'Schedule generator berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(ScheduleGenerator $scheduleGenerator)
    {
        $scheduleGenerator->load('organization');
        return view('schedule-generators.show', compact('scheduleGenerator'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ScheduleGenerator $scheduleGenerator)
    {
        $scheduleGenerator->load('organization');
        $organizations = Organization::where('is_active', true)->get();
        return view('schedule-generators.edit', compact('scheduleGenerator', 'organizations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ScheduleGenerator $scheduleGenerator)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i',
            'schedule_mode' => 'required|in:fixed,random',
            'resource_ids' => 'required|array|min:1',
            'resource_ids.*' => 'required|exists:resources,id',
            'hours_per_week' => 'required|array|min:1',
            'hours_per_week.*' => 'required|numeric|min:0.5|max:40'
        ]);

        // Prepare assigned_resources array
        $assignedResources = [];
        $resourceIds = $request->input('resource_ids', []);
        $hourPerWeek = $request->input('hours_per_week', []);

        foreach ($resourceIds as $index => $resourceId) {
            if (!empty($resourceId) && isset($hourPerWeek[$index])) {
                $assignedResources[] = [
                    'resource_id' => (int) $resourceId,
                    'assignment_hours_per_week' => (float) $hourPerWeek[$index]
                ];
            }
        }

        if (empty($assignedResources)) {
            return back()->withErrors(['resource_ids' => 'Minimal 1 resource harus dipilih'])->withInput();
        }

        $scheduleGenerator->update([
            'organization_id' => $validated['organization_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'break_start_time' => $validated['break_start_time'] ?? '12:00',
            'break_end_time' => $validated['break_end_time'] ?? '13:00',
            'schedule_mode' => $validated['schedule_mode'],
            'assigned_resources' => $assignedResources
        ]);

        return redirect()->route('schedule-generators.show', $scheduleGenerator)->with('success', 'Schedule generator berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScheduleGenerator $scheduleGenerator)
    {
        $scheduleGenerator->delete();
        return redirect()->route('schedule-generators.index')->with('success', 'Schedule generator berhasil dihapus');
    }

    /**
     * Generate schedules dari schedule generator
     */
    public function generate(Request $request, ScheduleGenerator $scheduleGenerator)
    {
        // Validasi: untuk mode fixed, harus ada template yang dikonfigurasi
        if ($scheduleGenerator->schedule_mode === 'fixed') {
            $templateCount = $scheduleGenerator->templates()
                ->where('week_number', 1)
                ->count();

            if ($templateCount === 0) {
                return redirect()->route('schedule-generators.show', $scheduleGenerator)
                    ->with('error', 'Template jadwal belum dikonfigurasi. Silakan konfigurasi template terlebih dahulu sebelum generate jadwal.');
            }
        }

        $result = $this->generatorService->generateSchedules($scheduleGenerator);

        if ($result['success']) {
            return redirect()->route('schedule-generators.show', $scheduleGenerator)
                ->with('success', $result['message']);
        } else {
            return redirect()->route('schedule-generators.show', $scheduleGenerator)
                ->with('error', $result['message']);
        }
    }

    /**
     * Delete schedules yang di-generate dari schedule generator
     */
    public function deleteSchedules(Request $request, ScheduleGenerator $scheduleGenerator)
    {
        $result = $this->generatorService->deleteGeneratedSchedules($scheduleGenerator);

        if ($result['success']) {
            return redirect()->route('schedule-generators.show', $scheduleGenerator)
                ->with('success', $result['message']);
        } else {
            return redirect()->route('schedule-generators.show', $scheduleGenerator)
                ->with('error', $result['message']);
        }
    }

    /**
     * Get resources by organization (untuk AJAX)
     */
    public function getResourcesByOrganization(Organization $organization)
    {
        $resources = Resource::whereHas('department', function ($query) use ($organization) {
            $query->where('organization_id', $organization->id);
        })->get(['id', 'name', 'type', 'code']);

        return response()->json($resources);
    }

    /**
     * Show form for editing template slots
     */
    public function templatesEdit(ScheduleGenerator $scheduleGenerator)
    {
        $scheduleGenerator->load(['organization', 'templates']);

        // Get resources for this organization
        $resources = Resource::whereHas('department', function ($query) use ($scheduleGenerator) {
            $query->where('organization_id', $scheduleGenerator->organization_id);
        })->get();

        // Get existing templates grouped by day
        $dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $existingTemplates = $scheduleGenerator->templates()
            ->where('week_number', 1)
            ->get()
            ->groupBy('day_of_week');

        return view('schedule-generators.templates', compact('scheduleGenerator', 'resources', 'dayNames', 'existingTemplates'));
    }

    /**
     * Save template slots
     */
    public function templatesSave(Request $request, ScheduleGenerator $scheduleGenerator)
    {
        // Validate incoming template data
        $validated = $request->validate([
            'templates' => 'required|array',
            'templates.*.day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'templates.*.resource_id' => 'required|exists:resources,id',
            'templates.*.start_time' => 'required|date_format:H:i',
            'templates.*.end_time' => 'required|date_format:H:i'
        ]);

        // Delete existing templates for week 1
        $scheduleGenerator->templates()->where('week_number', 1)->delete();

        // Create new templates
        foreach ($validated['templates'] as $template) {
            $scheduleGenerator->templates()->create([
                'day_of_week' => $template['day_of_week'],
                'week_number' => 1,
                'resource_id' => $template['resource_id'],
                'start_time' => $template['start_time'],
                'end_time' => $template['end_time']
            ]);
        }

        return redirect()->route('schedule-generators.show', $scheduleGenerator)
            ->with('success', 'Template jadwal berhasil disimpan');
    }
}

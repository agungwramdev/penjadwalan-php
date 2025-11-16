<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Department;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = Resource::with('department')->get();
        return view('resources.index', compact('resources'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $types = ['guru', 'dosen', 'karyawan', 'ruangan', 'peralatan', 'lainnya'];
        return view('resources.create', compact('departments', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:guru,dosen,karyawan,ruangan,peralatan,lainnya',
            'code' => 'required|string|unique:resources',
            'description' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'max_hours_per_week' => 'nullable|integer|min:1',
        ]);

        if (!isset($validated['max_hours_per_week'])) {
            $validated['max_hours_per_week'] = 40;
        }

        Resource::create($validated);

        return redirect()->route('resources.index')
            ->with('success', 'Resource berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $resource = Resource::with('department', 'schedules')->findOrFail($id);
        return view('resources.show', compact('resource'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $resource = Resource::findOrFail($id);
        $departments = Department::where('is_active', true)->get();
        $types = ['guru', 'dosen', 'karyawan', 'ruangan', 'peralatan', 'lainnya'];
        return view('resources.edit', compact('resource', 'departments', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $resource = Resource::findOrFail($id);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:guru,dosen,karyawan,ruangan,peralatan,lainnya',
            'code' => 'required|string|unique:resources,code,' . $id,
            'description' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'max_hours_per_week' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $resource->update($validated);

        return redirect()->route('resources.index')
            ->with('success', 'Resource berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $resource = Resource::findOrFail($id);
        $resource->delete();

        return redirect()->route('resources.index')
            ->with('success', 'Resource berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        $buildings = Building::withTrashed()
            ->withCount([
                'reports as total_reports',
                'reports as active_reports' => fn ($q) => $q->whereIn('status', Report::OPEN_STATUSES),
            ])
            ->orderByRaw('deleted_at IS NOT NULL ASC')
            ->orderBy('name')
            ->get();

        return view('admin.buildings.index', compact('buildings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9\-]+$/', 'unique:buildings,code'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Building::create([
            'name' => trim($validated['name']),
            'code' => $validated['code'],
            'description' => $validated['description'] ?: null,
        ]);

        return redirect()->route('admin.buildings.index')
            ->with('success', "Building '{$validated['name']}' ({$validated['code']}) created successfully.");
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('buildings', 'code')->ignore($building->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $building->update([
            'name' => trim($validated['name']),
            'code' => $validated['code'],
            'description' => $validated['description'] ?: null,
        ]);

        return redirect()->route('admin.buildings.index')
            ->with('success', "Building '{$building->name}' updated successfully.");
    }

    public function destroy(Building $building): RedirectResponse
    {
        $building->delete();

        return redirect()->route('admin.buildings.index')
            ->with('info', 'Building deactivated.');
    }

    public function restore(int $id): RedirectResponse
    {
        $building = Building::withTrashed()->findOrFail($id);
        $building->restore();

        return redirect()->route('admin.buildings.index')
            ->with('success', "Building '{$building->name}' reactivated.");
    }
}

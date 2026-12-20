<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function __construct(private readonly UploadService $uploader)
    {
    }

    /**
     * Display the logged-in technician's assigned work orders queue.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Report::with(['building', 'category', 'reporter', 'technician']);
        if ($user->isMaintenance()) {
            $query->where('assigned_to', $user->id);
        } else {
            $query->whereNotNull('assigned_to');
        }

        if ($status = trim((string) $request->query('status', ''))) {
            if (in_array($status, Report::ALL_STATUSES, true)) {
                $query->where('status', $status);
            }
        }

        if ($buildingId = $request->query('building_id')) {
            $query->where('building_id', (int) $buildingId);
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', (int) $categoryId);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                    ->orWhere('room', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $reports = $query->oldest('created_at')->paginate(10)->withQueryString();
        $buildings = Building::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('maintenance.index', compact('reports', 'buildings', 'categories'));
    }

    /**
     * Show the work order servicing screen.
     */
    public function show(Request $request, Report $report): View
    {
        $user = $request->user();
        if ($user->isMaintenance() && (int) $report->assigned_to !== (int) $user->id) {
            abort(403, 'This ticket is not assigned to your maintenance account.');
        }

        $report->load(['building', 'category', 'reporter', 'technician', 'updates.user']);
        $allowedNextStatuses = $report->allowedNextStatuses();

        return view('maintenance.work-order', compact('report', 'allowedNextStatuses'));
    }

    /**
     * Process a status transition with state machine enforcement and mandatory post-repair photo on Fixed.
     */
    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $user = $request->user();
        if ($user->isMaintenance() && (int) $report->assigned_to !== (int) $user->id) {
            abort(403, 'Unauthorized work order.');
        }

        $allowedNextStatuses = $report->allowedNextStatuses();
        if (empty($allowedNextStatuses)) {
            return redirect()->route('maintenance.work-order', $report)
                ->with('warning', 'This work order is already in a terminal status (' . $report->status . ').');
        }

        $validated = $request->validate([
            'new_status' => ['required', 'string', Rule::in($allowedNextStatuses)],
            'remarks' => ['required', 'string', 'min:5', 'max:2000'],
            'photo_after' => [
                Rule::requiredIf(fn () => $request->input('new_status') === Report::STATUS_FIXED),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'new_status.in' => 'Invalid status transition from ' . $report->status . '.',
            'photo_after.required' => 'A post-repair verification photo is required when marking a ticket as Fixed.',
        ]);

        $photoFilename = null;
        if ($request->hasFile('photo_after')) {
            $photoFilename = $this->uploader->storeImage($request->file('photo_after'));
        }

        DB::transaction(function () use ($report, $user, $validated, $photoFilename) {
            $oldStatus = $report->status;
            $newStatus = $validated['new_status'];

            $updates = ['status' => $newStatus];
            if ($newStatus === Report::STATUS_IN_PROGRESS && ! $report->in_progress_at) {
                $updates['in_progress_at'] = now();
            }
            if (in_array($newStatus, [Report::STATUS_FIXED, Report::STATUS_REJECTED], true)) {
                $updates['resolved_at'] = now();
            }
            if ($newStatus === Report::STATUS_FIXED && $photoFilename) {
                $updates['photo_after'] = $photoFilename;
            }

            $report->update($updates);

            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => $user->id,
                'status_from' => $oldStatus,
                'status_to' => $newStatus,
                'remarks' => trim($validated['remarks']),
                'photo_attachment' => $photoFilename,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('maintenance.work-order', $report)
            ->with('success', "Work order {$report->ticket_code} updated to {$validated['new_status']}.");
    }
}

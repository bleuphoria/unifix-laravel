<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private readonly UploadService $uploader)
    {
    }

    /**
     * Shared reports table with filtering (status, building, category, search) & pagination.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $query = Report::with(['building', 'category', 'reporter', 'technician']);

        if ($user->isReporter()) {
            $query->where('reporter_id', $user->id);
        } elseif ($user->isMaintenance()) {
            $query->where('assigned_to', $user->id);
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

        $perPage = in_array((int) $request->query('per_page'), [10, 15, 25], true)
            ? (int) $request->query('per_page')
            : 10;

        $reports = $query->latest('created_at')->paginate($perPage)->withQueryString();
        $buildings = Building::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact('reports', 'buildings', 'categories'));
    }

    public function create(): View
    {
        $buildings = Building::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.create', compact('buildings', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room' => ['required', 'string', 'max:60'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'photo_before' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoFilename = $this->uploader->storeImage($request->file('photo_before'));

        $report = DB::transaction(function () use ($request, $validated, $photoFilename) {
            $report = Report::create([
                'ticket_code' => Report::generateTicketCode(),
                'reporter_id' => $request->user()->id,
                'building_id' => $validated['building_id'],
                'room' => trim($validated['room']),
                'category_id' => $validated['category_id'],
                'description' => trim($validated['description']),
                'photo_before' => $photoFilename,
                'status' => Report::STATUS_REPORTED,
            ]);

            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'status_from' => null,
                'status_to' => Report::STATUS_REPORTED,
                'remarks' => 'Issue submitted by reporter with photo evidence.',
                'created_at' => now(),
            ]);

            return $report;
        });

        return redirect()->route('reports.show', $report)
            ->with('success', "Ticket {$report->ticket_code} submitted successfully.");
    }

    public function show(Request $request, Report $report): View
    {
        $this->authorizeView($request->user(), $report);

        $report->load(['building', 'category', 'reporter', 'technician', 'updates.user']);
        $technicians = $request->user()->isAdmin()
            ? User::where('role', User::ROLE_MAINTENANCE)->orderBy('name')->get()
            : collect();

        return view('reports.show', compact('report', 'technicians'));
    }

    public function edit(Request $request, Report $report): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && (int) $report->reporter_id !== (int) $user->id) {
            abort(403, 'You can only edit reports that you submitted.');
        }

        if ($report->status !== Report::STATUS_REPORTED && ! $user->isAdmin()) {
            return redirect()->route('reports.show', $report)
                ->with('warning', 'This report can no longer be edited because it has already been assigned.');
        }

        $buildings = Building::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('reports.edit', compact('report', 'buildings', 'categories'));
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && (int) $report->reporter_id !== (int) $user->id) {
            abort(403, 'You can only edit reports that you submitted.');
        }

        if ($report->status !== Report::STATUS_REPORTED && ! $user->isAdmin()) {
            return redirect()->route('reports.show', $report)
                ->with('warning', 'Only unassigned (Reported) tickets can be modified.');
        }

        $validated = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room' => ['required', 'string', 'max:60'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'photo_before' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo_before')) {
            $newPhoto = $this->uploader->storeImage($request->file('photo_before'));
            $this->uploader->delete($report->photo_before);
            $report->photo_before = $newPhoto;
        }

        $report->fill([
            'building_id' => $validated['building_id'],
            'room' => trim($validated['room']),
            'category_id' => $validated['category_id'],
            'description' => trim($validated['description']),
        ])->save();

        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'status_from' => $report->status,
            'status_to' => $report->status,
            'remarks' => 'Report details updated by ' . $user->name . '.',
            'created_at' => now(),
        ]);

        return redirect()->route('reports.show', $report)
            ->with('success', "Ticket {$report->ticket_code} updated successfully.");
    }

    public function destroy(Request $request, Report $report): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAdmin() && (int) $report->reporter_id !== (int) $user->id) {
            abort(403, 'You are not authorized to delete this report.');
        }

        if (! $user->isAdmin() && $report->status !== Report::STATUS_REPORTED) {
            return redirect()->route('reports.show', $report)
                ->with('warning', 'Assigned or resolved reports cannot be withdrawn.');
        }

        $ticketCode = $report->ticket_code;
        $report->delete(); // Soft delete preserves audit history

        return redirect()->route('reports.index')
            ->with('info', "Ticket {$ticketCode} has been removed.");
    }

    /**
     * Enforce strict record-level access control for viewing a report.
     */
    private function authorizeView(User $user, Report $report): void
    {
        if ($user->isReporter() && (int) $report->reporter_id !== (int) $user->id) {
            abort(403, 'You are only permitted to inspect facility reports submitted under your account.');
        }

        if ($user->isMaintenance() && (int) $report->assigned_to !== (int) $user->id) {
            abort(403, 'This facility ticket is not assigned to you. Maintenance staff can only view assigned tasks.');
        }
    }
}

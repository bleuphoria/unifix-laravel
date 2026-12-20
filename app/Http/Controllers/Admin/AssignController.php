<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignController extends Controller
{
    public function store(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'technician_id' => ['required', 'integer', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $technician = User::where('id', $validated['technician_id'])
            ->where('role', User::ROLE_MAINTENANCE)
            ->first();

        if (! $technician) {
            return redirect()->route('reports.show', $report)
                ->with('danger', 'Selected technician is inactive or invalid.');
        }

        $admin = $request->user();

        DB::transaction(function () use ($report, $technician, $admin, $validated) {
            $oldStatus = $report->status;

            $report->update([
                'assigned_to' => $technician->id,
                'assigned_at' => now(),
                'status' => Report::STATUS_ASSIGNED,
            ]);

            $remarks = "Work order assigned to {$technician->name} by Administrator {$admin->name}.";
            if (! empty($validated['notes'])) {
                $remarks .= ' Instructions: ' . trim($validated['notes']);
            }

            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => $admin->id,
                'status_from' => $oldStatus,
                'status_to' => Report::STATUS_ASSIGNED,
                'remarks' => $remarks,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('reports.show', $report)
            ->with('success', "Ticket {$report->ticket_code} assigned to {$technician->name}.");
    }
}

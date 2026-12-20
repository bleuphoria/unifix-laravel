@extends('layouts.app')
@section('title', $report->ticket_code)

@section('content')
<!-- Print-Only Institutional Header -->
<div class="print-only-header mb-4 pb-2 border-bottom">
    <h2 class="h4 fw-bold mb-0">UniFix — Official Facility Work Order</h2>
    <div class="small text-muted">Ticket {{ $report->ticket_code }} • Printed {{ now()->format('Y-m-d H:i') }}</div>
</div>

<div class="page-header">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="page-title font-mono">{{ $report->ticket_code }}</h1>
            @include('partials.status-chip', ['status' => $report->status])
            @if ($report->is_overdue)
                <span class="badge text-bg-danger">Overdue</span>
            @endif
        </div>
        <p class="page-subtitle">{{ $report->building->name }} — {{ $report->room }} • {{ $report->category->name }}</p>
    </div>

    <div class="d-flex gap-2 flex-wrap no-print">
        <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>

        @if (auth()->user()->isAdmin() || (auth()->user()->isMaintenance() && (int) $report->assigned_to === (int) auth()->id()))
            @if ($report->assigned_to)
                <a href="{{ route('maintenance.work-order', $report) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-wrench-adjustable"></i> Service Work Order
                </a>
            @endif
        @endif

        @if (auth()->user()->isAdmin() || ((int) $report->reporter_id === (int) auth()->id() && $report->status === \App\Models\Report::STATUS_REPORTED))
            <a href="{{ route('reports.edit', $report) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('Withdraw ticket {{ $report->ticket_code }}?');" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Details & Photos -->
    <div class="col-12 col-lg-8">
        <div class="card border-cf mb-4">
            <div class="card-header bg-white">Issue Details</div>
            <div class="card-body">
                <p class="mb-3" style="white-space: pre-line;">{{ $report->description }}</p>

                <div class="row g-3 small border-top pt-3">
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Reported By</div>
                        <div class="fw-semibold text-navy">{{ $report->reporter->name }}</div>
                        <div class="text-muted">{{ $report->reporter->department_or_id ?? '—' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Assigned Technician</div>
                        <div class="fw-semibold text-navy">{{ $report->technician?->name ?? 'Unassigned' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Submitted</div>
                        <div class="font-mono text-navy">{{ $report->created_at?->format('M j, Y H:i') }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Resolved</div>
                        <div class="font-mono text-navy">{{ $report->resolved_at?->format('M j, Y H:i') ?? 'Pending' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Before & After Photo Comparison -->
        <div class="card border-cf">
            <div class="card-header bg-white">Photographic Evidence</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="small fw-semibold text-navy mb-2">Before Repair (Initial Report)</div>
                        <div class="report-photo-card">
                            <a href="{{ $report->photo_before_url }}" data-lightbox-src="{{ $report->photo_before_url }}" data-lightbox-caption="Before Repair — {{ $report->ticket_code }}">
                                <img src="{{ $report->photo_before_url }}" alt="Before repair photo">
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="small fw-semibold text-navy mb-2">After Repair (Verification Proof)</div>
                        @if ($report->photo_after_url)
                            <div class="report-photo-card">
                                <a href="{{ $report->photo_after_url }}" data-lightbox-src="{{ $report->photo_after_url }}" data-lightbox-caption="After Repair — {{ $report->ticket_code }}">
                                    <img src="{{ $report->photo_after_url }}" alt="After repair photo">
                                </a>
                            </div>
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center p-4 text-center rounded" style="border: 2px dashed #CBD5E1; min-height: 220px; height: calc(100% - 28px); background-color: var(--cf-canvas-bg);">
                                <i class="bi bi-image text-muted fs-1 mb-2"></i>
                                <span class="fw-medium text-secondary small">No After-Repair Photo</span>
                                <span class="text-muted" style="font-size: 0.75rem; max-width: 220px;">
                                    Technician will upload verification proof when marking the ticket as Fixed.
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Admin Assignment & Audit Timeline -->
    <div class="col-12 col-lg-4">
        @if (auth()->user()->isAdmin() && !in_array($report->status, \App\Models\Report::CLOSED_STATUSES, true))
            <div class="card border-cf mb-4 no-print">
                <div class="card-header bg-white">Assign Technician</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.assign', $report) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="technician_id" class="form-label">Select Maintenance Staff</label>
                            <select id="technician_id" name="technician_id" class="form-select form-select-sm" required>
                                <option value="">Choose technician...</option>
                                @foreach ($technicians as $tech)
                                    <option value="{{ $tech->id }}" @selected((int) $report->assigned_to === (int) $tech->id)>
                                        {{ $tech->name }} ({{ $tech->department_or_id ?? 'Maintenance' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Dispatch Instructions (Optional)</label>
                            <textarea id="notes" name="notes" rows="2" class="form-control form-control-sm" placeholder="Priority, required tools, access info..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100 justify-content-center">
                            <i class="bi bi-person-check"></i> {{ $report->assigned_to ? 'Reassign Work Order' : 'Assign Work Order' }}
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <div class="card border-cf">
            <div class="card-header bg-white">Audit Timeline</div>
            <div class="card-body">
                <div class="audit-timeline">
                    @foreach ($report->updates as $update)
                        <div class="audit-step">
                            <span class="audit-step-dot"></span>
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="fw-semibold text-navy small">{{ $update->status_to }}</span>
                                <span class="font-mono text-muted" style="font-size: 0.7rem;">{{ $update->created_at?->format('M j, H:i') }}</span>
                            </div>
                            <div class="small text-muted mb-1">{{ $update->user?->name ?? 'System' }} ({{ $update->user?->role ?? 'system' }})</div>
                            @if ($update->remarks)
                                <div class="small text-secondary">{{ $update->remarks }}</div>
                            @endif
                            @if ($update->photo_url)
                                <a href="{{ $update->photo_url }}" data-lightbox-src="{{ $update->photo_url }}" data-lightbox-caption="Update Photo — {{ $report->ticket_code }}" class="d-inline-block mt-2">
                                    <img src="{{ $update->photo_url }}" alt="Attachment" class="rounded border" style="width: 64px; height: 48px; object-fit: cover;">
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

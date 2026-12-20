@extends('layouts.app')
@section('title', 'Maintenance Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Technician Workbench</h1>
        <p class="page-subtitle">Your assigned facility work orders ordered by oldest open issue first.</p>
    </div>
    <a href="{{ route('maintenance.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-wrench-adjustable"></i> All Work Orders
    </a>
</div>

<div class="card border-cf mb-4">
    <div class="card-body p-0">
        <div class="row g-0 text-center text-sm-start">
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Assigned</div>
                <div class="fs-3 fw-bold font-mono text-primary mt-1">{{ $counts['assigned'] }}</div>
                <div class="text-secondary small">Ready to start</div>
            </div>
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">In Progress</div>
                <div class="fs-3 fw-bold font-mono text-warning mt-1">{{ $counts['in_progress'] }}</div>
                <div class="text-secondary small">Currently servicing</div>
            </div>
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Fixed</div>
                <div class="fs-3 fw-bold font-mono text-success mt-1">{{ $counts['fixed'] }}</div>
                <div class="text-secondary small">Completed with photo</div>
            </div>
            <div class="col-6 col-md-3 p-3">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Total Assigned</div>
                <div class="fs-3 fw-bold font-mono text-navy mt-1">{{ $counts['total'] }}</div>
                <div class="text-secondary small">All assignments</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-cf">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-navy"><i class="bi bi-hourglass-split me-1 text-primary"></i> Priority Queue (Oldest Open Tasks First)</span>
        <span class="badge text-bg-light border font-mono small">{{ $oldestAssignedTasks->count() }} open</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="border: none;">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">Photo</th>
                        <th style="width: 110px;">Ticket ID</th>
                        <th>Location &amp; Room</th>
                        <th>Category</th>
                        <th style="width: 130px;">Status</th>
                        <th style="width: 110px;">Age</th>
                        <th class="text-end" style="width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($oldestAssignedTasks as $task)
                        <tr>
                            <td>
                                <img src="{{ $task->photo_before_url }}" alt="Issue photo" class="report-photo-thumb" data-lightbox-src="{{ $task->photo_before_url }}" data-lightbox-caption="{{ $task->ticket_code }}">
                            </td>
                            <td class="col-mono"><a href="{{ route('maintenance.work-order', $task) }}" class="ticket-id text-decoration-none">{{ $task->ticket_code }}</a></td>
                            <td>
                                <div class="fw-medium text-navy">{{ $task->building->name }}</div>
                                <div class="small text-muted">{{ $task->room }}</div>
                            </td>
                            <td class="small text-secondary">{{ $task->category->name }}</td>
                            <td>@include('partials.status-chip', ['status' => $task->status])</td>
                            <td class="small font-mono text-muted" title="{{ $task->created_at?->format('Y-m-d H:i:s') }}">{{ $task->created_at?->diffForHumans(short: true) }}</td>
                            <td class="text-end">
                                <a href="{{ route('maintenance.work-order', $task) }}" class="btn btn-primary btn-sm">Service</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                                All assigned work orders are complete!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

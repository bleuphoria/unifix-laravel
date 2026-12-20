@extends('layouts.app')
@section('title', 'Reporter Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">My Facility Reports</h1>
        <p class="page-subtitle">Track the status of your submitted campus facility issues.</p>
    </div>
    <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Submit New Issue
    </a>
</div>

<!-- Status Summary Strip -->
<div class="card border-cf mb-4">
    <div class="card-body p-0">
        <div class="row g-0 text-center text-sm-start">
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Reported</div>
                <div class="fs-3 fw-bold font-mono text-navy mt-1">{{ $counts['reported'] }}</div>
                <div class="text-secondary small">Awaiting assignment</div>
            </div>
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">In Progress</div>
                <div class="fs-3 fw-bold font-mono text-primary mt-1">{{ $counts['active'] }}</div>
                <div class="text-secondary small">Assigned or servicing</div>
            </div>
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Fixed</div>
                <div class="fs-3 fw-bold font-mono text-success mt-1">{{ $counts['fixed'] }}</div>
                <div class="text-secondary small">Resolved with proof</div>
            </div>
            <div class="col-6 col-md-3 p-3">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Rejected</div>
                <div class="fs-3 fw-bold font-mono text-danger mt-1">{{ $counts['rejected'] }}</div>
                <div class="text-secondary small">Closed with remarks</div>
            </div>
        </div>
    </div>
</div>

<!-- Latest Reports Table -->
<div class="card border-cf">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span>Latest Submitted Reports</span>
        <a href="{{ route('reports.index') }}" class="small text-decoration-none">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="border: none;">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 110px;">Ticket ID</th>
                        <th>Building &amp; Room</th>
                        <th>Category</th>
                        <th style="width: 130px;">Status</th>
                        <th style="width: 110px;">Submitted</th>
                        <th class="text-end" style="width: 90px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestReports as $report)
                        <tr>
                            <td class="col-mono"><a href="{{ route('reports.show', $report) }}" class="ticket-id text-decoration-none">{{ $report->ticket_code }}</a></td>
                            <td>
                                <div class="fw-medium text-navy">{{ $report->building->name }}</div>
                                <div class="small text-muted">{{ $report->room }}</div>
                            </td>
                            <td class="small text-secondary">{{ $report->category->name }}</td>
                            <td>@include('partials.status-chip', ['status' => $report->status])</td>
                            <td class="small text-muted font-mono" title="{{ $report->created_at?->format('Y-m-d H:i:s') }}">{{ $report->created_at?->diffForHumans(short: true) }}</td>
                            <td class="text-end"><a href="{{ route('reports.show', $report) }}" class="btn btn-outline-secondary btn-sm">View</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-clipboard-plus fs-1 text-muted d-block mb-2"></i>
                                <div class="fw-semibold text-navy mb-1">You haven't submitted any reports yet</div>
                                <div class="small text-secondary mb-3">Spot a broken light, leak, or damaged fixture? Report it with a photo.</div>
                                <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">Submit Issue</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

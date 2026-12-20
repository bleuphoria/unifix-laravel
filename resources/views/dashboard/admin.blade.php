@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Facility Operations Dashboard</h1>
        <p class="page-subtitle">Real-time overview of campus maintenance tickets, overdue items, and building workload.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-card-checklist"></i> All Issues
        </a>
        <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Submit Issue
        </a>
    </div>
</div>

<!-- Single Summary Strip with Thin Dividers -->
<div class="card border-cf mb-4">
    <div class="card-body p-0">
        <div class="row g-0 text-center text-sm-start">
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Open Issues</div>
                <div class="fs-3 fw-bold font-mono text-navy mt-1">{{ $summary['total_open'] }}</div>
                <div class="text-secondary small mt-1">Pending or in progress</div>
            </div>
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Overdue (&gt; 7 Days)</div>
                <div class="fs-3 fw-bold font-mono text-danger mt-1">{{ $summary['total_overdue'] }}</div>
                <div class="text-secondary small mt-1">Requires follow-up</div>
            </div>
            <div class="col-6 col-md-3 p-3 border-end">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Fixed This Week</div>
                <div class="fs-3 fw-bold font-mono text-success mt-1">{{ $summary['fixed_this_week'] }}</div>
                <div class="text-secondary small mt-1">Resolved in last 7 days</div>
            </div>
            <div class="col-6 col-md-3 p-3">
                <div class="small text-muted text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Avg. Resolution Time</div>
                <div class="fs-3 fw-bold font-mono text-navy mt-1">{{ $formattedAvgTime }}</div>
                <div class="text-secondary small mt-1">From reported to fixed</div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Weekly Trend Line Chart -->
<div class="card border-cf mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span>Reports Opened vs Fixed (Last 8 Weeks)</span>
        <span class="font-mono small text-muted">Weekly Activity</span>
    </div>
    <div class="card-body" style="height: 280px;">
        <canvas id="weeklyTrendsChart"></canvas>
    </div>
</div>

<div class="row g-4">
    <!-- Buildings Table with Inline Bars -->
    <div class="col-12 col-lg-7">
        <div class="card border-cf h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span>Open Issues by Building</span>
                <a href="{{ route('admin.buildings.index') }}" class="small text-decoration-none">Manage</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="border: none;">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Building</th>
                                <th style="width: 180px;">Workload</th>
                                <th class="text-end" style="width: 80px;">Open</th>
                                <th class="text-end" style="width: 80px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($buildings as $building)
                                @php($pct = $maxOpen > 0 ? round(($building->open_count / $maxOpen) * 100) : 0)
                                <tr>
                                    <td>
                                        <span class="font-mono small text-muted me-1">{{ $building->code }}</span>
                                        <span class="fw-medium text-navy">{{ $building->name }}</span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 6px; background-color: #E2E8F0;">
                                            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; background-color: #2563EB;"></div>
                                        </div>
                                    </td>
                                    <td class="text-end font-mono fw-semibold text-navy">{{ $building->open_count }}</td>
                                    <td class="text-end font-mono text-muted">{{ $building->total_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Feed -->
    <div class="col-12 col-lg-5">
        <div class="card border-cf h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span>Recent Activity</span>
                <span class="font-mono small text-muted">Audit Log</span>
            </div>
            <div class="card-body">
                @forelse ($recentActivity as $update)
                    <div class="d-flex gap-3 pb-3 mb-3 border-bottom {{ $loop->last ? 'pb-0 mb-0 border-bottom-0' : '' }}">
                        <span class="avatar-initials mt-1">{{ $update->user?->initials ?? '?' }}</span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <a href="{{ route('reports.show', $update->report_id) }}" class="ticket-id text-decoration-none small">
                                    {{ $update->report?->ticket_code ?? '#' . $update->report_id }}
                                </a>
                                <span class="font-mono text-muted" style="font-size: 0.7rem;" title="{{ $update->created_at?->format('Y-m-d H:i:s') }}">
                                    {{ $update->created_at?->diffForHumans(short: true) }}
                                </span>
                            </div>
                            <div class="small text-navy fw-medium">{{ $update->user?->name ?? 'System' }} → {{ $update->status_to }}</div>
                            @if ($update->remarks)
                                <div class="small text-secondary text-truncate">{{ $update->remarks }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0 text-center py-4">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('weeklyTrendsChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Opened Issues',
                    data: @json($openedSeries),
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.06)',
                    borderWidth: 2,
                    tension: 0.25,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#2563EB',
                },
                {
                    label: 'Fixed & Resolved',
                    data: @json($fixedSeries),
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.06)',
                    borderWidth: 2,
                    tension: 0.25,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#059669',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', align: 'end', labels: { boxWidth: 10, boxHeight: 10 } },
                tooltip: { padding: 10, backgroundColor: '#0F172A' }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748B' } },
                y: { beginAtZero: true, ticks: { stepSize: 1, color: '#64748B' }, grid: { color: '#E2E8F0' } }
            }
        }
    });
});
</script>
@endpush

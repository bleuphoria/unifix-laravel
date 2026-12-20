<!-- Shared Filter Bar -->
<form method="GET" action="{{ $actionRoute }}" class="card border-cf mb-3">
    <div class="card-body py-2 px-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label for="filterSearch" class="form-label mb-1">Search</label>
                <input type="text" id="filterSearch" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Ticket ID, room, keyword...">
            </div>

            <div class="col-6 col-md-2">
                <label for="filterStatus" class="form-label mb-1">Status</label>
                <select id="filterStatus" name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\Report::ALL_STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="filterBuilding" class="form-label mb-1">Building</label>
                <select id="filterBuilding" name="building_id" class="form-select form-select-sm">
                    <option value="">All Buildings</option>
                    @foreach ($buildings as $building)
                        <option value="{{ $building->id }}" @selected((string) request('building_id') === (string) $building->id)>
                            {{ $building->code }} — {{ $building->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label for="filterCategory" class="form-label mb-1">Category</label>
                <select id="filterCategory" name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-1">
                <label for="filterPerPage" class="form-label mb-1">Rows</label>
                <select id="filterPerPage" name="per_page" class="form-select form-select-sm">
                    @foreach ([10, 15, 25] as $size)
                        <option value="{{ $size }}" @selected((int) request('per_page', 10) === $size)>{{ $size }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1 justify-content-center">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ $actionRoute }}" class="btn btn-outline-secondary btn-sm" title="Clear filters">Reset</a>
            </div>
        </div>
    </div>
</form>

<!-- Shared Responsive Reports Table -->
<div class="table-responsive">
    <table class="table table-custom align-middle">
        <thead>
            <tr>
                <th style="width: 110px;">Ticket ID</th>
                <th>Building &amp; Room</th>
                <th>Category</th>
                <th style="width: 130px;">Status</th>
                <th style="width: 130px;">Assigned To</th>
                <th style="width: 115px;">Submitted</th>
                <th class="text-end" style="width: 110px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td class="col-mono">
                        <a href="{{ route(($viewRoute ?? 'reports.show'), $report) }}" class="ticket-id text-decoration-none">
                            {{ $report->ticket_code }}
                        </a>
                        @if ($report->is_overdue)
                            <span class="d-block text-danger" style="font-size: 0.68rem;">Overdue</span>
                        @endif
                    </td>
                    <td>
                        <div class="fw-medium text-navy">{{ $report->building->name }}</div>
                        <div class="text-muted small">{{ $report->room }}</div>
                    </td>
                    <td class="text-secondary small">{{ $report->category->name }}</td>
                    <td>@include('partials.status-chip', ['status' => $report->status])</td>
                    <td>
                        @if ($report->technician)
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-initials" title="{{ $report->technician->name }}">{{ $report->technician->initials }}</span>
                                <span class="small text-secondary">{{ \Illuminate\Support\Str::limit($report->technician->name, 14) }}</span>
                            </div>
                        @else
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-unassigned" title="Unassigned"><i class="bi bi-person"></i></span>
                                <span class="small text-muted">Unassigned</span>
                            </div>
                        @endif
                    </td>
                    <td class="small text-muted font-mono" title="{{ $report->created_at?->format('Y-m-d H:i:s') }}">
                        {{ $report->created_at?->diffForHumans(short: true) }}
                    </td>
                    <td class="text-end">
                        <a href="{{ route(($viewRoute ?? 'reports.show'), $report) }}" class="btn btn-outline-secondary btn-sm">
                            {{ $actionLabel ?? 'View' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                        <div class="fw-semibold text-navy mb-1">No matching facility reports found</div>
                        <div class="text-secondary small mb-3">
                            Try adjusting your filters, or submit a new facility issue report to get started.
                        </div>
                        @if (auth()->user()->isReporter() || auth()->user()->isAdmin())
                            <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i> Submit Issue
                            </a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($reports->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div class="small text-muted">
            Showing {{ $reports->firstItem() }}–{{ $reports->lastItem() }} of {{ $reports->total() }} reports
        </div>
        <div>
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif

@extends('layouts.app')
@section('title', 'Work Order ' . $report->ticket_code)

@section('content')
<div class="print-only-header mb-4 pb-2 border-bottom">
    <h2 class="h4 fw-bold mb-0">UniFix — Maintenance Work Order</h2>
    <div class="small text-muted">Ticket {{ $report->ticket_code }} • Printed {{ now()->format('Y-m-d H:i') }}</div>
</div>

<div class="page-header">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="page-title font-mono">Work Order {{ $report->ticket_code }}</h1>
            @include('partials.status-chip', ['status' => $report->status])
        </div>
        <p class="page-subtitle">{{ $report->building->name }} — {{ $report->room }} • {{ $report->category->name }}</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>
        <a href="{{ route('maintenance.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back to Queue
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card border-cf mb-4">
            <div class="card-header bg-white">Issue Summary</div>
            <div class="card-body">
                <p class="mb-3" style="white-space: pre-line;">{{ $report->description }}</p>
                <div class="row g-2 small border-top pt-3">
                    <div class="col-6">
                        <div class="text-muted">Reporter</div>
                        <div class="fw-semibold text-navy">{{ $report->reporter->name }}</div>
                        <div class="text-muted">{{ $report->reporter->email }} {{ $report->reporter->phone ? '• ' . $report->reporter->phone : '' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted">Assigned To</div>
                        <div class="fw-semibold text-navy">{{ $report->technician?->name ?? 'Unassigned' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-cf">
            <div class="card-header bg-white">Photos</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="small fw-semibold mb-2">Before Repair</div>
                        <div class="report-photo-card">
                            <a href="{{ $report->photo_before_url }}" data-lightbox-src="{{ $report->photo_before_url }}" data-lightbox-caption="Before Repair — {{ $report->ticket_code }}">
                                <img src="{{ $report->photo_before_url }}" alt="Before repair">
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="small fw-semibold mb-2">After Repair</div>
                        @if ($report->photo_after_url)
                            <div class="report-photo-card">
                                <a href="{{ $report->photo_after_url }}" data-lightbox-src="{{ $report->photo_after_url }}" data-lightbox-caption="After Repair — {{ $report->ticket_code }}">
                                    <img src="{{ $report->photo_after_url }}" alt="After repair">
                                </a>
                            </div>
                        @else
                            <div class="border rounded d-flex align-items-center justify-content-center text-muted small p-4" style="min-height: 180px; border-style: dashed !important; background-color: var(--cf-canvas-bg);">
                                Pending resolution photo
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        @if (!empty($allowedNextStatuses))
            <div class="card border-cf mb-4 no-print">
                <div class="card-header bg-white">Update Work Order Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('maintenance.update-status', $report) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Next Status <span class="text-danger">*</span></label>
                            <div class="d-flex flex-column gap-2">
                                @foreach ($allowedNextStatuses as $nextStatus)
                                    <label class="border rounded p-2 d-flex align-items-center gap-2" style="cursor: pointer;">
                                        <input type="radio" name="new_status" value="{{ $nextStatus }}" class="form-check-input mt-0" @checked(old('new_status', $loop->first ? $nextStatus : null) === $nextStatus) required>
                                        <span class="fw-medium small text-navy">{{ $nextStatus }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="remarks" class="form-label mb-1">Technician Remarks <span class="text-danger">*</span></label>
                                <span class="char-counter font-mono" id="remarksCharCount">0 / 2000</span>
                            </div>
                            <textarea id="remarks" name="remarks" rows="3" class="form-control form-control-sm" maxlength="2000" data-char-counter="remarksCharCount" placeholder="Document inspection findings, parts replaced, or rejection reason..." required>{{ old('remarks') }}</textarea>
                        </div>

                        <div class="mb-3 {{ in_array(\App\Models\Report::STATUS_FIXED, $allowedNextStatuses, true) ? '' : 'd-none' }}" id="afterPhotoSection">
                            <label for="photo_after" class="form-label">After-Repair Verification Photo <span class="text-danger">*</span></label>
                            <input type="file" id="photo_after" name="photo_after" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-preview-target="afterPhotoPreview">
                            <div class="form-text">Mandatory when marking a work order as Fixed (max 2MB).</div>
                            <img id="afterPhotoPreview" src="" alt="After preview" class="img-thumbnail d-none mt-2" style="max-height: 160px;">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 justify-content-center">
                            <i class="bi bi-check2-circle"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info mb-4">
                <i class="bi bi-info-circle me-1"></i> This work order is closed (<strong>{{ $report->status }}</strong>). No further status transitions are allowed.
            </div>
        @endif

        <div class="card border-cf">
            <div class="card-header bg-white">Service History</div>
            <div class="card-body">
                <div class="audit-timeline">
                    @foreach ($report->updates as $update)
                        <div class="audit-step">
                            <span class="audit-step-dot"></span>
                            <div class="d-flex justify-content-between small">
                                <span class="fw-semibold text-navy">{{ $update->status_to }}</span>
                                <span class="font-mono text-muted">{{ $update->created_at?->format('M j, H:i') }}</span>
                            </div>
                            <div class="small text-muted">{{ $update->user?->name ?? 'System' }}</div>
                            @if ($update->remarks)
                                <div class="small text-secondary mt-1">{{ $update->remarks }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const afterSection = document.getElementById('afterPhotoSection');
    const afterInput = document.getElementById('photo_after');
    if (!afterSection || !afterInput) return;

    const togglePhotoRequirement = () => {
        const selected = document.querySelector('input[name="new_status"]:checked');
        const isFixed = selected && selected.value === 'Fixed';
        afterSection.classList.toggle('d-none', !isFixed);
        afterInput.required = Boolean(isFixed);
    };

    document.querySelectorAll('input[name="new_status"]').forEach(el => {
        el.addEventListener('change', togglePhotoRequirement);
    });
    togglePhotoRequirement();
});
</script>
@endpush

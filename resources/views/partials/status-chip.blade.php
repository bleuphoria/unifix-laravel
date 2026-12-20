@php
    $chipClass = match ($status) {
        \App\Models\Report::STATUS_ASSIGNED => 'status-assigned',
        \App\Models\Report::STATUS_IN_PROGRESS => 'status-in-progress',
        \App\Models\Report::STATUS_FIXED => 'status-fixed',
        \App\Models\Report::STATUS_REJECTED => 'status-rejected',
        default => 'status-reported',
    };
@endphp
<span class="status-chip {{ $chipClass }}">
    <span class="status-dot"></span>{{ $status }}
</span>

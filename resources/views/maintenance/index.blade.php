@extends('layouts.app')
@section('title', 'Work Orders')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Assigned Work Orders</h1>
        <p class="page-subtitle">Prioritized queue of maintenance tasks requiring action.</p>
    </div>
</div>

@include('partials.reports-table', [
    'actionRoute' => route('maintenance.index'),
    'viewRoute' => 'maintenance.work-order',
    'actionLabel' => 'Service',
])
@endsection

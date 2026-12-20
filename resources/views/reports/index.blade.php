@extends('layouts.app')
@section('title', auth()->user()->isReporter() ? 'My Reports' : 'All Issues')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ auth()->user()->isReporter() ? 'My Facility Reports' : 'Facility Issue Reports' }}</h1>
        <p class="page-subtitle">Search, filter, and inspect campus maintenance tickets.</p>
    </div>
    @if (auth()->user()->isReporter() || auth()->user()->isAdmin())
        <a href="{{ route('reports.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Submit Issue
        </a>
    @endif
</div>

@include('partials.reports-table', [
    'actionRoute' => route('reports.index'),
    'viewRoute' => 'reports.show',
    'actionLabel' => 'View',
])
@endsection

@extends('layouts.app')
@section('title', 'Manage Buildings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Campus Buildings</h1>
        <p class="page-subtitle">Add, update, deactivate, or restore campus facilities.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card border-cf">
            <div class="card-header bg-white">Add Building</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.buildings.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Building Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Science Annex" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Short Code</label>
                        <input type="text" name="code" class="form-control form-control-sm font-mono text-uppercase" placeholder="e.g. SCI-A" maxlength="20" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Optional details..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 justify-content-center">
                        <i class="bi bi-plus-circle"></i> Create Building
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 90px;">Code</th>
                        <th>Building</th>
                        <th class="text-center" style="width: 90px;">Open</th>
                        <th style="width: 90px;">Status</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buildings as $building)
                        <tr class="{{ $building->trashed() ? 'table-light text-muted' : '' }}">
                            <td class="col-mono fw-semibold">{{ $building->code }}</td>
                            <td>
                                <div class="fw-medium {{ $building->trashed() ? '' : 'text-navy' }}">{{ $building->name }}</div>
                                @if ($building->description)
                                    <div class="small text-muted">{{ $building->description }}</div>
                                @endif
                            </td>
                            <td class="text-center font-mono">{{ $building->active_reports }}</td>
                            <td>
                                @if ($building->trashed())
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @else
                                    <span class="badge text-bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($building->trashed())
                                    <form method="POST" action="{{ route('admin.buildings.restore', $building->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm">Restore</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}" class="d-inline" onsubmit="return confirm('Deactivate {{ $building->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Deactivate</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

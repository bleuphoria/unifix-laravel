@extends('layouts.app')
@section('title', 'Manage Categories')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Issue Categories</h1>
        <p class="page-subtitle">Organize maintenance requests by discipline or hazard type.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card border-cf">
            <div class="card-header bg-white">Add Category</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Network & Wi-Fi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Optional details..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 justify-content-center">
                        <i class="bi bi-plus-circle"></i> Create Category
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
                        <th>Category</th>
                        <th class="text-center" style="width: 90px;">Open</th>
                        <th class="text-center" style="width: 90px;">Total</th>
                        <th style="width: 90px;">Status</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr class="{{ $category->trashed() ? 'table-light text-muted' : '' }}">
                            <td>
                                <div class="fw-medium {{ $category->trashed() ? '' : 'text-navy' }}">{{ $category->name }}</div>
                                @if ($category->description)
                                    <div class="small text-muted">{{ $category->description }}</div>
                                @endif
                            </td>
                            <td class="text-center font-mono">{{ $category->active_reports }}</td>
                            <td class="text-center font-mono text-muted">{{ $category->total_reports }}</td>
                            <td>
                                @if ($category->trashed())
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @else
                                    <span class="badge text-bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($category->trashed())
                                    <form method="POST" action="{{ route('admin.categories.restore', $category->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm">Restore</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Deactivate {{ $category->name }}?');">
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

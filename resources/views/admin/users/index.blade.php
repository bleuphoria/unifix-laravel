@extends('layouts.app')
@section('title', 'Users & Staff')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Users &amp; Staff Directory</h1>
        <p class="page-subtitle">Manage reporter accounts, maintenance technicians, and administrators.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card border-cf">
            <div class="card-header bg-white">Create User Account</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Campus Email</label>
                        <input type="email" name="email" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Temporary Password</label>
                        <input type="password" name="password" class="form-control form-control-sm" minlength="8" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="reporter">Reporter (Student / Staff)</option>
                            <option value="maintenance">Maintenance Technician</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department / ID</label>
                        <input type="text" name="department_or_id" class="form-control form-control-sm" placeholder="e.g. HVAC Team">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 justify-content-center">
                        <i class="bi bi-person-plus"></i> Create Account
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex gap-2 mb-3">
            <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Search name, email, department...">
            <select name="role" class="form-select form-select-sm" style="max-width: 170px;">
                <option value="">All Roles</option>
                @foreach (\App\Models\User::ROLES as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
        </form>

        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Department / ID</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $account)
                        <tr class="{{ $account->trashed() ? 'table-light text-muted' : '' }}">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-initials">{{ $account->initials }}</span>
                                    <div>
                                        <div class="fw-medium {{ $account->trashed() ? '' : 'text-navy' }}">{{ $account->name }}</div>
                                        <div class="small text-muted">{{ $account->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ((int) $account->id === (int) auth()->id() || $account->trashed())
                                    <span class="user-role-badge role-{{ $account->role }}">{{ $account->role }}</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role', $account) }}" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto;">
                                            @foreach (\App\Models\User::ROLES as $role)
                                                <option value="{{ $role }}" @selected($account->role === $role)>{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $account->department_or_id ?? '—' }}</td>
                            <td>
                                @if ($account->trashed())
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @else
                                    <span class="badge text-bg-success">Active</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ((int) $account->id !== (int) auth()->id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $account->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $account->trashed() ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                            {{ $account->trashed() ? 'Activate' : 'Deactivate' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="small text-muted">Current</span>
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

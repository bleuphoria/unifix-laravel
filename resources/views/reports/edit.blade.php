@extends('layouts.app')
@section('title', 'Edit ' . $report->ticket_code)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Ticket <span class="font-mono">{{ $report->ticket_code }}</span></h1>
        <p class="page-subtitle">Update report details or replace the attached photo.</p>
    </div>
    <a href="{{ route('reports.show', $report) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Ticket
    </a>
</div>

<div class="card border-cf" style="max-width: 780px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label for="building_id" class="form-label">Building <span class="text-danger">*</span></label>
                    <select id="building_id" name="building_id" class="form-select" required>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((string) old('building_id', $report->building_id) === (string) $building->id)>
                                {{ $building->code }} — {{ $building->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="room" class="form-label">Room / Specific Area <span class="text-danger">*</span></label>
                    <input type="text" id="room" name="room" class="form-control" value="{{ old('room', $report->room) }}" maxlength="60" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Issue Category <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $report->category_id) === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="description" class="form-label mb-1">Issue Description <span class="text-danger">*</span></label>
                    <span class="char-counter font-mono" id="descCharCount">0 / 3000</span>
                </div>
                <textarea id="description" name="description" rows="4" class="form-control" maxlength="3000" data-char-counter="descCharCount" required>{{ old('description', $report->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Current Photo</label>
                <div class="mb-2">
                    <img src="{{ $report->photo_before_url }}" alt="Current issue photo" class="img-thumbnail" style="max-height: 160px;">
                </div>
                <div class="upload-dropzone" onclick="document.getElementById('photo_before').click();">
                    <i class="bi bi-cloud-arrow-up fs-3 text-primary d-block mb-1"></i>
                    <div class="fw-medium text-navy small">Drop a replacement image (optional)</div>
                    <div class="text-muted" style="font-size: 0.75rem;">JPG, PNG, or WEBP • Maximum 2MB</div>
                    <input type="file" id="photo_before" name="photo_before" class="d-none" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-preview-target="photoBeforePreview">
                </div>
                <div class="mt-2">
                    <img id="photoBeforePreview" src="" alt="New preview" class="img-thumbnail d-none" style="max-height: 180px;">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>
                <a href="{{ route('reports.show', $report) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

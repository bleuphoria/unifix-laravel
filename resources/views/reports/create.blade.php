@extends('layouts.app')
@section('title', 'Submit Facility Issue')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Submit Facility Issue</h1>
        <p class="page-subtitle">Provide the location, description, and a clear photo of the issue.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="card border-cf" style="max-width: 780px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label for="building_id" class="form-label">Building <span class="text-danger">*</span></label>
                    <select id="building_id" name="building_id" class="form-select" required>
                        <option value="">Select building...</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected((string) old('building_id') === (string) $building->id)>
                                {{ $building->code }} — {{ $building->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label for="room" class="form-label">Room / Specific Area <span class="text-danger">*</span></label>
                    <input type="text" id="room" name="room" class="form-control" value="{{ old('room') }}" placeholder="e.g. Rm 304 (East Wing)" maxlength="60" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Issue Category <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">Select category...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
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
                <textarea id="description" name="description" rows="4" class="form-control" maxlength="3000" data-char-counter="descCharCount" placeholder="Describe the problem clearly (location details, severity, safety hazard)..." required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Photographic Evidence <span class="text-danger">*</span></label>
                <div class="upload-dropzone" onclick="document.getElementById('photo_before').click();">
                    <i class="bi bi-cloud-arrow-up fs-2 text-primary d-block mb-1"></i>
                    <div class="fw-medium text-navy small">Click to browse or drag &amp; drop an image here</div>
                    <div class="text-muted" style="font-size: 0.75rem;">JPG, PNG, or WEBP • Maximum 2MB</div>
                    <input type="file" id="photo_before" name="photo_before" class="d-none" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-preview-target="photoBeforePreview" required>
                </div>
                <div class="mt-2">
                    <img id="photoBeforePreview" src="" alt="Preview" class="img-thumbnail d-none" style="max-height: 220px;">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Submit Ticket
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="page-title mb-1">
        {{ $item->exists ? 'Edit Membership Level' : 'Add Membership Level' }}
    </h2>

    <p class="text-muted">
        Manage membership fees, validity periods, and benefits.
    </p>
</div>

<div class="card p-4">

    <form method="POST"
          action="{{ $item->exists
              ? route('levels.update', $item)
              : route('levels.store') }}">

        @csrf

        @if ($item->exists)
            @method('PUT')
        @endif

        <!-- Membership Level Name -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Membership Level Name
            </label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $item->name) }}"
                   placeholder="Example: Basic, Silver, Gold, Platinum"
                   maxlength="100"
                   required>

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Membership Fee -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Membership Fee (₱)
            </label>

            <input type="number"
                   name="fee"
                   class="form-control"
                   value="{{ old('fee', $item->fee) }}"
                   min="0"
                   step="0.01"
                   placeholder="Enter membership fee"
                   required>

            @error('fee')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Validity Period -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Validity Period (Months)
            </label>

            <input type="number"
                   name="validity_months"
                   class="form-control"
                   value="{{ old('validity_months', $item->validity_months ?? 12) }}"
                   min="1"
                   placeholder="Example: 12"
                   required>

            <small class="text-muted">
                Example: 12 months means the membership is valid for one year.
            </small>

            @error('validity_months')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Membership Benefits -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Membership Benefits
            </label>

            <textarea name="benefits"
                      class="form-control"
                      rows="3"
                      placeholder="Enter membership benefits">{{ old('benefits', $item->benefits) }}</textarea>

            @error('benefits')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="d-flex gap-2 mt-4">

            <button type="submit"
                    class="btn btn-primary px-4">
                {{ $item->exists ? 'Save Changes' : 'Add Membership Level' }}
            </button>

            <a href="{{ route('levels.index') }}"
               class="btn btn-outline-secondary px-4">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection

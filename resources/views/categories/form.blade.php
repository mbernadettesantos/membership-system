
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="page-title mb-1">
        {{ $item->exists ? 'Edit Category' : 'Add Category' }}
    </h2>

    <p class="text-muted">
        Manage membership categories and descriptions.
    </p>
</div>

<div class="card p-4">

    <form method="POST"
          action="{{ $item->exists
              ? route('categories.update', $item)
              : route('categories.store') }}">

        @csrf

        @if ($item->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Category Name
            </label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $item->name) }}"
                   placeholder="Enter category name"
                   maxlength="100"
                   required>

            @error('name')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Description
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="3"
                      placeholder="Enter a short description">{{ old('description', $item->description) }}</textarea>

            @error('description')
                <small class="text-danger">
                    {{ $message }}
                </small>
            @enderror
        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit"
                    class="btn btn-primary px-4">
                {{ $item->exists ? 'Save Changes' : 'Add Category' }}
            </button>

            <a href="{{ route('categories.index') }}"
               class="btn btn-outline-secondary px-4">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection

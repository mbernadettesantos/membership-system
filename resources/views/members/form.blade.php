
@extends('layouts.app')

@section('content')

<div class="mb-4">
    <h2 class="page-title">
        {{ $member->exists ? 'Edit Member' : 'Register Member' }}
    </h2>

    <p class="text-muted">
        {{ $member->exists
            ? 'Update the information of an existing member.'
            : 'Fill out the form to register a new member.' }}
    </p>
</div>

<div class="card p-4">

    <form method="POST"
          action="{{ $member->exists
              ? route('members.update', $member)
              : route('members.store') }}">

        @csrf

        @if ($member->exists)
            @method('PUT')
        @endif

        <h5 class="fw-bold mb-3">Personal Information</h5>

        <div class="row g-3">

            <!-- First Name -->
            <div class="col-md-6">
                <label class="form-label">First Name</label>

                <input type="text"
                       name="first_name"
                       class="form-control"
                       maxlength="100"
                       value="{{ old('first_name', $member->first_name) }}"
                       required>

                @error('first_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Last Name -->
            <div class="col-md-6">
                <label class="form-label">Last Name</label>

                <input type="text"
                       name="last_name"
                       class="form-control"
                       maxlength="100"
                       value="{{ old('last_name', $member->last_name) }}"
                       required>

                @error('last_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Email -->
            <div class="col-md-6">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $member->email) }}"
                       required>

                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Phone -->
            <div class="col-md-6">
                <label class="form-label">Phone Number</label>

                <input type="text"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone', $member->phone) }}"
                       placeholder="Enter phone number">

                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Address -->
            <div class="col-12">
                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control"
                          rows="3"
                          placeholder="Enter complete address">{{ old('address', $member->address) }}</textarea>

                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <hr class="my-4">

        <h5 class="fw-bold mb-3">Membership Information</h5>

        <div class="row g-3">

            <!-- Category -->
            <div class="col-md-6">
                <label class="form-label">Membership Category</label>

                <select name="membership_category_id"
                        class="form-select"
                        required>

                    <option value="">Select Category</option>

                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}"
                            @selected(old('membership_category_id', $member->membership_category_id) == $c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach

                </select>

                @error('membership_category_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Level -->
            <div class="col-md-6">
                <label class="form-label">Membership Level</label>

                <select name="membership_level_id"
                        class="form-select"
                        required>

                    <option value="">Select Membership Level</option>

                    @foreach ($levels as $l)
                        <option value="{{ $l->id }}"
                            @selected(old('membership_level_id', $member->membership_level_id) == $l->id)>

                            {{ $l->name }}
                            - ₱{{ number_format($l->fee, 2) }}

                        </option>
                    @endforeach

                </select>

                @error('membership_level_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <!-- Buttons -->
        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-primary px-4">
                {{ $member->exists ? 'Save Changes' : 'Register Member' }}
            </button>

            <a href="{{ route('members.index') }}"
               class="btn btn-outline-secondary px-4">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection

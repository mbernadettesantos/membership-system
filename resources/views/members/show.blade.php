
@extends('layouts.app')

@section('content')

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title mb-1">Member Profile</h2>
        <p class="text-muted mb-0">
            View membership details and transaction history.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('members.index') }}"
           class="btn btn-outline-secondary">
            Back
        </a>

        <a href="{{ route('members.edit', $member) }}"
           class="btn btn-outline-primary">
            Edit Member
        </a>
    </div>
</div>

<!-- Member Information -->
<div class="card p-4 mb-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1">
                {{ $member->first_name }}
                {{ $member->last_name }}
            </h3>

            <p class="text-muted mb-0">
                Membership No:
                <strong>{{ $member->membership_number }}</strong>
            </p>
        </div>

        @if ($member->status === 'Active')
            <span class="badge bg-success fs-6">Active</span>
        @else
            <span class="badge bg-secondary fs-6">
                {{ $member->status }}
            </span>
        @endif
    </div>

    <hr>

    <h5 class="fw-bold mb-3">Personal Information</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <label class="text-muted">Email Address</label>
            <p class="fw-semibold">
                {{ $member->email }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Phone Number</label>
            <p class="fw-semibold">
                {{ $member->phone ?: 'Not provided' }}
            </p>
        </div>

        <div class="col-12">
            <label class="text-muted">Address</label>
            <p class="fw-semibold">
                {{ $member->address ?: 'Not provided' }}
            </p>
        </div>

    </div>

    <h5 class="fw-bold mb-3">Membership Information</h5>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="text-muted">Category</label>
            <p class="fw-semibold">
                {{ $member->category?->name ?? 'N/A' }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Membership Level</label>
            <p class="fw-semibold">
                {{ $member->level?->name ?? 'N/A' }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Membership Status</label>
            <p class="fw-semibold">
                {{ $member->status }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Expiration Date</label>
            <p class="fw-semibold">
                {{ $member->expires_at
                    ? \Carbon\Carbon::parse($member->expires_at)->format('F d, Y')
                    : 'Not approved yet' }}
            </p>
        </div>

    </div>

    <!-- Deactivate Member -->
    @if ($member->status !== 'Inactive')
        <hr class="my-4">

        <form action="{{ route('members.destroy', $member) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to deactivate this member?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-outline-danger">
                Deactivate Member
            </button>

        </form>
    @endif

</div>

<!-- Transaction History -->
<div class="card p-4">

    <h4 class="fw-bold mb-3">Transaction History</h4>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($member->transactions as $transaction)
                    <tr>
                        <td>
                            {{ $transaction->reference_number }}
                        </td>

                        <td>
                            {{ ucfirst($transaction->type) }}
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                {{ $transaction->status }}
                            </span>
                        </td>

                        <td>
                            ₱{{ number_format($transaction->amount, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"
                            class="text-center text-muted py-4">
                            No transactions recorded.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

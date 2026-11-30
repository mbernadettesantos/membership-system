
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title mb-1">Transaction Details</h2>
        <p class="text-muted mb-0">
            View membership transaction and payment information.
        </p>
    </div>

    <a href="{{ route('transactions.index') }}"
       class="btn btn-outline-secondary">
        Back to Transactions
    </a>
</div>

<!-- Transaction Information -->
<div class="card p-4 mb-4">

    <h4 class="fw-bold mb-3">
        Transaction {{ $transaction->reference_number }}
    </h4>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="text-muted">Member</label>
            <p class="fw-semibold">
                {{ $transaction->member?->first_name }}
                {{ $transaction->member?->last_name }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Transaction Type</label>
            <p class="fw-semibold">
                {{ ucfirst($transaction->type) }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Amount</label>
            <p class="fw-semibold">
                ₱{{ number_format($transaction->amount, 2) }}
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Status</label>
            <p>
                @if ($transaction->status === 'Approved')
                    <span class="badge bg-success">Approved</span>
                @elseif ($transaction->status === 'Paid')
                    <span class="badge bg-primary">Paid</span>
                @elseif ($transaction->status === 'Cancelled')
                    <span class="badge bg-danger">Cancelled</span>
                @else
                    <span class="badge bg-warning text-dark">
                        {{ $transaction->status }}
                    </span>
                @endif
            </p>
        </div>

        <div class="col-md-6">
            <label class="text-muted">Transaction Date</label>
            <p class="fw-semibold">
                {{ $transaction->created_at->format('F d, Y') }}
            </p>
        </div>

    </div>

</div>

<!-- Payment History -->
<div class="card p-4 mb-4">

    <h4 class="fw-bold mb-3">Payment History</h4>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Payment Date</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transaction->payments as $payment)
                    <tr>
                        <td>
                            {{ $payment->created_at->format('F d, Y') }}
                        </td>

                        <td>
                            ₱{{ number_format($payment->amount, 2) }}
                        </td>

                        <td>
                            {{ $payment->payment_method }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3"
                            class="text-center text-muted py-4">
                            No payments recorded.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

<!-- Transaction Actions -->
<div class="card p-4">

    <h4 class="fw-bold mb-3">Transaction Actions</h4>

    <div class="d-flex gap-2 flex-wrap">

        @if ($transaction->status === 'Pending')

            <a href="{{ route('payments.create', ['transaction' => $transaction->id]) }}"
               class="btn btn-primary">
                Record Payment
            </a>

        @endif

        @if ($transaction->status === 'Paid')

            <form action="{{ route('transactions.approve', $transaction) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('Approve this membership transaction?')">
                    Approve Transaction
                </button>

            </form>

        @endif

    </div>

</div>

@endsection

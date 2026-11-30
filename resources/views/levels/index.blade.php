
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title mb-1">Membership Levels</h2>
        <p class="text-muted">
            Manage membership fees, validity, and benefits.
        </p>
    </div>

    <a href="{{ route('levels.create') }}"
       class="btn btn-primary">
        + Add Level
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Fee</th>
                    <th>Validity</th>
                    <th>Benefits</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($levels as $level)
                    <tr>
                        <td class="fw-semibold">
                            {{ $level->name }}
                        </td>

                        <td>
                            ₱{{ number_format($level->fee, 2) }}
                        </td>

                        <td>
                            {{ $level->validity_months }} months
                        </td>

                        <td>
                            {{ $level->benefits ?: 'No benefits listed.' }}
                        </td>

                        <td>
                            <div class="d-flex gap-2 align-items-center">

                                <a href="{{ route('levels.edit', $level) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('levels.destroy', $level) }}"
                                      onsubmit="return confirm('Delete this level?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            No membership levels available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection


@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title mb-1">Members</h2>
        <p class="text-muted mb-0">
            Manage registered members and their information.
        </p>
    </div>

    <a href="{{ route('members.create') }}"
       class="btn btn-primary">
        + Register Member
    </a>
</div>

<!-- Search -->
<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('members.index') }}">
        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label">Search Member</label>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search name or membership number"
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Membership Level</label>
                <select name="level" class="form-select">
                    <option value="">All Levels</option>

                    @foreach ($levels as $level)
                        <option value="{{ $level->id }}"
                            @selected(request('level') == $level->id)>
                            {{ $level->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Go
                </button>
            </div>

        </div>
    </form>
</div>

<!-- Members Table -->
<div class="card p-4">

    <h5 class="fw-bold mb-3">Registered Members</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Membership No.</th>
                    <th>Full Name</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>
                            {{ $member->membership_number }}
                        </td>

                        <td>
                            {{ $member->first_name }}
                            {{ $member->last_name }}
                        </td>

                        <td>
                            {{ $member->category?->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $member->level?->name ?? 'N/A' }}
                        </td>

                        <td>
                            @if ($member->status === 'Active')
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @elseif ($member->status === 'Inactive')
                                <span class="badge bg-secondary">
                                    Inactive
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ $member->status }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2 align-items-center">

                                <a href="{{ route('members.show', $member) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>

                                <a href="{{ route('members.edit', $member) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('members.destroy', $member) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this member?')">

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
                        <td colspan="6" class="text-center text-muted py-4">
                            No members found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $members->links() }}
    </div>

</div>

@endsection
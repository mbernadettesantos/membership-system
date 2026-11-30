
@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title mb-1">Categories</h2>
        <p class="text-muted">
            Manage different types of membership.
        </p>
    </div>

    <a href="{{ route('categories.create') }}"
       class="btn btn-primary">
        + Add Category
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="fw-semibold">
                            {{ $category->name }}
                        </td>

                        <td>
                            @if ($category->description)
                                {{ $category->description }}
                            @elseif ($category->name === 'Student')
                                For enrolled students.
                            @elseif ($category->name === 'Regular')
                                For standard members.
                            @elseif ($category->name === 'Senior Citizen')
                                For members aged 60 and above.
                            @elseif ($category->name === 'Corporate')
                                For companies and organizations.
                            @else
                                No description available.
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2 align-items-center">

                                <a href="{{ route('categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('categories.destroy', $category) }}"
                                      onsubmit="return confirm('Delete this category?')">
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
                        <td colspan="3" class="text-center py-4">
                            No categories available.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

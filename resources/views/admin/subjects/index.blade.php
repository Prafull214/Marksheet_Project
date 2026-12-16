@extends('layouts.admin')

@section('title', 'Manage Subjects')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold">Common Subjects (Class 10)</h3>
        <p class="text-muted mb-0">Manage the 8 common subjects and passing criteria</p>
    </div>
    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add Subject
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th class="text-center">Max Marks</th>
                    <th class="text-center">Passing Marks</th>
                    <th class="text-center">Mark Entries</th>
                    <th class="text-center">Active</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td><code>{{ $subject->code }}</code></td>
                        <td class="fw-semibold">{{ $subject->name }}</td>
                        <td class="text-center">{{ $subject->max_marks }}</td>
                        <td class="text-center">{{ $subject->passing_marks }}</td>
                        <td class="text-center"><span class="badge bg-light text-dark border">{{ $subject->marks_count }}</span></td>
                        <td class="text-center">
                            <span class="badge {{ $subject->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $subject->is_active ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete subject {{ addslashes($subject->name) }} and its marks?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No subjects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($subjects->hasPages())
        <div class="card-footer bg-white">{{ $subjects->links() }}</div>
    @endif
</div>
@endsection

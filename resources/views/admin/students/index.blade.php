@extends('layouts.admin')

@section('title', 'Manage Students')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-bold">Students (Class 10)</h3>
        <p class="text-muted mb-0">Add, edit, view, or remove student records</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Add New Student
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('admin.students.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-muted mb-1">Search Roll No / Name / Father Name</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="e.g. 1001 or Aarav">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Section</label>
                <select name="section" class="form-select">
                    <option value="">All Sections</option>
                    <option value="A" {{ $section === 'A' ? 'selected' : '' }}>Section A</option>
                    <option value="B" {{ $section === 'B' ? 'selected' : '' }}>Section B</option>
                    <option value="C" {{ $section === 'C' ? 'selected' : '' }}>Section C</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Roll No</th>
                    <th>Student Name</th>
                    <th>Father's Name</th>
                    <th>Class / Sec</th>
                    <th>DOB</th>
                    <th>Marks Entered</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td class="fw-semibold">{{ $student->roll_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->father_name }}</td>
                        <td>{{ $student->class_name }} - {{ $student->section }}</td>
                        <td>{{ $student->dob->format('d M Y') }}</td>
                        <td><span class="badge bg-info text-dark">{{ $student->marks_count }} subjects</span></td>
                        <td>
                            <span class="badge {{ $student->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-secondary" title="View Report">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.marks.edit', $student) }}" class="btn btn-sm btn-outline-success" title="Edit Marks">
                                <i class="bi bi-journal-check"></i>
                            </a>
                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-primary" title="Edit Student">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete student {{ addslashes($student->name) }} and all their marks?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
        <div class="card-footer bg-white">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection

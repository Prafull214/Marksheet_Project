@extends('layouts.admin')

@section('title', 'Edit Marks - ' . $student->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-bold">Marks Entry: {{ $student->name }}</h3>
        <p class="text-muted mb-0">Roll No: {{ $student->roll_number }} &bull; Class {{ $student->class_name }} ({{ $student->section }})</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-info btn-sm">
            <i class="bi bi-eye me-1"></i>View Report
        </a>
        <a href="{{ route('admin.marks.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Marks List
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.marks.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th class="text-center">Max Marks</th>
                            <th class="text-center">Passing Marks</th>
                            <th style="width: 200px;">Marks Obtained</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $index => $subject)
                            @php
                                $mark = $existingMarks->get($subject->id);
                                $fieldValue = old("marks.{$subject->id}", $mark?->marks_obtained);
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><code>{{ $subject->code }}</code></td>
                                <td class="fw-semibold">{{ $subject->name }}</td>
                                <td class="text-center">{{ $subject->max_marks }}</td>
                                <td class="text-center">{{ $subject->passing_marks }}</td>
                                <td>
                                    <input type="number"
                                           name="marks[{{ $subject->id }}]"
                                           value="{{ $fieldValue }}"
                                           min="0"
                                           max="{{ $subject->max_marks }}"
                                           class="form-control @error("marks.{$subject->id}") is-invalid @enderror"
                                           placeholder="0 - {{ $subject->max_marks }}">
                                    @error("marks.{$subject->id}")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No active subjects found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="text-muted small">Leave a subject blank to clear/unset its mark.</span>
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-save me-1"></i>Save All Marks
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

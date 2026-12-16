@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0 fw-bold">Class 10 Marksheet Dashboard</h3>
        <p class="text-muted mb-0">Overview of students, common subjects, and academic performance</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Add Student
        </a>
        <a href="{{ route('admin.marks.index') }}" class="btn btn-success btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Enter Marks
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Students</div>
                <div class="fs-2 fw-bold text-primary">{{ $summary['total_students'] }}</div>
                <div class="small text-muted">Class 10th enrolled</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Active Subjects</div>
                <div class="fs-2 fw-bold text-info">{{ $subjectCount }}</div>
                <div class="small text-muted">{{ $totalSubjects }} total configured</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Passed / Failed</div>
                <div class="fs-2 fw-bold">
                    <span class="text-success">{{ $summary['passed_count'] }}</span>
                    <span class="text-muted fs-5">/</span>
                    <span class="text-danger">{{ $summary['failed_count'] }}</span>
                </div>
                <div class="small text-muted">{{ $summary['pending_count'] }} pending</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Class Average</div>
                <div class="fs-2 fw-bold text-dark">{{ number_format($summary['class_average'], 2) }}%</div>
                <div class="small text-muted">Across evaluated students</div>
            </div>
        </div>
    </div>
</div>

@if($summary['topper'])
<div class="alert alert-warning border-0 shadow-sm d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <i class="bi bi-trophy-fill me-2 text-dark"></i>
        <strong>Class Topper:</strong>
        {{ $summary['topper']['student']->name }} (Roll No: {{ $summary['topper']['student']->roll_number }})
        &mdash; <strong>{{ $summary['topper']['total_obtained'] }} / {{ $summary['topper']['total_max'] }}</strong>
        ({{ number_format($summary['topper']['percentage'], 2) }}%, Grade {{ $summary['topper']['overall_grade'] }})
    </div>
    <a href="{{ route('admin.students.show', $summary['topper']['student']) }}" class="btn btn-sm btn-dark mt-2 mt-sm-0">
        View Report
    </a>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold">Top 5 Performing Students</h5>
        <a href="{{ route('admin.marks.index') }}" class="btn btn-outline-primary btn-sm">View All Marks</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Roll No</th>
                    <th>Student Name</th>
                    <th>Section</th>
                    <th>Total Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Result</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topStudents as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item['student']->roll_number }}</td>
                        <td>{{ $item['student']->name }}</td>
                        <td>{{ $item['student']->section }}</td>
                        <td>{{ $item['total_obtained'] }} / {{ $item['total_max'] }}</td>
                        <td>{{ number_format($item['percentage'], 2) }}%</td>
                        <td><span class="badge bg-secondary">{{ $item['overall_grade'] }}</span></td>
                        <td>
                            <span class="badge {{ $item['result_status'] === 'PASS' ? 'bg-success' : ($item['result_status'] === 'FAIL' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $item['result_status'] }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.marks.edit', $item['student']) }}" class="btn btn-sm btn-outline-primary">Edit Marks</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No student records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

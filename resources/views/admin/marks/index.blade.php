@extends('layouts.admin')

@section('title', 'Marks Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-bold">Student Marks Management</h3>
        <p class="text-muted mb-0">Enter or update marks for each student across {{ $subjectsCount }} active subjects</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('admin.marks.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small text-muted mb-1">Search by Roll Number or Name</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="e.g. 1005 or Aditya">
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-dark"><i class="bi bi-search me-1"></i>Search</button>
                <a href="{{ route('admin.marks.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Class / Sec</th>
                    <th>Total Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Result</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    @php $student = $report['student']; @endphp
                    <tr>
                        <td class="fw-semibold">{{ $student->roll_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->class_name }} - {{ $student->section }}</td>
                        <td>{{ $report['total_obtained'] }} / {{ $report['total_max'] }}</td>
                        <td>{{ number_format($report['percentage'], 2) }}%</td>
                        <td><span class="badge bg-secondary">{{ $report['overall_grade'] }}</span></td>
                        <td>
                            <span class="badge {{ $report['result_status'] === 'PASS' ? 'bg-success' : ($report['result_status'] === 'FAIL' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $report['result_status'] }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.marks.edit', $student) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil-square me-1"></i>Enter / Edit Marks
                            </a>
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
        <div class="card-footer bg-white">{{ $students->links() }}</div>
    @endif
</div>
@endsection

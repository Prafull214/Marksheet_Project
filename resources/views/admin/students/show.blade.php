@extends('layouts.admin')

@section('title', 'Student Details - ' . $student->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-bold">{{ $student->name }}</h3>
        <p class="text-muted mb-0">Roll Number: {{ $student->roll_number }} &bull; Class {{ $student->class_name }} ({{ $student->section }})</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.marks.edit', $student) }}" class="btn btn-success btn-sm">
            <i class="bi bi-pencil-square me-1"></i>Edit Marks
        </a>
        @if($student->status === 'active')
            <a href="{{ route('marksheet.show', $student->roll_number) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-printer me-1"></i>Public Marksheet
            </a>
        @endif
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Student Information</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Roll Number</dt>
                    <dd class="col-sm-7 fw-semibold">{{ $student->roll_number }}</dd>
                    <dt class="col-sm-5 text-muted">Father's Name</dt>
                    <dd class="col-sm-7">{{ $student->father_name }}</dd>
                    <dt class="col-sm-5 text-muted">Mother's Name</dt>
                    <dd class="col-sm-7">{{ $student->mother_name }}</dd>
                    <dt class="col-sm-5 text-muted">Date of Birth</dt>
                    <dd class="col-sm-7">{{ $student->dob->format('d M Y') }}</dd>
                    <dt class="col-sm-5 text-muted">Gender</dt>
                    <dd class="col-sm-7">{{ $student->gender }}</dd>
                    <dt class="col-sm-5 text-muted">Status</dt>
                    <dd class="col-sm-7">
                        <span class="badge {{ $student->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Result Summary</span>
                <span class="badge {{ $report['result_status'] === 'PASS' ? 'bg-success' : ($report['result_status'] === 'FAIL' ? 'bg-danger' : 'bg-warning text-dark') }}">
                    {{ $report['result_status'] }}
                </span>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="small text-muted">Total Marks</div>
                            <div class="fs-4 fw-bold">{{ $report['total_obtained'] }} / {{ $report['total_max'] }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="small text-muted">Percentage</div>
                            <div class="fs-4 fw-bold text-primary">{{ number_format($report['percentage'], 2) }}%</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="small text-muted">Overall Grade</div>
                            <div class="fs-4 fw-bold">{{ $report['overall_grade'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <strong>Division:</strong> {{ $report['division'] }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Subject-wise Marks</div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Subject</th>
                    <th class="text-center">Max Marks</th>
                    <th class="text-center">Passing Marks</th>
                    <th class="text-center">Obtained</th>
                    <th class="text-center">Grade</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['rows'] as $row)
                    <tr>
                        <td><code>{{ $row['subject']->code }}</code></td>
                        <td>{{ $row['subject']->name }}</td>
                        <td class="text-center">{{ $row['max_marks'] }}</td>
                        <td class="text-center">{{ $row['passing_marks'] }}</td>
                        <td class="text-center fw-bold">{{ $row['marks_obtained'] ?? '-' }}</td>
                        <td class="text-center">{{ $row['grade'] }}</td>
                        <td class="text-center">
                            <span class="badge {{ $row['status'] === 'PASS' ? 'bg-success' : ($row['status'] === 'FAIL' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ $row['status'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">No active subjects configured.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

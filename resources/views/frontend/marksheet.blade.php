@extends('layouts.app')

@section('title', 'Marksheet - ' . $student->name . ' (' . $student->roll_number . ')')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Search Another Roll No
        </a>
        <a href="{{ route('results.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-list-ol me-1"></i>All Results
        </a>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-dark btn-sm">
        <i class="bi bi-printer me-1"></i>Print Marksheet
    </button>
</div>

<div class="card marksheet-card shadow-sm">
    <div class="marksheet-header p-4 text-center">
        <div class="mb-2">
            <span class="d-inline-flex align-items-center bg-white rounded-3 px-3 py-1 shadow-sm">
                <img src="{{ asset('images/class10-logo.png') }}" alt="Class 10 Result Portal" height="38" class="d-block">
            </span>
        </div>
        <div class="text-uppercase small fw-semibold opacity-75">Secondary School Examination (Class 10th)</div>
        <h3 class="fw-bold mb-1">STATEMENT OF MARKS</h3>
        <div class="small opacity-75">Academic Session 2026 &bull; All India Common Curriculum</div>
    </div>

    <div class="card-body p-4">
        <div class="row g-3 mb-4 border rounded p-3 bg-light">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 40%;">Roll Number</th>
                        <td class="fw-bold">{{ $student->roll_number }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Student Name</th>
                        <td class="fw-bold">{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Father's Name</th>
                        <td>{{ $student->father_name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Mother's Name</th>
                        <td>{{ $student->mother_name }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 40%;">Class / Section</th>
                        <td>{{ $student->class_name }} - Section {{ $student->section }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Date of Birth</th>
                        <td>{{ $student->dob->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Gender</th>
                        <td>{{ $student->gender }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Final Result</th>
                        <td>
                            <span class="badge fs-6 {{ $report['result_status'] === 'PASS' ? 'bg-success' : ($report['result_status'] === 'FAIL' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $report['result_status'] }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Code</th>
                        <th>Subject Name</th>
                        <th class="text-center">Max Marks</th>
                        <th class="text-center">Min Passing</th>
                        <th class="text-center">Marks Obtained</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['rows'] as $row)
                        <tr class="{{ $row['status'] === 'FAIL' ? 'table-danger' : '' }}">
                            <td><code>{{ $row['subject']->code }}</code></td>
                            <td class="fw-semibold">{{ $row['subject']->name }}</td>
                            <td class="text-center">{{ $row['max_marks'] }}</td>
                            <td class="text-center">{{ $row['passing_marks'] }}</td>
                            <td class="text-center fw-bold fs-6">{{ $row['marks_obtained'] ?? 'N/A' }}</td>
                            <td class="text-center">{{ $row['grade'] }}</td>
                            <td class="text-center">
                                <span class="badge {{ $row['status'] === 'PASS' ? 'bg-success' : ($row['status'] === 'FAIL' ? 'bg-danger' : 'bg-secondary') }}">
                                    {{ $row['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2" class="text-end">Grand Total</td>
                        <td class="text-center">{{ $report['total_max'] }}</td>
                        <td class="text-center">-</td>
                        <td class="text-center fs-5 text-primary">{{ $report['total_obtained'] }}</td>
                        <td class="text-center">{{ $report['overall_grade'] }}</td>
                        <td class="text-center">{{ $report['result_status'] }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div class="border rounded p-3 text-center">
                    <div class="small text-muted">Percentage</div>
                    <div class="fs-4 fw-bold text-primary">{{ number_format($report['percentage'], 2) }}%</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 text-center">
                    <div class="small text-muted">Overall Grade</div>
                    <div class="fs-4 fw-bold">{{ $report['overall_grade'] }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 text-center">
                    <div class="small text-muted">Division / Remarks</div>
                    <div class="fs-6 fw-bold mt-1">{{ $report['division'] }}</div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-end mt-5 pt-3 border-top small text-muted">
            <div>Generated on {{ now()->format('d M Y') }}</div>
            <div class="text-end">
                <div class="fw-semibold text-dark">Controller of Examinations</div>
                <div>Class 10 Examination Board</div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'All Class 10 Results')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-0 fw-bold">Class 10 Examination Results</h3>
        <p class="text-muted mb-0">Merit list and marksheet directory for all active students</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-search me-1"></i>Search by Roll Number
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('results.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small text-muted mb-1">Search Roll No or Student Name</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="e.g. 1002 or Ananya">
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
                <button type="submit" class="btn btn-dark"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('results.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Rank</th>
                    <th>Roll No</th>
                    <th>Student Name</th>
                    <th>Section</th>
                    <th>Total Marks</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Result</th>
                    <th class="text-end">Marksheet</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $index => $report)
                    @php $student = $report['student']; @endphp
                    <tr>
                        <td class="fw-semibold">#{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $student->roll_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->section }}</td>
                        <td>{{ $report['total_obtained'] }} / {{ $report['total_max'] }}</td>
                        <td>{{ number_format($report['percentage'], 2) }}%</td>
                        <td><span class="badge bg-secondary">{{ $report['overall_grade'] }}</span></td>
                        <td>
                            <span class="badge {{ $report['result_status'] === 'PASS' ? 'bg-success' : ($report['result_status'] === 'FAIL' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $report['result_status'] }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('marksheet.show', $student->roll_number) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-text me-1"></i>View Marksheet
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No matching student results found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Class 10 Marksheet Lookup')

@push('styles')
<style>
    .hero-chart-wrap {
        position: relative;
        min-height: 460px;
        height: 100%;
    }
    .pie-chart-wrap {
        position: relative;
        height: 190px;
    }
    .v-progress-grid {
        display: grid;
        grid-template-columns: repeat(8, minmax(0, 1fr));
        gap: 0.5rem;
        align-items: end;
    }
    .v-progress-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .v-progress-track {
        width: 26px;
        height: 145px;
        background-color: #e2e8f0;
        border-radius: 999px;
        display: flex;
        align-items: flex-end;
        overflow: hidden;
        box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.12);
    }
    .v-progress-fill {
        width: 100%;
        border-radius: 999px;
        transition: height 0.7s ease;
    }
    @media (max-width: 575.98px) {
        .v-progress-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            row-gap: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center mb-4">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="marksheet-header p-4 text-center">
                <h2 class="fw-bold mb-1">Class 10th Examination Result Portal</h2>
                <p class="mb-0 opacity-75">Enter your Roll Number to view and print your official marksheet</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('marksheet.search') }}" method="POST" class="row g-3 justify-content-center">
                    @csrf
                    <div class="col-md-7">
                        <label for="roll_number" class="form-label fw-semibold">Student Roll Number</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <input type="text"
                                   name="roll_number"
                                   id="roll_number"
                                   value="{{ old('roll_number') }}"
                                   class="form-control @error('roll_number') is-invalid @enderror"
                                   placeholder="Enter Roll No (e.g. 1001)"
                                   required
                                   autofocus>
                        </div>
                        @error('roll_number')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                            <i class="bi bi-search me-1"></i>Get Marksheet
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="small text-muted">Total Students</div>
                            <div class="fs-4 fw-bold text-primary">{{ $summary['total_students'] }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="small text-muted">Common Subjects</div>
                            <div class="fs-4 fw-bold text-dark">{{ $subjectsCount }}</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded">
                            <div class="small text-muted">Pass Percentage</div>
                            <div class="fs-4 fw-bold text-success">
                                {{ $summary['total_students'] > 0 ? number_format(($summary['passed_count'] / $summary['total_students']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($students->isNotEmpty())
<div class="row justify-content-center mb-4">
    <div class="col-lg-10">
        <div class="row g-3 align-items-stretch">
            {{-- Left Hero: Overall Students Percentage Graph --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold">
                            <i class="bi bi-bar-chart-steps text-primary me-1"></i>Overall Students Percentage (%)
                        </span>
                        <span class="badge bg-light text-dark border">Class Avg: {{ number_format($summary['class_average'], 1) }}%</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="hero-chart-wrap flex-grow-1">
                            <canvas id="studentsPercentageChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Stack: Pass/Fail Pie Graph + 8-Subject Vertical Progress Bars --}}
            <div class="col-lg-6 d-flex flex-column gap-3">
                <div class="card border-0 shadow-sm flex-fill">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold">
                            <i class="bi bi-pie-chart-fill text-success me-1"></i>Pass / Fail Distribution
                        </span>
                        <div class="d-flex gap-2 small">
                            <span class="badge bg-success">Pass: {{ $analytics['pass_fail']['passed'] }}</span>
                            <span class="badge bg-danger">Fail: {{ $analytics['pass_fail']['failed'] }}</span>
                        </div>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div class="pie-chart-wrap w-100">
                            <canvas id="passFailPieChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm flex-fill">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-semibold">
                            <i class="bi bi-bar-chart-fill text-info me-1"></i>8 Subjects Average (%)
                        </span>
                        <span class="small text-muted">Vertical Progress Graph</span>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        @php
                            $barColors = [
                                'linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%)',
                                'linear-gradient(180deg, #14b8a6 0%, #0f766e 100%)',
                                'linear-gradient(180deg, #6366f1 0%, #4338ca 100%)',
                                'linear-gradient(180deg, #10b981 0%, #047857 100%)',
                                'linear-gradient(180deg, #f59e0b 0%, #b45309 100%)',
                                'linear-gradient(180deg, #0ea5e9 0%, #0369a1 100%)',
                                'linear-gradient(180deg, #8b5cf6 0%, #6d28d9 100%)',
                                'linear-gradient(180deg, #ec4899 0%, #be185d 100%)',
                            ];
                        @endphp
                        <div class="v-progress-grid">
                            @foreach($analytics['subject_averages'] as $idx => $subj)
                                <div class="v-progress-item"
                                     title="{{ $subj['name'] }}: {{ $subj['avg_marks'] }} / {{ $subj['max_marks'] }} ({{ $subj['avg_percentage'] }}%)">
                                    <span class="small fw-bold text-dark mb-1">{{ number_format($subj['avg_percentage'], 0) }}%</span>
                                    <div class="v-progress-track"
                                         role="progressbar"
                                         aria-valuenow="{{ $subj['avg_percentage'] }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         aria-label="{{ $subj['name'] }}">
                                        <div class="v-progress-fill"
                                             style="height: {{ min(100, max(0, $subj['avg_percentage'])) }}%; background: {{ $barColors[$idx % count($barColors)] }};">
                                        </div>
                                    </div>
                                    <span class="small fw-semibold text-muted mt-2">{{ $subj['short_name'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <span class="fw-semibold">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Quick Access: Class 10 Students ({{ $students->count() }})
                </span>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm"
                            type="button"
                            id="toggleQuickAccessBtn"
                            data-bs-toggle="collapse"
                            data-bs-target="#quickAccessBody"
                            aria-expanded="false"
                            aria-controls="quickAccessBody">
                        <i class="bi bi-eye me-1"></i><span>Show</span>
                    </button>
                    <a href="{{ route('results.index') }}" class="btn btn-outline-primary btn-sm">View Full Merit List</a>
                </div>
            </div>
            <div id="quickAccessBody" class="collapse">
                <div class="card-body border-top">
                    <div class="row g-2">
                        @foreach($students as $student)
                            <div class="col-6 col-md-4 col-lg-3">
                                <a href="{{ route('marksheet.show', $student->roll_number) }}"
                                   class="btn btn-outline-dark btn-sm w-100 text-start text-truncate">
                                    <span class="badge bg-primary me-1">{{ $student->roll_number }}</span>
                                    {{ $student->name }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Quick Access Show/Hide button
        const collapseEl = document.getElementById('quickAccessBody');
        const toggleBtn = document.getElementById('toggleQuickAccessBtn');
        if (collapseEl && toggleBtn) {
            const icon = toggleBtn.querySelector('i');
            const label = toggleBtn.querySelector('span');

            collapseEl.addEventListener('shown.bs.collapse', function () {
                icon.className = 'bi bi-eye-slash me-1';
                label.textContent = 'Hide';
            });

            collapseEl.addEventListener('hidden.bs.collapse', function () {
                icon.className = 'bi bi-eye me-1';
                label.textContent = 'Show';
            });
        }

        // Graph 1: Overall Students Percentage Horizontal Bar Chart
        const studentData = @json($analytics['student_percentages']);
        const studentsCtx = document.getElementById('studentsPercentageChart');
        if (studentsCtx && typeof Chart !== 'undefined') {
            new Chart(studentsCtx, {
                type: 'bar',
                data: {
                    labels: studentData.map(s => `${s.roll_number} - ${s.name.split(' ')[0]}`),
                    datasets: [{
                        label: 'Percentage (%)',
                        data: studentData.map(s => s.percentage),
                        backgroundColor: studentData.map(s =>
                            s.result_status === 'PASS'
                                ? 'rgba(30, 58, 138, 0.85)'
                                : (s.result_status === 'FAIL' ? 'rgba(220, 38, 38, 0.85)' : 'rgba(217, 119, 6, 0.85)')
                        ),
                        borderRadius: 6,
                        barThickness: 14,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: (items) => {
                                    const s = studentData[items[0].dataIndex];
                                    return `${s.name} (Roll ${s.roll_number})`;
                                },
                                label: (ctx) => ` ${ctx.parsed.x}% (${studentData[ctx.dataIndex].result_status})`
                            }
                        }
                    },
                    scales: {
                        x: {
                            min: 0,
                            max: 100,
                            ticks: { callback: (val) => val + '%' },
                            grid: { color: 'rgba(15, 23, 42, 0.06)' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        }
                    }
                }
            });
        }

        // Graph 2: Pass / Fail Pie Chart
        const passFailData = @json($analytics['pass_fail']);
        const pieCtx = document.getElementById('passFailPieChart');
        if (pieCtx && typeof Chart !== 'undefined') {
            const labels = ['Pass', 'Fail'];
            const values = [passFailData.passed, passFailData.failed];
            const colors = ['#10b981', '#ef4444'];
            if (passFailData.pending > 0) {
                labels.push('Pending');
                values.push(passFailData.pending);
                colors.push('#f59e0b');
            }

            new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors,
                        borderColor: '#ffffff',
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                usePointStyle: true,
                                padding: 16,
                                font: { size: 12, weight: '600' }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const total = values.reduce((a, b) => a + b, 0);
                                    const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                    return ` ${ctx.label}: ${ctx.parsed} students (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endif
@endsection

<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Subject;
use Illuminate\Support\Collection;

/**
 * Computes subject-wise grades, totals, percentages, and overall pass/fail results.
 */
class MarksheetService
{
    /**
     * Map a percentage (0-100) to an Indian 10th-board style letter grade.
     */
    public function calculateGrade(float $percentage): string
    {
        if ($percentage >= 91) {
            return 'A1';
        }
        if ($percentage >= 81) {
            return 'A2';
        }
        if ($percentage >= 71) {
            return 'B1';
        }
        if ($percentage >= 61) {
            return 'B2';
        }
        if ($percentage >= 51) {
            return 'C1';
        }
        if ($percentage >= 41) {
            return 'C2';
        }
        if ($percentage >= 33) {
            return 'D';
        }

        return 'E';
    }

    /**
     * Determine division label based on percentage and overall pass status.
     */
    public function calculateDivision(float $percentage, string $resultStatus): string
    {
        if ($resultStatus !== 'PASS') {
            return $resultStatus === 'FAIL' ? 'Needs Improvement' : 'Pending';
        }
        if ($percentage >= 75) {
            return 'First Division (Distinction)';
        }
        if ($percentage >= 60) {
            return 'First Division';
        }
        if ($percentage >= 45) {
            return 'Second Division';
        }

        return 'Third Division';
    }

    /**
     * Build a complete marksheet summary for a single student.
     *
     * @return array<string, mixed>
     */
    public function buildStudentReport(Student $student, ?Collection $activeSubjects = null): array
    {
        $subjects = $activeSubjects ?? Subject::where('is_active', true)->orderBy('id')->get();
        $marksBySubject = $student->marks->keyBy('subject_id');

        $rows = [];
        $totalObtained = 0;
        $totalMax = 0;
        $failedCount = 0;
        $pendingCount = 0;

        foreach ($subjects as $subject) {
            $mark = $marksBySubject->get($subject->id);
            $maxMarks = max(1, (int) $subject->max_marks);
            $totalMax += $maxMarks;

            if ($mark === null) {
                $pendingCount++;
                $rows[] = [
                    'subject' => $subject,
                    'mark_id' => null,
                    'marks_obtained' => null,
                    'max_marks' => $maxMarks,
                    'passing_marks' => (int) $subject->passing_marks,
                    'percentage' => 0.0,
                    'grade' => '-',
                    'passed' => false,
                    'status' => 'PENDING',
                ];
                continue;
            }

            $obtained = (int) $mark->marks_obtained;
            $totalObtained += $obtained;
            $subjectPct = round(($obtained / $maxMarks) * 100, 2);
            $passed = $obtained >= (int) $subject->passing_marks;

            if (! $passed) {
                $failedCount++;
            }

            $rows[] = [
                'subject' => $subject,
                'mark_id' => $mark->id,
                'marks_obtained' => $obtained,
                'max_marks' => $maxMarks,
                'passing_marks' => (int) $subject->passing_marks,
                'percentage' => $subjectPct,
                'grade' => $this->calculateGrade($subjectPct),
                'passed' => $passed,
                'status' => $passed ? 'PASS' : 'FAIL',
            ];
        }

        $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0.0;

        if ($subjects->isEmpty() || $pendingCount === $subjects->count()) {
            $resultStatus = 'PENDING';
        } elseif ($failedCount > 0) {
            $resultStatus = 'FAIL';
        } elseif ($pendingCount > 0) {
            $resultStatus = 'INCOMPLETE';
        } else {
            $resultStatus = 'PASS';
        }

        return [
            'student' => $student,
            'rows' => $rows,
            'total_obtained' => $totalObtained,
            'total_max' => $totalMax,
            'percentage' => $percentage,
            'overall_grade' => $resultStatus === 'PENDING' ? '-' : $this->calculateGrade($percentage),
            'division' => $this->calculateDivision($percentage, $resultStatus),
            'failed_count' => $failedCount,
            'pending_count' => $pendingCount,
            'result_status' => $resultStatus,
        ];
    }

    /**
     * Build reports and aggregate metrics for a collection of students.
     *
     * @return array<string, mixed>
     */
    public function buildClassSummary(Collection $students, ?Collection $activeSubjects = null): array
    {
        $subjects = $activeSubjects ?? Subject::where('is_active', true)->orderBy('id')->get();
        $reports = $students->map(fn (Student $student) => $this->buildStudentReport($student, $subjects));

        $passedCount = $reports->where('result_status', 'PASS')->count();
        $failedCount = $reports->where('result_status', 'FAIL')->count();
        $pendingCount = $reports->whereIn('result_status', ['PENDING', 'INCOMPLETE'])->count();

        $evaluated = $reports->whereIn('result_status', ['PASS', 'FAIL']);
        $classAverage = $evaluated->isNotEmpty()
            ? round((float) $evaluated->avg('percentage'), 2)
            : 0.0;

        $topper = $reports
            ->where('result_status', 'PASS')
            ->sortByDesc('percentage')
            ->first();

        return [
            'reports' => $reports,
            'total_students' => $reports->count(),
            'passed_count' => $passedCount,
            'failed_count' => $failedCount,
            'pending_count' => $pendingCount,
            'class_average' => $classAverage,
            'topper' => $topper,
        ];
    }

    /**
     * Build chart-ready analytics datasets for students, pass/fail breakdown, and subject averages.
     *
     * @return array<string, mixed>
     */
    public function buildAnalytics(Collection $students, Collection $subjects, ?array $summary = null): array
    {
        $summary ??= $this->buildClassSummary($students, $subjects);

        $studentPercentages = $summary['reports']
            ->sortByDesc('percentage')
            ->values()
            ->map(fn (array $report) => [
                'roll_number' => $report['student']->roll_number,
                'name' => $report['student']->name,
                'percentage' => $report['percentage'],
                'result_status' => $report['result_status'],
            ])
            ->all();

        $subjectAverages = $subjects->map(function (Subject $subject) use ($students) {
            $marks = $students
                ->flatMap(fn (Student $student) => $student->marks)
                ->where('subject_id', $subject->id);

            $maxMarks = max(1, (int) $subject->max_marks);
            $avgMarks = $marks->isNotEmpty() ? round((float) $marks->avg('marks_obtained'), 1) : 0.0;
            $avgPercentage = round(($avgMarks / $maxMarks) * 100, 1);

            return [
                'code' => $subject->code,
                'name' => $subject->name,
                'short_name' => strlen($subject->name) > 10 ? substr($subject->code, 0, 3) : $subject->name,
                'avg_marks' => $avgMarks,
                'max_marks' => $maxMarks,
                'avg_percentage' => $avgPercentage,
            ];
        })->values()->all();

        return [
            'student_percentages' => $studentPercentages,
            'pass_fail' => [
                'passed' => $summary['passed_count'],
                'failed' => $summary['failed_count'],
                'pending' => $summary['pending_count'],
            ],
            'subject_averages' => $subjectAverages,
        ];
    }
}

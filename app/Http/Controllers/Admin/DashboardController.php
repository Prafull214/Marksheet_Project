<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Subject;
use App\Services\MarksheetService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly MarksheetService $marksheetService)
    {
    }

    /**
     * Display the admin dashboard with Class 10 performance metrics.
     */
    public function index(): View
    {
        $subjects = Subject::where('is_active', true)->orderBy('id')->get();
        $students = Student::with('marks.subject')->orderBy('roll_number')->get();
        $summary = $this->marksheetService->buildClassSummary($students, $subjects);

        $topStudents = $summary['reports']
            ->sortByDesc('percentage')
            ->take(5)
            ->values();

        return view('admin.dashboard', [
            'summary' => $summary,
            'subjectCount' => $subjects->count(),
            'totalSubjects' => Subject::count(),
            'topStudents' => $topStudents,
        ]);
    }
}

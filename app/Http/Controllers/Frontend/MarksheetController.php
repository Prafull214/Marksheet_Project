<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Subject;
use App\Services\MarksheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarksheetController extends Controller
{
    public function __construct(private readonly MarksheetService $marksheetService)
    {
    }

    /**
     * Show the public Roll Number search page with quick-test student chips and summary.
     */
    public function index(): View
    {
        $subjects = Subject::where('is_active', true)->orderBy('id')->get();
        $students = Student::where('status', 'active')
            ->with('marks.subject')
            ->orderBy('roll_number')
            ->get();

        $summary = $this->marksheetService->buildClassSummary($students, $subjects);
        $analytics = $this->marksheetService->buildAnalytics($students, $subjects, $summary);

        return view('frontend.home', [
            'students' => $students,
            'subjectsCount' => $subjects->count(),
            'summary' => $summary,
            'analytics' => $analytics,
        ]);
    }

    /**
     * Process the Roll Number lookup form and redirect to the marksheet page.
     */
    public function search(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'roll_number' => ['required', 'string', 'max:30'],
        ]);

        $rollNumber = trim($validated['roll_number']);
        $student = Student::where('roll_number', $rollNumber)
            ->where('status', 'active')
            ->first();

        if (! $student) {
            return back()
                ->withInput()
                ->withErrors(['roll_number' => "No active Class 10 student found with Roll Number \"{$rollNumber}\"."]);
        }

        return redirect()->route('marksheet.show', $student->roll_number);
    }

    /**
     * Display the formatted printable Class 10 marksheet for a roll number.
     */
    public function show(string $rollNumber): View
    {
        $student = Student::where('roll_number', $rollNumber)
            ->where('status', 'active')
            ->with('marks.subject')
            ->firstOrFail();

        $report = $this->marksheetService->buildStudentReport($student);

        return view('frontend.marksheet', compact('student', 'report'));
    }

    /**
     * Display the public Class 10 results directory / merit list.
     */
    public function results(Request $request): View
    {
        $subjects = Subject::where('is_active', true)->orderBy('id')->get();
        $query = Student::where('status', 'active')
            ->with('marks.subject')
            ->orderBy('roll_number');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('roll_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($section = trim((string) $request->input('section'))) {
            $query->where('section', $section);
        }

        $students = $query->get();
        $summary = $this->marksheetService->buildClassSummary($students, $subjects);

        $reports = $summary['reports']->sortByDesc('percentage')->values();

        return view('frontend.results', [
            'reports' => $reports,
            'summary' => $summary,
            'search' => $search,
            'section' => $section,
        ]);
    }
}

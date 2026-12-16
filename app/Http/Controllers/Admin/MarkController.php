<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Subject;
use App\Services\MarksheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarkController extends Controller
{
    public function __construct(private readonly MarksheetService $marksheetService)
    {
    }

    /**
     * List all students alongside their current total marks and result status.
     */
    public function index(Request $request): View
    {
        $subjects = Subject::where('is_active', true)->orderBy('id')->get();
        $query = Student::with('marks.subject')->orderBy('roll_number');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('roll_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(20)->withQueryString();
        $reports = $students->getCollection()->map(
            fn (Student $student) => $this->marksheetService->buildStudentReport($student, $subjects)
        );

        return view('admin.marks.index', [
            'students' => $students,
            'reports' => $reports,
            'subjectsCount' => $subjects->count(),
            'search' => $search,
        ]);
    }

    /**
     * Show the marks entry/update sheet for a specific student across all active subjects.
     */
    public function edit(Student $student): View
    {
        $subjects = Subject::where('is_active', true)->orderBy('id')->get();
        $existingMarks = $student->marks()->get()->keyBy('subject_id');

        return view('admin.marks.edit', compact('student', 'subjects', 'existingMarks'));
    }

    /**
     * Store or update marks for all submitted subjects for a student.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $subjects = Subject::where('is_active', true)->orderBy('id')->get();

        $rules = [];
        $attributes = [];
        foreach ($subjects as $subject) {
            $rules["marks.{$subject->id}"] = ['nullable', 'integer', 'min:0', "max:{$subject->max_marks}"];
            $attributes["marks.{$subject->id}"] = $subject->name;
        }

        $validated = $request->validate($rules, [], $attributes);
        $submittedMarks = $validated['marks'] ?? [];

        foreach ($subjects as $subject) {
            $value = $submittedMarks[$subject->id] ?? null;

            if ($value === null || $value === '') {
                Mark::where('student_id', $student->id)
                    ->where('subject_id', $subject->id)
                    ->delete();
                continue;
            }

            Mark::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                ],
                ['marks_obtained' => (int) $value]
            );
        }

        return redirect()
            ->route('admin.marks.edit', $student)
            ->with('success', "Marks updated for {$student->name} (Roll No: {$student->roll_number}).");
    }

    /**
     * Delete a single mark record.
     */
    public function destroy(Mark $mark): RedirectResponse
    {
        $studentId = $mark->student_id;
        $mark->delete();

        return redirect()
            ->route('admin.marks.edit', $studentId)
            ->with('success', 'Mark entry removed.');
    }
}

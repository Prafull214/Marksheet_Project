<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\MarksheetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly MarksheetService $marksheetService)
    {
    }

    /**
     * Display a paginated list of Class 10 students.
     */
    public function index(Request $request): View
    {
        $query = Student::query()->withCount('marks')->orderBy('roll_number');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('roll_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('father_name', 'like', "%{$search}%");
            });
        }

        if ($section = trim((string) $request->input('section'))) {
            $query->where('section', $section);
        }

        $students = $query->paginate(15)->withQueryString();

        return view('admin.students.index', compact('students', 'search', 'section'));
    }

    /**
     * Show the form to add a new student.
     */
    public function create(): View
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStudent($request);
        $student = Student::create($validated);

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', "Student {$student->name} (Roll No: {$student->roll_number}) created successfully.");
    }

    /**
     * Display a student's profile and marksheet summary.
     */
    public function show(Student $student): View
    {
        $student->load('marks.subject');
        $report = $this->marksheetService->buildStudentReport($student);

        return view('admin.students.show', compact('student', 'report'));
    }

    /**
     * Show the form for editing an existing student.
     */
    public function edit(Student $student): View
    {
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update an existing student record.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $this->validateStudent($request, $student);
        $student->update($validated);

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Student {$student->name} updated successfully.");
    }

    /**
     * Remove a student and their associated marks.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $name = $student->name;
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', "Student {$name} deleted successfully.");
    }

    /**
     * Shared validation rules for creating and updating students.
     *
     * @return array<string, mixed>
     */
    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'roll_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'roll_number')->ignore($student?->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'father_name' => ['required', 'string', 'max:120'],
            'mother_name' => ['required', 'string', 'max:120'],
            'dob' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'class_name' => ['required', 'string', 'max:20'],
            'section' => ['required', 'string', 'max:10'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}

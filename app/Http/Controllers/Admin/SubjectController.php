<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /**
     * Display all configured subjects.
     */
    public function index(): View
    {
        $subjects = Subject::withCount('marks')->orderBy('id')->paginate(15);

        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Show the form to create a new subject.
     */
    public function create(): View
    {
        return view('admin.subjects.create');
    }

    /**
     * Store a newly created subject.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSubject($request);
        $subject = Subject::create($validated);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', "Subject {$subject->name} ({$subject->code}) added successfully.");
    }

    /**
     * Show the form to edit a subject.
     */
    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * Update an existing subject.
     */
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $this->validateSubject($request, $subject);
        $subject->update($validated);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', "Subject {$subject->name} updated successfully.");
    }

    /**
     * Remove a subject and its marks.
     */
    public function destroy(Subject $subject): RedirectResponse
    {
        $name = $subject->name;
        $subject->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', "Subject {$name} deleted successfully.");
    }

    /**
     * Shared validation rules for creating and updating subjects.
     *
     * @return array<string, mixed>
     */
    private function validateSubject(Request $request, ?Subject $subject = null): array
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'code')->ignore($subject?->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'max_marks' => ['required', 'integer', 'min:10', 'max:500'],
            'passing_marks' => ['required', 'integer', 'min:1', 'lte:max_marks'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}

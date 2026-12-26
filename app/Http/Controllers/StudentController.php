<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
        ]);

        $search = trim($validated['search'] ?? '');
        $courseId = $validated['course_id'] ?? null;

        $students = Student::query()
            ->with('course')
            ->when($search !== '', function ($query) use ($search) {
                $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
                $query->whereRaw("name LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            })
            ->when($courseId, fn ($query) => $query->where('course_id', $courseId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $courses = Course::orderBy('title')->get();

        return view('students.index', compact('students', 'courses', 'search', 'courseId'));
    }

    public function create(): View
    {
        return view('students.create', ['courses' => Course::orderBy('title')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            Student::create($this->validated($request));
        } catch (QueryException $exception) {
            $this->throwValidationExceptionForDatabaseConflict($exception);
        }

        return redirect()->route('students.index')->with('success', 'Student registered successfully.');
    }

    public function show(Student $student): View
    {
        return view('students.show', ['student' => $student->load('course')]);
    }

    public function edit(Student $student): View
    {
        return view('students.edit', [
            'student' => $student,
            'courses' => Course::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        try {
            $student->update($this->validated($request, $student));
        } catch (QueryException $exception) {
            $this->throwValidationExceptionForDatabaseConflict($exception);
        }

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        if ($request->has('email') && is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['phone'] = filled($validated['phone'] ?? null)
            ? trim($validated['phone'])
            : null;

        return $validated;
    }

    private function throwValidationExceptionForDatabaseConflict(QueryException $exception): never
    {
        if ((string) $exception->getCode() !== '23000') {
            throw $exception;
        }

        $message = str_contains(strtolower($exception->getMessage()), 'email')
            ? 'This email address is already registered.'
            : 'The selected course is no longer available.';

        $field = str_contains(strtolower($exception->getMessage()), 'email') ? 'email' : 'course_id';

        throw ValidationException::withMessages([$field => $message]);
    }
}

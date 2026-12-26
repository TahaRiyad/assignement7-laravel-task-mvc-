<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['search'] ?? '');

        $courses = Course::query()
            ->withCount('students')
            ->when($search !== '', function ($query) use ($search) {
                $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
                $query->whereRaw("title LIKE ? ESCAPE '!'", ["%{$escaped}%"]);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Course::create($this->validated($request));

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        $course->loadCount('students');
        $students = $course->students()->latest()->paginate(10)->withQueryString();

        return view('courses.show', compact('course', 'students'));
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request));

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->students()->exists()) {
            return back()->with('error', 'This course cannot be deleted because students are registered in it.');
        }

        try {
            $course->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() === '23000') {
                return back()->with('error', 'This course cannot be deleted because students are registered in it.');
            }

            throw $exception;
        }

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'duration' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $validated['title'] = trim($validated['title']);
        $validated['description'] = filled($validated['description'] ?? null)
            ? trim($validated['description'])
            : null;

        return $validated;
    }
}

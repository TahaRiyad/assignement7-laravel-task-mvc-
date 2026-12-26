<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
class CourseController extends Controller {
    public function index(): View {
        $courses = Course::withCount('students')->latest()->paginate(10)->withQueryString();
        return view('courses.index', compact('courses'));
    }
    public function create(): View { return view('courses.create'); }
    public function store(Request $request): RedirectResponse {
        Course::create($this->validated($request));
        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }
    public function show(Course $course): View {
        $course->load(['students' => fn ($q) => $q->latest()]);
        $course->loadCount('students');
        return view('courses.show', compact('course'));
    }
    public function edit(Course $course): View { return view('courses.edit', compact('course')); }
    public function update(Request $request, Course $course): RedirectResponse {
        $course->update($this->validated($request));
        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }
    public function destroy(Course $course): RedirectResponse {
        if ($course->students()->exists()) {
            return back()->with('error', 'This course cannot be deleted because students are registered in it.');
        }
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
    private function validated(Request $request): array {
        return $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'duration' => ['required','integer','min:1'],
        ]);
    }
}

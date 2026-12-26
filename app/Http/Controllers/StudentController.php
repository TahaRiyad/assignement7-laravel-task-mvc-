<?php
namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class StudentController extends Controller {
    public function index(Request $request): View {
        $students = Student::with('course')
            ->when($request->filled('search'), fn ($q) => $q->where('name','like','%'.$request->string('search').'%'))
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->integer('course_id')))
            ->latest()->paginate(10)->withQueryString();
        $courses = Course::orderBy('title')->get();
        return view('students.index', compact('students','courses'));
    }
    public function create(): View { return view('students.create', ['courses'=>Course::orderBy('title')->get()]); }
    public function store(Request $request): RedirectResponse {
        Student::create($this->validated($request));
        return redirect()->route('students.index')->with('success', 'Student registered successfully.');
    }
    public function show(Student $student): View { return view('students.show', ['student'=>$student->load('course')]); }
    public function edit(Student $student): View { return view('students.edit', ['student'=>$student,'courses'=>Course::orderBy('title')->get()]); }
    public function update(Request $request, Student $student): RedirectResponse {
        $student->update($this->validated($request, $student));
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }
    public function destroy(Student $student): RedirectResponse {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
    private function validated(Request $request, ?Student $student = null): array {
        return $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255', Rule::unique('students','email')->ignore($student?->id)],
            'phone' => ['nullable','string','max:50'],
            'course_id' => ['required','integer','exists:courses,id'],
        ]);
    }
}

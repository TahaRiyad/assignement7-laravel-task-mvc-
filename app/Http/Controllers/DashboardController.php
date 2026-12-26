<?php
namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Student;
use Illuminate\View\View;
class DashboardController extends Controller {
    public function __invoke(): View {
        return view('dashboard', [
            'coursesCount' => Course::count(),
            'studentsCount' => Student::count(),
            'latestCourses' => Course::withCount('students')->latest()->take(5)->get(),
            'latestStudents' => Student::with('course')->latest()->take(5)->get(),
        ]);
    }
}

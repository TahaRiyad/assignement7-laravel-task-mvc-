@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1 class="mb-4">Training Center Dashboard</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-muted">Total Courses</h2>
                    <div class="display-5">{{ number_format($coursesCount) }}</div>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary mt-2">Manage Courses</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h6 text-muted">Total Students</h2>
                    <div class="display-5">{{ number_format($studentsCount) }}</div>
                    <a href="{{ route('students.index') }}" class="btn btn-success mt-2">Manage Students</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Latest Courses</div>
                <ul class="list-group list-group-flush">
                    @forelse($latestCourses as $course)
                        <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a>
                            <span class="badge bg-primary">{{ $course->students_count }} {{ Str::plural('student', $course->students_count) }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">
                            No courses yet. <a href="{{ route('courses.create') }}">Add the first course</a>.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">Latest Students</div>
                <ul class="list-group list-group-flush">
                    @forelse($latestStudents as $student)
                        <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <a href="{{ route('students.show', $student) }}">{{ $student->name }}</a>
                            <span class="text-muted">{{ $student->course->title }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">
                            No students yet.
                            @if($coursesCount > 0)
                                <a href="{{ route('students.create') }}">Register the first student</a>.
                            @else
                                Add a course before registering students.
                            @endif
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

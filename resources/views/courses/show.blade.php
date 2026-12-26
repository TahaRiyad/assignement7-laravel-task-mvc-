@extends('layouts.app')
@section('title', $course->title)
@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
        <h1>{{ $course->title }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('courses.index') }}">Back to Courses</a>
            <a class="btn btn-outline-primary" href="{{ route('courses.edit', $course) }}">Edit</a>
            <a class="btn btn-primary" href="{{ route('students.create', ['course_id' => $course->id]) }}">Add Student</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p>{{ $course->description ?: 'No description.' }}</p>
            <div class="row g-2">
                <div class="col-md-4"><strong>Price:</strong> {{ number_format($course->price, 2) }}</div>
                <div class="col-md-4"><strong>Duration:</strong> {{ $course->duration }} {{ Str::plural('hour', $course->duration) }}</div>
                <div class="col-md-4"><strong>Students:</strong> {{ $course->students_count }}</div>
            </div>
        </div>
    </div>

    <h2>Registered Students</h2>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <caption class="visually-hidden">Students registered in {{ $course->title }}</caption>
                <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($students as $student)
                    <tr>
                        <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone ?: '-' }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('students.edit', $student) }}"
                               aria-label="Edit {{ $student->name }}">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No students registered in this course.
                            <a href="{{ route('students.create', ['course_id' => $course->id]) }}">Add a student</a>.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $students->links() }}</div>
@endsection

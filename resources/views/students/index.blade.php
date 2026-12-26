@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h1>Students</h1>
        <a class="btn btn-primary" href="{{ route('students.create') }}">Add Student</a>
    </div>

    <form method="GET" class="card card-body mb-3" role="search">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="student-search" class="form-label">Search students</label>
                <input id="student-search" type="search" name="search" value="{{ $search }}"
                       class="form-control @error('search') is-invalid @enderror"
                       placeholder="Search by student name" maxlength="100">
                @error('search')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="course-filter" class="form-label">Course</label>
                <select id="course-filter" name="course_id"
                        class="form-select @error('course_id') is-invalid @enderror">
                    <option value="">All courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $courseId === (string) $course->id)>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a class="btn btn-outline-secondary" href="{{ route('students.index') }}">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <caption class="visually-hidden">Registered students and their courses</caption>
                <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Course</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($students as $student)
                    <tr>
                        <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone ?: '-' }}</td>
                        <td><a href="{{ route('courses.show', $student->course) }}">{{ $student->course->title }}</a></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('students.show', $student) }}"
                               aria-label="View {{ $student->name }}">View</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('students.edit', $student) }}"
                               aria-label="Edit {{ $student->name }}">Edit</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this student?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Delete {{ $student->name }}">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            @if($search !== '' || $courseId)
                                No students match the current filters.
                                <a href="{{ route('students.index') }}">Clear the filters</a>.
                            @elseif($courses->isEmpty())
                                No students yet. <a href="{{ route('courses.create') }}">Add a course first</a>.
                            @else
                                No students yet. <a href="{{ route('students.create') }}">Register the first student</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $students->links() }}</div>
@endsection

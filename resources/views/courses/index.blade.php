@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h1>Courses</h1>
        <a class="btn btn-primary" href="{{ route('courses.create') }}">Add Course</a>
    </div>

    <form method="GET" class="card card-body mb-3" role="search">
        <div class="row g-2 align-items-end">
            <div class="col-md-8">
                <label for="course-search" class="form-label">Search courses</label>
                <input id="course-search" type="search" name="search" value="{{ $search }}"
                       class="form-control @error('search') is-invalid @enderror"
                       placeholder="Search by course title" maxlength="100">
                @error('search')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Search</button>
                <a class="btn btn-outline-secondary" href="{{ route('courses.index') }}">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <caption class="visually-hidden">Courses with price, duration and registered students</caption>
                <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Price</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Students</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></td>
                        <td>{{ number_format($course->price, 2) }}</td>
                        <td>{{ $course->duration }} {{ Str::plural('hour', $course->duration) }}</td>
                        <td>{{ $course->students_count }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('courses.show', $course) }}"
                               aria-label="View {{ $course->title }}">View</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('courses.edit', $course) }}"
                               aria-label="Edit {{ $course->title }}">Edit</a>
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this course?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Delete {{ $course->title }}">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            @if($search !== '')
                                No courses match “{{ $search }}”.
                                <a href="{{ route('courses.index') }}">Clear the search</a>.
                            @else
                                No courses yet. <a href="{{ route('courses.create') }}">Add the first course</a>.
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $courses->links() }}</div>
@endsection

@extends('layouts.app')
@section('title', $student->name)
@section('content')
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
        <h1>{{ $student->name }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('students.index') }}">Back to Students</a>
            <a class="btn btn-outline-primary" href="{{ route('students.edit', $student) }}">Edit</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $student->email }}</dd>
                <dt class="col-sm-3">Phone</dt>
                <dd class="col-sm-9">{{ $student->phone ?: '-' }}</dd>
                <dt class="col-sm-3">Course</dt>
                <dd class="col-sm-9">
                    <a href="{{ route('courses.show', $student->course) }}">{{ $student->course->title }}</a>
                </dd>
            </dl>
        </div>
    </div>
@endsection

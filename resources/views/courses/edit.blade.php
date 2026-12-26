@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
    <h1>Edit Course</h1>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('courses.update', $course) }}">
                @method('PUT')
                @include('courses._form', ['button' => 'Update Course'])
            </form>
        </div>
    </div>
@endsection

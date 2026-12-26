@extends('layouts.app')
@section('title', 'Add Course')
@section('content')
    <h1>Add Course</h1>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('courses.store') }}">
                @include('courses._form', ['button' => 'Create Course'])
            </form>
        </div>
    </div>
@endsection

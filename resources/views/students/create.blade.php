@extends('layouts.app')
@section('title', 'Add Student')
@section('content')
    <h1>Add Student</h1>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('students.store') }}">
                @include('students._form', ['button' => 'Register Student'])
            </form>
        </div>
    </div>
@endsection

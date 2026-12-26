@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <h1>Edit Student</h1>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('students.update', $student) }}">
                @method('PUT')
                @include('students._form', ['button' => 'Update Student'])
            </form>
        </div>
    </div>
@endsection

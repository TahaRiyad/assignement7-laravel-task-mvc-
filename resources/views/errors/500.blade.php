@extends('layouts.app')
@section('title', 'Server Error')
@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5 text-center">
            <h1>Something went wrong</h1>
            <p class="text-muted">Please try again. If the problem continues, check the application log.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Return to Dashboard</a>
        </div>
    </div>
@endsection

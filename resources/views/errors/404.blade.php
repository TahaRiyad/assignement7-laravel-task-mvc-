@extends('layouts.app')
@section('title', 'Page Not Found')
@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5 text-center">
            <p class="display-5 fw-bold text-primary">404</p>
            <h1>Page not found</h1>
            <p class="text-muted">The page you requested does not exist or may have been moved.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Return to Dashboard</a>
        </div>
    </div>
@endsection

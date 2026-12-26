@extends('layouts.app')
@section('title', 'Session Expired')
@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5 text-center">
            <h1>Your session expired</h1>
            <p class="text-muted">Please return to the previous page and submit the form again.</p>
            <a href="{{ url()->previous(route('dashboard')) }}" class="btn btn-primary">Go Back</a>
        </div>
    </div>
@endsection

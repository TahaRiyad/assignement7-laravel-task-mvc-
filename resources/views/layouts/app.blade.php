<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Training Center') - Training Center Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>html,body{overflow-x:hidden}.table-responsive{overflow-x:auto}h1{font-size:clamp(1.8rem,6vw,2.5rem)}</style></head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary"><div class="container">
<a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Training Center</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('courses.*')?'active':'' }}" href="{{ route('courses.index') }}">Courses</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('students.*')?'active':'' }}" href="{{ route('students.index') }}">Students</a></li>
</ul></div></div></nav>
<main class="container py-4">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@yield('content')</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>

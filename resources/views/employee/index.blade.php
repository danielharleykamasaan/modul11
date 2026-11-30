<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>{{ $pageTitle }}</title>@vite('resources/sass/app.scss')</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark bg-primary"><div class="container">
<a href="{{ route('home') }}" class="navbar-brand mb-0 h1"><i class="bi bi-hexagon-fill me-2"></i>Data Master</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="navbarSupportedContent"><ul class="navbar-nav flex-row flex-wrap">
<li class="nav-item col-2 col-md-auto"><a href="{{ route('home') }}" class="nav-link">Home</a></li>
<li class="nav-item col-2 col-md-auto"><a href="{{ route('employees.index') }}" class="nav-link active">Employee List</a></li></ul>
<a href="{{ route('profile') }}" class="btn btn-outline-light my-2 ms-md-auto"><i class="bi bi-person-circle me-1"></i>My Profile</a></div>
</div></nav>
<div class="container mt-5"><div class="d-flex justify-content-between align-items-center mb-3"><h3>{{ $pageTitle }}</h3>
<a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Create Employee</a></div>
<div class="table-responsive border rounded"><table class="table table-bordered table-hover table-striped mb-0 bg-white">
<thead><tr><th>First Name</th><th>Last Name</th><th>Email</th><th>Age</th><th>Position</th><th></th></tr></thead><tbody>
@forelse ($employees as $employee)<tr><td>{{ $employee->firstname }}</td><td>{{ $employee->lastname }}</td><td>{{ $employee->email }}</td><td>{{ $employee->age }}</td><td>{{ $employee->position_name }}</td><td><div class="d-flex">
<a href="{{ route('employees.show', ['employee' => $employee->employee_id]) }}" class="btn btn-outline-dark btn-sm me-2"><i class="bi bi-person-lines-fill"></i></a>
<a href="{{ route('employees.edit', ['employee' => $employee->employee_id]) }}" class="btn btn-outline-dark btn-sm me-2"><i class="bi bi-pencil-square"></i></a>
<form action="{{ route('employees.destroy', ['employee' => $employee->employee_id]) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')
<button type="submit" class="btn btn-outline-dark btn-sm"><i class="bi bi-trash"></i></button></form></div></td></tr>
@empty<tr><td colspan="6" class="text-center">Belum ada data karyawan.</td></tr>@endforelse
</tbody></table></div></div>
@vite('resources/js/app.js')</body></html>

<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>{{ $pageTitle }}</title>@vite('resources/sass/app.scss')</head><body>
<nav class="navbar navbar-dark bg-primary"><div class="container"><a href="{{ route('home') }}" class="navbar-brand"><i class="bi bi-hexagon-fill me-2"></i>Data Master</a><a href="{{ route('employees.index') }}" class="nav-link text-white">Employee List</a><a href="{{ route('profile') }}" class="btn btn-outline-light">My Profile</a></div></nav>
<div class="container-sm mt-5"><form action="{{ route('employees.update', ['employee' => $employee->id]) }}" method="POST">@csrf @method('PUT')
<div class="row justify-content-center"><div class="col-lg-6 col-xl-6">
@if ($errors->any()) @foreach ($errors->all() as $error)<div class="alert alert-danger alert-dismissible fade show">{{ $error }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endforeach @endif
<div class="p-4 bg-light rounded-3 border"><div class="mb-3 text-center"><i class="bi bi-pencil-square fs-1"></i><h4>Edit Employee</h4></div><hr><div class="row">
<div class="col-md-6 mb-3"><label for="firstName" class="form-label">First Name</label><input class="form-control" name="firstName" id="firstName" value="{{ old('firstName', $employee->firstname) }}"></div>
<div class="col-md-6 mb-3"><label for="lastName" class="form-label">Last Name</label><input class="form-control" name="lastName" id="lastName" value="{{ old('lastName', $employee->lastname) }}"></div>
<div class="col-md-6 mb-3"><label for="email" class="form-label">Email</label><input class="form-control" name="email" id="email" value="{{ old('email', $employee->email) }}"></div>
<div class="col-md-6 mb-3"><label for="age" class="form-label">Age</label><input class="form-control" name="age" id="age" value="{{ old('age', $employee->age) }}"></div>
<div class="col-md-12 mb-3"><label for="position" class="form-label">Position</label><select name="position" id="position" class="form-select">
@foreach ($positions as $position)<option value="{{ $position->id }}" {{ old('position', $employee->position_id) == $position->id ? 'selected' : '' }}>{{ $position->code.' - '.$position->name }}</option>@endforeach
</select>@error('position')<div class="text-danger"><small>{{ $message }}</small></div>@enderror</div></div><hr>
<div class="row"><div class="col-md-6 d-grid"><a href="{{ route('employees.index') }}" class="btn btn-outline-dark btn-lg mt-3">Cancel</a></div>
<div class="col-md-6 d-grid"><button type="submit" class="btn btn-dark btn-lg mt-3">Update</button></div></div></div>
</div></div></form></div>@vite('resources/js/app.js')</body></html>

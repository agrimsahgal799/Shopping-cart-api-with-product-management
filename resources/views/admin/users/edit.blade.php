@extends('admin.layouts.app')
@section('title', 'Edit admin user')
@section('content')
    <div class="wrapper">
        <h3>Edit User</h3>
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @if(session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control sku-input" id="email" name="email" value="{{ old('email', $user->email) }}">
            </div>
            <div class="mb-3">
                <label for="old_passwprd" class="form-label">Old Password</label>
                <input type="password" class="form-control" id="old_passwprd" name="old_passwprd" value="">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" value="">
            </div>
            <div class="d-flex align-items-center">
                <button type="submit" class="btn btn-primary me-2">Update</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
@endsection
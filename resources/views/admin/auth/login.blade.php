@extends('admin.layouts.app')
@section('title', 'Home')
@section('content')
    <div class="row">
        @include('admin.layouts.welcome')
        <div class="col-md-6 offset-md-3">
            <div class="border shadow-lg p-3 mt-4">
                <form method="POST" action="{{ route('admin.validate') }}">
                    @csrf
                    @error('error')
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @enderror                               
                    <h3 class="pb-2 text-center">Login</h3>
                    <div class="mb-3 form-group">
                        <label class="form-label" for="formBasicidentifier">Email address</label>
                        <input name="email" placeholder="Enter email" type="text" id="formBasicidentifier" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="formBasicPassword">Password</label>
                        <input name="password" placeholder="Password" type="password" id="formBasicPassword" class="form-control" value="">
                    </div>
                    <button type="submit" class="btn btn-primary btn-click">Login</button>
                </form>
            </div>
        </div>
    </div>
@endsection
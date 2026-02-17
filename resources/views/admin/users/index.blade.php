@extends('admin.layouts.app')

@section('title', 'Admin Users')

@section('content')
    <h3>Users</h3>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Created At</th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            @if($users)
                @foreach($users as $user)
                    <tr>
                        <th scope="row">{{ $user->id }}</th>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at }}</td>
                        <td>
                            <span class="viewUser" id="viewUser_{{$user->id}}" data-user="{{$user->id}}"><i class="fa-solid fa-eye"></i></span>
                            <!-- <a href="{{ route('admin.users.edit', $user->id) }}"> <span class="icon-edit"><i class="fa-solid fa-pen-to-square"></i></span></a> -->
                            <!-- <span class="icon-delete"><i class="fa-solid fa-trash"></i></span> -->
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" class="text-center">No users found.</td>
                </tr>
            @endif
        </tbody>
    </table>
    <!-- Pagination links -->
    @if($users)
    <div class="d-flex justify-content-end">
        {{ $users->links() }}
    </div>
    @endif

    <!-- Modal -->
    <div class="modal fade" id="viewUserBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">User Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="userName"></div>
                    <div id="userEmail"></div>
                </div>
            </div>
        </div>
    </div>

@endsection
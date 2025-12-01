@extends('admin.layouts.main')
@section('title', 'User Management')

@section('content')
    <div class="container-fluid vh-100">
        <h3 class="fw-bold text-primary mb-4">User Management</h3>

        @if(session('success'))
            <div class="alert alert-success mb-3" role="alert">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mb-3" role="alert">{{ session('error') }}</div>
        @endif

        <div class="mb-4">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Create New User</a>
        </div>

        <table class="table table-hover align-middle shadow-sm text-center">
            <thead class="table-primary text-center">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender == 'M' ? 'Male' : 'Female' }}</td>
                        <td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                            </form>
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('admin.users.profile', $user->id) }}" class="btn btn-sm btn-secondary">Profile</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection

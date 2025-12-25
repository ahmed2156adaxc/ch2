@extends('layout')

@section('content')
    <h1>User Profile (Admin View)</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.users.index') }}">&larr; Back to Users List</a>
    </div>

    <div>
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $user->role ? $user->role->name : 'No role assigned' }}</p>
        <p><strong>Admin:</strong> {{ $user->is_admin ? 'Yes' : 'No' }}</p>
        @if($user->security_question)
            <p><strong>Security Question:</strong> {{ $user->security_question }}</p>
        @endif
        <p><strong>Created:</strong> {{$user->created_at->format('Y-m-d H:i:s') }}</p>
    </div>

    <hr>

    <div style="margin-top: 20px;">
        <a href="{{ route('admin.users.edit', $user) }}">Edit User</a> |
        <a href="{{ route('admin.users.password.edit', $user) }}">Change Password</a>
    </div>
@endsection
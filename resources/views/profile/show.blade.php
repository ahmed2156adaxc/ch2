@extends('layout')

@section('content')
    <h1>User Profile</h1>

    <div>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $user->role ? $user->role->name : 'No role assigned' }}</p>
        @if($user->is_admin)
            <p><strong>Admin:</strong> Yes</p>
        @endif
        @if($user->security_question)
            <p><strong>Security Question:</strong> {{ $user->security_question }}</p>
        @endif
    </div>

    <hr>

    <h2>Change Password</h2>
    <form method="POST" action="{{ route('profile.change_password') }}">
        @csrf
        @method('PUT')
        <div>
            <label>Current Password</label>
            <input type="password" name="current_password" required>
        </div>
        <div>
            <label>New Password</label>
            <input type="password" name="new_password" required>
        </div>
        <div>
            <label>Confirm New Password</label>
            <input type="password" name="new_password_confirmation" required>
        </div>
        <button type="submit">Change Password</button>
    </form>
@endsection
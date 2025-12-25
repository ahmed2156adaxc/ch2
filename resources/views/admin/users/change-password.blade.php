@extends('layout')

@section('content')
    <h1>Change User Password (Admin)</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.users.index') }}">&larr; Back to Users List</a>
    </div>

    <p>Changing password for: <strong>{{ $user->name }}</strong> ({{ $user->email }})</p>

    <form method="POST" action="{{ route('admin.users.password.update', $user) }}">
        @csrf
        @method('PUT')

        <div>
            <label>New Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit">Change Password</button>
    </form>
@endsection
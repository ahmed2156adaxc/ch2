@extends('layout')

@section('content')
    <h1>Edit User (Admin)</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.users.index') }}">&larr; Back to List</a>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div>
            <label>Role</label>
            <select name="role_id">
                <option value="">No Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>
                <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
                Is Admin
            </label>
        </div>

        <button type="submit">Update User</button>
    </form>

    <hr style="margin: 20px 0;">
    <p><em>To change password, use the <a href="{{ route('admin.users.password.edit', $user) }}">Change Password</a>
            page.</em></p>
@endsection
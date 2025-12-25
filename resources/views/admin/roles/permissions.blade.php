@extends('layout')

@section('content')
    <h1>Manage Permissions for Role: {{ $role->name }}</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.roles.index') }}">&larr; Back to Roles List</a>
    </div>

    <form method="POST" action="{{ route('admin.roles.permissions.update', $role) }}">
        @csrf
        @method('PUT')

        <p>Select the permissions this role should have:</p>

        <div style="margin: 20px 0;">
            @foreach($permissions as $permission)
                <div style="margin: 10px 0;">
                    <label>
                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                        <strong>{{ $permission->name }}</strong> ({{ $permission->slug }})
                    </label>
                </div>
            @endforeach
        </div>

        <button type="submit">Update Permissions</button>
    </form>
@endsection
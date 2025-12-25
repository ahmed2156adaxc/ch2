@extends('layout')

@section('content')
    <h1>All Roles</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.roles.create') }}">+ Create New Role</a>
    </div>

    <table border="1" cellspacing="0" cellpadding="10" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Users Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
                <tr>
                    <td>{{ $role->id }}</td>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->slug }}</td>
                    <td>{{ $role->users_count }}</td>
                    <td>
                        <a href="{{ route('admin.roles.edit', $role) }}">Edit</a> |
                        <a href="{{ route('admin.roles.permissions.edit', $role) }}">Permissions</a> |
                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this role?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="background:none;border:none;color:red;cursor:pointer;padding:0;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
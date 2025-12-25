@extends('layout')

@section('content')
    <h1>All Permissions</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.permissions.create') }}">+ Create New Permission</a>
    </div>

    <table border="1" cellspacing="0" cellpadding="10" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Roles Using</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($permissions as $permission)
                <tr>
                    <td>{{ $permission->id }}</td>
                    <td>{{ $permission->name }}</td>
                    <td>{{ $permission->slug }}</td>
                    <td>{{ $permission->roles_count }}</td>
                    <td>
                        <a href="{{ route('admin.permissions.edit', $permission) }}">Edit</a> |
                        <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this permission?');">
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
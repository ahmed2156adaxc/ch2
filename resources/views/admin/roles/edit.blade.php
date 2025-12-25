@extends('layout')

@section('content')
    <h1>Edit Role</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.roles.index') }}">&larr; Back to Roles List</a>
    </div>

    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Role Name</label>
            <input type="text" name="name" value="{{ old('name', $role->name) }}" required>
        </div>

        <div>
            <label>Slug (lowercase, no spaces)</label>
            <input type="text" name="slug" value="{{ old('slug', $role->slug) }}" required>
            <small>This is a unique identifier used in code</small>
        </div>

        <button type="submit">Update Role</button>
    </form>
@endsection
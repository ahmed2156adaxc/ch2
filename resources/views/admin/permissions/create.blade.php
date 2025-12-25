@extends('layout')

@section('content')
    <h1>Create New Permission</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.permissions.index') }}">&larr; Back to Permissions List</a>
    </div>

    <form method="POST" action="{{ route('admin.permissions.store') }}">
        @csrf

        <div>
            <label>Permission Name</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Edit Users" required>
        </div>

        <div>
            <label>Slug (lowercase, underscores)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="e.g., edit_users" required>
            <small>This is a unique identifier used in code (e.g., 'edit_users', 'manage_roles')</small>
        </div>

        <button type="submit">Create Permission</button>
    </form>
@endsection
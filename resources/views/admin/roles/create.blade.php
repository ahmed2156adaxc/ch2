@extends('layout')

@section('content')
    <h1>Create New Role</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.roles.index') }}">&larr; Back to Roles List</a>
    </div>

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf

        <div>
            <label>Role Name</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Manager" required>
        </div>

        <div>
            <label>Slug (lowercase, no spaces)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="e.g., manager" required>
            <small>This is a unique identifier used in code (e.g., 'admin', 'employee')</small>
        </div>

        <button type="submit">Create Role</button>
    </form>
@endsection
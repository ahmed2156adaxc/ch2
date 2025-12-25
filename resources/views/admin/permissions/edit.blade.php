@extends('layout')

@section('content')
    <h1>Edit Permission</h1>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.permissions.index') }}">&larr; Back to Permissions List</a>
    </div>

    <form method="POST" action="{{ route('admin.permissions.update', $permission) }}">
        @csrf
        @method('PUT')

        <div>
            <label>Permission Name</label>
            <input type="text" name="name" value="{{ old('name', $permission->name) }}" required>
        </div>

        <div>
            <label>Slug (lowercase, underscores)</label>
            <input type="text" name="slug" value="{{ old('slug', $permission->slug) }}" required>
            <small>This is a unique identifier used in code</small>
        </div>

        <button type="submit">Update Permission</button>
    </form>
@endsection
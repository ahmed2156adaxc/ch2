@extends('layout')

@section('content')
    <h1>Forgot Password</h1>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <button type="submit">Submit</button>
    </form>
@endsection
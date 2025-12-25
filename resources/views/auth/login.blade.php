@extends('layout')

@section('content')

<div style="max-width:400px; margin:40px auto; padding:20px; border:1px solid #ddd; border-radius:6px;">

    <h1 style="text-align:center; margin-bottom:20px;">Login</h1>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div style="margin-bottom:15px;">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div style="margin-bottom:20px;">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" style="width:100%;">Login</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        <a href="{{ route('password.request') }}">Forgot Password?</a>
    </p>

</div>

@endsection
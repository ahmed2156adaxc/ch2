@extends('layout')

@section('content')

<div style="max-width:500px; margin:40px auto; padding:25px; border:1px solid #ddd; border-radius:8px; font-family:Arial, sans-serif;">

    <h1 style="text-align:center; margin-bottom:25px; font-weight:600;">Create Account</h1>

    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div style="margin-bottom:15px;">
            <label style="font-weight:600;">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:600;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:600;">Password</label>
            <input type="password" name="password" required>
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:600;">Confirm Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div style="margin-bottom:15px;">
            <label style="font-weight:600;">Security Question</label>
            <input type="text" name="security_question"
                placeholder="e.g., What is your pet's name?"
                value="{{ old('security_question') }}" required>
        </div>

        <div style="margin-bottom:20px;">
            <label style="font-weight:600;">Security Answer</label>
            <input type="text" name="security_answer" required>
        </div>

        <button type="submit" style="width:100%; font-weight:600;">Register</button>
    </form>

</div>

@endsection
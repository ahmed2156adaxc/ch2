@extends('layout')

@section('content')
    <h1>Security Check</h1>
    <p>Please answer your security question to reset your password.</p>
    <div>
        <strong>Question:</strong> {{ $question }}
    </div>
    <form method="POST" action="{{ route('auth.verify_security') }}">
        @csrf
        <div>
            <label>Answer</label>
            <input type="text" name="security_answer" required>
        </div>
        <button type="submit">Verify</button>
    </form>
@endsection
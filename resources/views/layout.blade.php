<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <style>
        body {
            font-family: sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        nav {
            margin-bottom: 20px;
            padding: 10px;
            background: #f0f0f0;
        }

        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #333;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav>
        <a href="{{ url('/') }}">Home</a>

        @auth
            <a href="{{ route('profile.show') }}">{{ Auth::user()->name }}</a>

            @if (Auth::user()->is_admin)
                <a href="{{ route('admin.users.index') }}">Users</a>
                <a href="{{ route('admin.roles.index') }}">Roles</a>
                <a href="{{ route('admin.permissions.index') }}">Permissions</a>
            @endif

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit"
                    style="background:none; border:none; padding:0; margin:0; cursor:pointer; color:#333; font-family:inherit; font-size:inherit;">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>

    <!-- Success Message -->
    @if (session('status'))
        <div class="success">
            {{ session('status') }}
        </div>
    @endif

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Page Content -->
    @yield('content')

</body>

</html>
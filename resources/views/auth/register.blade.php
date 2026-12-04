
<!DOCTYPE html>
<html>
<head>
    <title>PropLink - Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 3px 15px #ccc;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }
        a { color: #2563eb; }
    </style>
</head>
<body>
<div class="container">
    <h2>PropLink Realty</h2>
    <h3>Create Account</h3>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <input type="text" name="name" placeholder="Full Name"
               value="{{ old('name') }}" required>

        <input type="email" name="email" placeholder="Email Address"
               value="{{ old('email') }}" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <input type="password" name="password_confirmation"
               placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>
</div>
</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PropLink - Login</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #102b46, #176b87);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-box {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0,0,0,.2);
        }
        h1 {
            text-align: center;
            color: #123b5d;
            margin-bottom: 8px;
        }
        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 28px;
        }
        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }
        button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            border: none;
            border-radius: 7px;
            background: #176b87;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover { background: #104d65; }
        .message {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 12px;
            background: #e8f7ed;
            color: #176534;
        }
        .error { color: #c62828; font-size: 14px; margin-top: 5px; }
        .bottom {
            text-align: center;
            margin-top: 22px;
            color: #666;
        }
        a { color: #176b87; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>PropLink</h1>
        <p class="subtitle">Real Estate Platform</p>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Login</button>
        </form>

        <div class="bottom">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
</body>
</html>

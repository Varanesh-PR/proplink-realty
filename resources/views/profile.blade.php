
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - PropLink Realty</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        header {
            background: #101c35;
            color: white;
            padding: 20px 6%;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        .avatar {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #142544;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin-bottom: 20px;
        }

        .info {
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info strong {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            background: #142544;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h2>🏠 PropLink Realty</h2>
    <a href="{{ route('dashboard') }}">← Back to Dashboard</a>
</header>

<div class="container">

    <div class="profile-card">

        <div class="avatar">👤</div>

        <h2>My Profile</h2>

        <div class="info">
            <strong>Full Name</strong>
            {{ $user->name }}
        </div>

        <div class="info">
            <strong>Email Address</strong>
            {{ $user->email }}
        </div>

        <div class="info">
            <strong>Account Created</strong>
            {{ $user->created_at ? $user->created_at->format('d M Y') : 'Not available' }}
        </div>

        <a href="{{ route('dashboard') }}" class="back">
            Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>

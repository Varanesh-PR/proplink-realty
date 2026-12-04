
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PropLink Realty</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #172554;
        }

        .navbar {
            background: #172554;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        .logout-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome {
            background: linear-gradient(120deg, #172554, #0f766e);
            color: white;
            padding: 45px 35px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .welcome p {
            font-size: 16px;
            line-height: 1.6;
        }

        .section-title {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 28px 22px;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .icon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            background: #172554;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 7px;
        }

        .card a:hover {
            background: #0f766e;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
            margin-top: 40px;
        }

        @media(max-width: 600px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .navbar a {
                margin-left: 0;
                margin-right: 12px;
            }

            .welcome h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <div class="logo">🏡 PropLink Realty</div>

        <nav>
            <a href="{{ route('dashboard') }}">Home</a>
            <a href="{{ route('properties.index') }}">Properties</a>
            <a href="{{ route('favorites.index') }}">Favorites ❤️</a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </nav>
    </header>

    <main class="container">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <section class="welcome">
            <h1>Welcome to PropLink Realty!</h1>
            <p>Hello, {{ auth()->user()->name }}.</p>
            <p>Find your dream property, explore rental homes and manage your property listings.</p>
        </section>

        <h2 class="section-title">Real Estate Services</h2>

        <div class="grid">

            <div class="card">
                <div class="icon">🏠</div>
                <h3>Buy Property</h3>
                <p>Explore properties available for sale.</p>
                <a href="{{ route('buy.properties') }}">Explore Properties</a>
            </div>

            <div class="card">
                <div class="icon">🔑</div>
                <h3>Rent Property</h3>
                <p>Find houses and apartments for rent.</p>
                <a href="{{ route('rent.properties') }}">Find Rentals</a>
            </div>

            <div class="card">
                <div class="icon">🏗️</div>
                <h3>Sell Property</h3>
                <p>Add your property and reach potential buyers.</p>
                <a href="{{ route('properties.create') }}">Add Property</a>
            </div>

            <div class="card">
                <div class="icon">👤</div>
                <h3>My Profile</h3>
                <p>View your account information.</p>
                <a href="{{ route('profile') }}">View Profile</a>
            </div>

            <div class="card">
                <div class="icon">❤️</div>
                <h3>My Favorites</h3>
                <p>View your saved favorite properties.</p>
                <a href="{{ route('favorites.index') }}">View Favorites</a>
            </div>

            <div class="card">
                <div class="icon">🔍</div>
                <h3>All Properties</h3>
                <p>Browse all available property listings.</p>
                <a href="{{ route('properties.index') }}">View Properties</a>
            </div>

        </div>

    </main>

    <footer>
        © {{ date('Y') }} PropLink Realty Platform. All Rights Reserved.
    </footer>

</body>
</html>

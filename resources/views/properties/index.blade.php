
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PropLink Realty</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fc;
            color: #172b4d;
        }

        header {
            background: #08294e;
            color: white;
            padding: 17px 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        header h2 { margin: 0; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        .hero {
            padding: 45px 5%;
            min-height: 270px;
            color: white;
            background:
                linear-gradient(90deg, #061d3cdd, #061d3c22),
                url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600')
                center/cover;
        }

        .hero h1 { font-size: 43px; margin: 0 0 10px; }
        .hero p { font-size: 20px; }

        .search {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            max-width: 900px;
            background: white;
            padding: 8px;
            border-radius: 8px;
        }

        .search input, .search select {
            flex: 1;
            min-width: 130px;
            padding: 13px;
            border: 0;
        }

        .search button {
            background: #0866d9;
            color: white;
            border: 0;
            padding: 13px 24px;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            max-width: 1450px;
            margin: 30px auto;
            padding: 0 25px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .heading h1 { margin: 0 0 8px; }

        .add-button, .view-button {
            display: inline-block;
            background: #0866d9;
            color: white;
            padding: 12px 17px;
            border-radius: 7px;
            text-decoration: none;
        }

        .property-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 14px #00000012;
        }

        .photo {
            height: 205px;
            position: relative;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 7px 12px;
            color: white;
            background: #0878ed;
            border-radius: 7px;
            font-weight: bold;
        }

        .rent { background: #0bb84b; }

        .details { padding: 16px; }

        .title-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            align-items: center;
        }

        .title-row h3 {
            margin: 0;
            font-size: 19px;
        }

        .type {
            background: #e0edff;
            color: #0759b5;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 12px;
        }

        .price {
            color: #0866d9;
            font-size: 21px;
            font-weight: bold;
            margin: 10px 0;
        }

        .info {
            font-size: 13px;
            color: #475569;
            line-height: 1.9;
        }

        .description {
            color: #475569;
            font-size: 14px;
            min-height: 34px;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            margin-top: 12px;
        }

        .view-button { padding: 9px 12px; }

        .success {
            background: #dcfce7;
            padding: 12px;
            color: #166534;
            margin-bottom: 18px;
        }

        @media(max-width: 900px) {
            .property-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 600px) {
            .property-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 30px; }
            .container { padding: 0 14px; }
        }
    </style>
</head>

<body>

<header>
    <h2>🏠 PropLink Realty</h2>

    <nav>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('properties.index') }}">Properties</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('properties.create') }}">Add Property</a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}"
              method="POST" style="display:none;">
            @csrf
        </form>
    </nav>
</header>

<section class="hero">
    <h1>Find Your Dream Home</h1>
    <p>Buy, Rent and Invest in the Best Properties</p>

    <form class="search" action="{{ route('properties.index') }}" method="GET">

        <select name="property_type">
            <option value="">All Property Types</option>
            <option value="House">House</option>
            <option value="Apartment">Apartment</option>
            <option value="Land">Land</option>
            <option value="Commercial">Commercial</option>
        </select>

        <select name="listing_type">
            <option value="">All Listings</option>
            <option value="Sale">For Sale</option>
            <option value="Rent">For Rent</option>
        </select>

        <input type="text" name="location"
               placeholder="Enter location"
               value="{{ request('location') }}">

        <button type="submit">Search</button>
    </form>
</section>

<main class="container">

    <div class="heading">
        <div>
            <h1>🏠 Property Listings</h1>
            <p>Explore our latest properties</p>
        </div>

        <a class="add-button" href="{{ route('properties.create') }}">
            + Add New Property
        </a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($properties->count())

        <div class="property-grid">

            @foreach($properties as $property)

                <article class="card">

                    <div class="photo">

                        <img
                            src="{{ $property->image
                                ? (\Illuminate\Support\Str::startsWith($property->image, ['http://', 'https://'])
                                    ? $property->image
                                    : asset('storage/' . $property->image))
                                : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=900' }}"
                            alt="{{ $property->title }}"
                        >

                        <span class="badge {{ strtolower($property->listing_type) === 'rent' ? 'rent' : '' }}">
                            For {{ $property->listing_type }}
                        </span>

                    </div>

                    <div class="details">

                        <div class="title-row">
                            <h3>{{ $property->title }}</h3>
                            <span class="type">{{ $property->property_type }}</span>
                        </div>

                        <div class="price">
                            ₹{{ number_format((float)$property->price, 2) }}
                            {{ strtolower($property->listing_type) === 'rent' ? '/ month' : '' }}
                        </div>

                        <div class="info">
                            📍 {{ $property->location }}
                            &nbsp; | &nbsp;
                            🛏️ {{ $property->bedrooms ?? 0 }}
                            &nbsp; | &nbsp;
                            🚿 {{ $property->bathrooms ?? 0 }}
                            <br>
                            📐 {{ number_format($property->area_sqft ?? 0) }} sq.ft.
                        </div>

                        <p class="description">
                            {{ \Illuminate\Support\Str::limit($property->description, 85) }}
                        </p>

                        <div class="bottom">
                            <span>
                                📅 {{ $property->created_at->format('d M Y') }}
                            </span>

                            <a class="view-button"
                               href="{{ route('properties.show', $property->id) }}">
                                View Details →
                            </a>
                        </div>

                    </div>
                </article>

            @endforeach

        </div>

    @else

        <h2>No properties found.</h2>

    @endif

</main>

</body>
</html>

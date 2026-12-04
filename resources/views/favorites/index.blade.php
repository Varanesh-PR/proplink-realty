
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites - PropLink</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0; padding: 30px; }
        .container { max-width: 1100px; margin: auto; }
        h1 { color: #172554; }
        .card { background: white; padding: 18px; margin: 18px 0; border-radius: 12px; display: flex; gap: 20px; align-items: center; }
        img { width: 220px; height: 150px; object-fit: cover; border-radius: 10px; }
        .details { flex: 1; }
        .price { color: #0d9488; font-weight: bold; font-size: 20px; }
        a, button { background: #172554; color: white; padding: 10px 16px; border: 0; border-radius: 7px; text-decoration: none; cursor: pointer; }
        button { background: #dc2626; }
        .empty { background: white; padding: 30px; border-radius: 12px; }
    </style>
</head>
<body>
<div class="container">
    <h1>❤️ My Favorite Properties</h1>
    <p><a href="{{ route('properties.index') }}">Back to Properties</a></p>

    @forelse($favorites as $favorite)
        @php $property = $favorite->property; @endphp
        @if($property)
            <div class="card">
                @if($property->image)
                    <img src="{{ filter_var($property->image, FILTER_VALIDATE_URL) ? $property->image : asset('storage/'.$property->image) }}" alt="Property">
                @endif
                <div class="details">
                    <h2>{{ $property->title }}</h2>
                    <p class="price">₹{{ number_format($property->price) }}</p>
                    <p>{{ $property->location }}</p>
                    <a href="{{ route('properties.show', $property->id) }}">View Details</a>
                    <form action="{{ route('favorites.toggle', $property->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Remove Favorite</button>
                    </form>
                </div>
            </div>
        @endif
    @empty
        <div class="empty">
            <h3>No favorite properties yet.</h3>
            <p>Browse properties and click the favorite button to save them here.</p>
        </div>
    @endforelse
</div>
</body>
</html>

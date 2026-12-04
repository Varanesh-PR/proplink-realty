
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $property->title }} - PropLink</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0; color: #172554; }
        .container { max-width: 950px; margin: 30px auto; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 14px; margin-bottom: 22px; }
        .property-image { width: 100%; max-height: 420px; object-fit: cover; border-radius: 12px; }
        h1 { margin-bottom: 10px; }
        .price { color: #0d9488; font-size: 27px; font-weight: bold; }
        .nav a, .btn { display: inline-block; background: #172554; color: white; padding: 11px 16px; border-radius: 7px; text-decoration: none; margin: 5px; border: 0; cursor: pointer; }
        .green { background: #0d9488; }
        .red { background: #dc2626; }
        input, textarea { width: 100%; box-sizing: border-box; padding: 12px; margin: 8px 0 16px; border: 1px solid #cbd5e1; border-radius: 7px; }
        label { font-weight: bold; }
        .success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 7px; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 7px; }
    </style>
</head>
<body>
<div class="container">

    <div class="nav">
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('properties.index') }}">Properties</a>
        <a href="{{ route('properties.create') }}">Add Property</a>
    </div>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">
        @if($property->image)
            <img class="property-image"
                 src="{{ filter_var($property->image, FILTER_VALIDATE_URL) ? $property->image : asset('storage/'.$property->image) }}"
                 alt="Property image">
        @endif

        <h1>{{ $property->title }}</h1>
        <div class="price">₹{{ number_format($property->price, 2) }}</div>

        <p>📍 Location: {{ $property->location }}</p>
        <p>🏠 Type: {{ $property->property_type }}</p>
        <p>Listing: {{ $property->listing_type }}</p>
        <p>🛏️ Bedrooms: {{ $property->bedrooms }}</p>
        <p>🚿 Bathrooms: {{ $property->bathrooms }}</p>
        <p>📐 Area: {{ $property->area_sqft }} sq.ft.</p>

        <h3>Description</h3>
        <p>{{ $property->description }}</p>

        <a class="btn" href="{{ route('properties.index') }}">Back to Listings</a>

        @if((int) auth()->id() === (int) $property->user_id)
            <a class="btn green" href="{{ route('properties.edit', $property->id) }}">Edit Property</a>

            <form action="{{ route('properties.destroy', $property->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this property?')">
                @csrf
                @method('DELETE')
                <button class="btn red" type="submit">Delete Property</button>
            </form>
        @endif
    </div>

    @if((int) auth()->id() !== (int) $property->user_id)
        <div class="card">
            <h2>📩 Contact Seller</h2>
            <p>Interested in this property? Send a message to the seller.</p>

            <form action="{{ route('contact.store', $property->id) }}" method="POST">
                @csrf

                <label>Your Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>

                <label>Your Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>

                <label>Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}">

                <label>Your Message</label>
                <textarea name="message" rows="5" required>{{ old('message', 'I am interested in this property. Please contact me.') }}</textarea>

                <button type="submit" class="btn green">Send Message</button>
            </form>
        </div>
    @else
        <div class="card">
            <p>You are the seller of this property.</p>
        </div>
    @endif

</div>
</body>
</html>

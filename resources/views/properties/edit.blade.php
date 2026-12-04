
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property - PropLink</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f6fb; color: #1e293b; }
        header { background: #10243e; color: white; padding: 20px 7%; }
        header a { color: white; text-decoration: none; margin-right: 20px; }
        .container { max-width: 750px; margin: 35px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 5px 20px #00000010; }
        h1 { color: #10243e; }
        label { display: block; margin: 15px 0 7px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 15px; }
        textarea { min-height: 110px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        button { margin-top: 22px; background: #0d6efd; color: white; border: 0; padding: 13px 22px; border-radius: 7px; cursor: pointer; font-size: 16px; }
        .back { color: #0d6efd; text-decoration: none; margin-left: 15px; }
        .error { color: #dc2626; font-size: 13px; }
        img { max-width: 220px; display: block; margin-top: 10px; border-radius: 8px; }
        @media(max-width:600px) { .grid { grid-template-columns: 1fr; } .container { margin: 15px; padding: 20px; } }
    </style>
</head>
<body>
<header>
    <strong>PropLink Realty</strong>
    <nav style="margin-top:12px">
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ route('properties.index') }}">Properties</a>
    </nav>
</header>

<div class="container">
    <h1>Edit Property</h1>

    @if ($errors->any())
        <div class="error">Please correct the errors below.</div>
    @endif

    <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Property Title</label>
        <input type="text" name="title" value="{{ old('title', $property->title) }}" required>
        @error('title') <div class="error">{{ $message }}</div> @enderror

        <div class="grid">
            <div>
                <label>Property Type</label>
                <select name="property_type" required>
                    <option value="House" @selected(old('property_type', $property->property_type) == 'House')>House</option>
                    <option value="Apartment" @selected(old('property_type', $property->property_type) == 'Apartment')>Apartment</option>
                    <option value="Land" @selected(old('property_type', $property->property_type) == 'Land')>Land</option>
                    <option value="Commercial" @selected(old('property_type', $property->property_type) == 'Commercial')>Commercial</option>
                </select>
            </div>
            <div>
                <label>Listing Type</label>
                <select name="listing_type" required>
                    <option value="Sale" @selected(old('listing_type', $property->listing_type) == 'Sale')>For Sale</option>
                    <option value="Rent" @selected(old('listing_type', $property->listing_type) == 'Rent')>For Rent</option>
                </select>
            </div>
        </div>

        <label>Price (₹)</label>
        <input type="number" name="price" min="0" step="0.01" value="{{ old('price', $property->price) }}" required>

        <label>Location</label>
        <input type="text" name="location" value="{{ old('location', $property->location) }}" required>

        <div class="grid">
            <div>
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" min="0" value="{{ old('bedrooms', $property->bedrooms) }}">
            </div>
            <div>
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" min="0" value="{{ old('bathrooms', $property->bathrooms) }}">
            </div>
        </div>

        <label>Area (sq.ft.)</label>
        <input type="number" name="area_sqft" min="0" value="{{ old('area_sqft', $property->area_sqft) }}">

        <label>Description</label>
        <textarea name="description">{{ old('description', $property->description) }}</textarea>

        <label>Current Property Image</label>
        @if($property->image)
            <img src="{{ filter_var($property->image, FILTER_VALIDATE_URL) ? $property->image : asset('storage/' . $property->image) }}" alt="Property image">
        @else
            <p>No image uploaded.</p>
        @endif

        <label>Upload New Image (Optional)</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        @error('image') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Update Property</button>
        <a class="back" href="{{ route('properties.show', $property->id) }}">Cancel</a>
    </form>
</div>
</body>
</html>

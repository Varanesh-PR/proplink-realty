
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property - PropLink</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:#f3f6fb; color:#1e293b; }
        header { background:#142b4a; color:white; padding:20px 7%; font-size:24px; font-weight:bold; }
        .container { max-width:850px; margin:35px auto; background:white; padding:30px; border-radius:12px; }
        h2 { color:#142b4a; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .field { margin-bottom:15px; }
        .full { grid-column:1/-1; }
        label { display:block; margin-bottom:7px; font-weight:bold; }
        input,select,textarea { width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:7px; font-size:15px; }
        textarea { min-height:110px; }
        button { background:#1769d2; color:white; border:0; padding:13px 25px; border-radius:7px; cursor:pointer; font-size:16px; }
        .back { margin-left:15px; color:#1769d2; text-decoration:none; }
        .errors { background:#fee2e2; color:#991b1b; padding:15px; border-radius:7px; margin-bottom:20px; }
        @media(max-width:600px) { .grid { grid-template-columns:1fr; } .container { margin:15px; padding:20px; } }
    </style>
</head>
<body>

<header>PropLink Realty</header>

<div class="container">
    <h2>Add New Property</h2>
    <p>Enter property details and upload a property photo.</p>

    @if ($errors->any())
        <div class="errors">
            <strong>Please correct these errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid">
            <div class="field full">
                <label>Property Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="field">
                <label>Property Type *</label>
                <select name="property_type" required>
                    <option value="">Select Type</option>
                    @foreach (['House','Apartment','Land','Commercial'] as $type)
                        <option value="{{ $type }}" @selected(old('property_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Listing Type *</label>
                <select name="listing_type" required>
                    <option value="">Select Listing</option>
                    <option value="Sale" @selected(old('listing_type') === 'Sale')>For Sale</option>
                    <option value="Rent" @selected(old('listing_type') === 'Rent')>For Rent</option>
                </select>
            </div>

            <div class="field">
                <label>Price (₹) *</label>
                <input type="number" name="price" min="0" step="0.01" value="{{ old('price') }}" required>
            </div>

            <div class="field">
                <label>Location *</label>
                <input type="text" name="location" value="{{ old('location') }}" required>
            </div>

            <div class="field">
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" min="0" value="{{ old('bedrooms') }}">
            </div>

            <div class="field">
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" min="0" value="{{ old('bathrooms') }}">
            </div>

            <div class="field full">
                <label>Area (Square Feet)</label>
                <input type="number" name="area_sqft" min="0" value="{{ old('area_sqft') }}">
            </div>

            <div class="field full">
                <label>Property Photo (JPG, PNG, WEBP - Max 5 MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>

            <div class="field full">
                <label>Description</label>
                <textarea name="description">{{ old('description') }}</textarea>
            </div>
        </div>

        <button type="submit">Save Property</button>
        <a class="back" href="{{ route('properties.index') }}">Cancel</a>
    </form>
</div>

</body>
</html>

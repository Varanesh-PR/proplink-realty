<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    // Display all properties with search filters
    public function index(Request $request)
    {
        $query = Property::query()->latest();

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $properties = $query->get();

        return view('properties.index', compact('properties'));
    }

    // Show create property form
    public function create()
    {
        return view('properties.create');
    }

    // Store new property
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'required|in:House,Apartment,Land,Commercial',
            'listing_type' => 'required|in:Sale,Rent',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area_sqft' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('properties', 'public');
        }

        $validated['user_id'] = Auth::id();

        Property::create($validated);

        return redirect()
            ->route('properties.index')
            ->with('success', 'Property added successfully!');
    }

    // Show property details
    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }

    // Show edit form
    public function edit(Property $property)
    {
        abort_unless((int) $property->user_id === (int) Auth::id(), 403);

        return view('properties.edit', compact('property'));
    }

    // Update property
    public function update(Request $request, Property $property)
    {
        abort_unless((int) $property->user_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'property_type' => 'required|in:House,Apartment,Land,Commercial',
            'listing_type' => 'required|in:Sale,Rent',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'area_sqft' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if (
                $property->image &&
                !filter_var($property->image, FILTER_VALIDATE_URL)
            ) {
                Storage::disk('public')->delete($property->image);
            }

            $validated['image'] = $request->file('image')
                ->store('properties', 'public');
        }

        $property->update($validated);

        return redirect()
            ->route('properties.index')
            ->with('success', 'Property updated successfully!');
    }

    // Delete property
    public function destroy(Property $property)
    {
        abort_unless((int) $property->user_id === (int) Auth::id(), 403);

        if (
            $property->image &&
            !filter_var($property->image, FILTER_VALIDATE_URL)
        ) {
            Storage::disk('public')->delete($property->image);
        }

        $property->delete();

        return redirect()
            ->route('properties.index')
            ->with('success', 'Property deleted successfully!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Property $property)
    {
        $favorite = Favorite::where('user_id', Auth::id())
            ->where('property_id', $property->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', 'Removed from Favorites!');
        }

        Favorite::create([
            'user_id' => Auth::id(),
            'property_id' => $property->id,
        ]);

        return back()->with('success', 'Added to Favorites!');
    }

    public function index()
    {
        $favorites = Favorite::with('property')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'property_type',
        'listing_type',
        'price',
        'location',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'description',
        'status',
        'image',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

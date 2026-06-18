<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Storefront extends Model
{
    // Unlock the table
    protected $guarded = [];

    // A storefront belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A storefront has many custom prices
    public function prices()
    {
        return $this->hasMany(StorefrontPrice::class);
    }
}
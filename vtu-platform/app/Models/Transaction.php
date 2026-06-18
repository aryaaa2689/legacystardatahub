<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Unlock the table
    protected $guarded = [];

    // Tell Laravel to handle the JSON column automatically
    protected $casts = [
        'meta' => 'array', 
    ];

    // A transaction belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPlan extends Model
{
    // This unlocks the table so we can add data
    protected $guarded = [];

    // Tell Laravel this plan belongs to a specific network
    public function network()
    {
        return $this->belongsTo(Network::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorefrontPrice extends Model
{
    // Unlock the table
    protected $guarded = [];

    // This price belongs to a specific storefront
    public function storefront()
    {
        return $this->belongsTo(Storefront::class);
    }

    // This price is linked to a specific underlying data plan
    public function dataPlan()
    {
        return $this->belongsTo(DataPlan::class);
    }
}
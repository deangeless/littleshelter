<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Species extends Model
{
    
    protected $fillable = [
        'name',
        'slug',
    ];
    
    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }


}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pet extends Model
{
    
    protected $fillable = [
        'species_id',
        'name',
        'breed',
        'age_months',
        'description',
        'image_path',
        'is_adopted',
    ];

    protected function casts(): array
    {
        return [
            'is_adopted' => 'boolean',
            'age_months' => 'integer',
        ];
    }

    public function species(): BelongsTo
    {
        return $this->belongsTo(Species::class);
    }

    public function isAdopted(): bool
    {
        return (bool) $this->is_adopted;
    }

    public function markAsAdopted(): void
    {
        $this->update(['is_adopted' => true]);
    }

    public function markAsAvailable(): void
    {
        $this->update(['is_adopted' => false]);
    }

}

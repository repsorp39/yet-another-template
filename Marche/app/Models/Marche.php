<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Marche extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'localisation',
    ];

    public function vendeurs(): HasMany
    {
        return $this->hasMany(Vendeur::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'marche_id',
    ];

    public function marche(): BelongsTo
    {
        return $this->belongsTo(Marche::class);
    }
}

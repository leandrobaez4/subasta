<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Oferta extends Model
{
    protected $table = 'ofertas';

    protected $fillable = [
        'subasta_id',
        'dni',
        'monto',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function subasta(): BelongsTo
    {
        return $this->belongsTo(Subasta::class);
    }
}

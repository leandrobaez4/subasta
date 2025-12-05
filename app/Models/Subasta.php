<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subasta extends Model
{
    protected $table = 'subastas';

    protected $fillable = [
        'nombre_vendedor',
        'descripcion',
        'precio_inicial',
        'fecha_realizacion',
    ];

    protected $casts = [
        'fecha_realizacion' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function ofertas(): HasMany
    {
        return $this->hasMany(Oferta::class);
    }

    public function getOfertaMaximaAttribute()
    {
        return $this->ofertas()->max('monto') ?? $this->precio_inicial;
    }

    public function getGanadorAttribute()
    {
        $oferta = $this->ofertas()
            ->orderBy('monto', 'desc')
            ->first();

        return $oferta ? [
            'dni' => $oferta->dni,
            'monto' => $oferta->monto,
            'creado_en' => $oferta->created_at,
        ] : null;
    }
}

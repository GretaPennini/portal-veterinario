<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Raza extends Model
{
    // Tabla asociada al modelo
    protected $table = 'razas';

    // Clave primaria
    protected $primaryKey = 'id_raza';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_especie',
        'nombre',
    ];

    // Cada raza pertenece a una especie
    public function especie(): BelongsTo
    {
        return $this->belongsTo(
            Especie::class,
            'id_especie',
            'id_especie'
        );
    }

    // Una raza puede estar asociada a varias mascotas
    public function mascotas(): HasMany
    {
        return $this->hasMany(
            Mascota::class,
            'id_raza',
            'id_raza'
        );
    }
}
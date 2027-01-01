<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especie extends Model
{
    // Tabla asociada al modelo
    protected $table = 'especies';

    // Clave primaria
    protected $primaryKey = 'id_especie';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'nombre',
    ];

    // Una especie puede tener varias razas
    public function razas(): HasMany
    {
        return $this->hasMany(
            Raza::class,
            'id_especie',
            'id_especie'
        );
    }

    // Una especie puede tener varias vacunas en el catálogo
    public function vacunasCatalogo(): HasMany
    {
        return $this->hasMany(
            VacunaCatalogo::class,
            'id_especie',
            'id_especie'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VacunaCatalogo extends Model
{
    // Tabla asociada al modelo
    protected $table = 'vacunas_catalogo';

    // Clave primaria
    protected $primaryKey = 'id_vacuna_catalogo';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_especie',
        'nombre',
        'descripcion',
        'intervalo_dias',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'intervalo_dias' => 'integer',
            'activo' => 'boolean',
        ];
    }

    // Cada vacuna del catálogo corresponde a una especie
    public function especie(): BelongsTo
    {
        return $this->belongsTo(
            Especie::class,
            'id_especie',
            'id_especie'
        );
    }

    // Una vacuna del catálogo puede estar asociada a varias administraciones
    public function vacunas(): HasMany
    {
        return $this->hasMany(
            Vacuna::class,
            'id_vacuna_catalogo',
            'id_vacuna_catalogo'
        );
    }
}
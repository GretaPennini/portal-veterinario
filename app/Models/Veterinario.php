<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Veterinario extends Model
{
    // Tabla asociada al modelo
    protected $table = 'veterinarios';

    // Clave primaria
    protected $primaryKey = 'id_veterinario';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_usuario',
        'id_clinica',
        'numero_colegiado',
        'especialidad',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'por_defecto' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    // Cada veterinario corresponde a un usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    // Cada veterinario pertenece a una clínica
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Un veterinario puede atender varias citas
    public function citas(): HasMany
    {
        return $this->hasMany(
            Cita::class,
            'id_veterinario',
            'id_veterinario'
        );
    }

    // Un veterinario puede generar varios registros clínicos
    public function historialesClinicos(): HasMany
    {
        return $this->hasMany(
            HistorialClinico::class,
            'id_veterinario',
            'id_veterinario'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    // Tabla asociada al modelo
    protected $table = 'citas';

    // Clave primaria
    protected $primaryKey = 'id_cita';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_mascota',
        'id_clinica',
        'id_veterinario',
        'fecha_hora',
        'motivo',
        'observaciones',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
        ];
    }

    // Cada cita corresponde a una mascota
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Cada cita se realiza en una clínica
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Cada cita tiene asignado un veterinario
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(
            Veterinario::class,
            'id_veterinario',
            'id_veterinario'
        );
    }

    // Una cita puede generar un registro de historial clínico
    public function historialClinico(): HasOne
    {
        return $this->hasOne(
            HistorialClinico::class,
            'id_cita',
            'id_cita'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HistorialClinico extends Model
{
    // Tabla asociada al modelo
    protected $table = 'historial_clinico';

    // Clave primaria
    protected $primaryKey = 'id_historial';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_mascota',
        'id_veterinario',
        'id_clinica',
        'id_cita',
        'fecha',
        'motivo_consulta',
        'diagnostico',
        'observaciones',
        'peso',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'peso' => 'decimal:2',
        ];
    }

    // Cada registro pertenece al historial de una mascota
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Veterinario responsable de la consulta
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(
            Veterinario::class,
            'id_veterinario',
            'id_veterinario'
        );
    }

    // Clínica en la que se realiza la consulta
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Cita asociada al registro clínico, si existe
    public function cita(): BelongsTo
    {
        return $this->belongsTo(
            Cita::class,
            'id_cita',
            'id_cita'
        );
    }

    // Un registro clínico puede incluir varias vacunas
    public function vacunas(): HasMany
    {
        return $this->hasMany(
            Vacuna::class,
            'id_historial',
            'id_historial'
        );
    }

    // Un registro clínico puede incluir varias desparasitaciones
    public function desparasitaciones(): HasMany
    {
        return $this->hasMany(
            Desparasitacion::class,
            'id_historial',
            'id_historial'
        );
    }

    // Un registro clínico puede incluir varios tratamientos
    public function tratamientos(): HasMany
    {
        return $this->hasMany(
            Tratamiento::class,
            'id_historial',
            'id_historial'
        );
    }

    // Un registro clínico puede estar asociado a varios registros de acceso
    public function logAccesos(): HasMany
    {
        return $this->hasMany(
            LogAcceso::class,
            'id_historial',
            'id_historial'
        );
    }
}
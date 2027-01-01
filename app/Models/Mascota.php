<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mascota extends Model
{
    // Tabla asociada al modelo
    protected $table = 'mascotas';

    // Clave primaria
    protected $primaryKey = 'id_mascota';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_raza',
        'nombre',
        'sexo',
        'fecha_nacimiento',
        'numero_microchip',
        'peso',
        'esterilizado',
        'fotografia',
        'observaciones',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'peso' => 'decimal:2',
            'esterilizado' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    // Cada mascota pertenece a un propietario
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    // Cada mascota pertenece a una raza
    public function raza(): BelongsTo
    {
        return $this->belongsTo(
            Raza::class,
            'id_raza',
            'id_raza'
        );
    }

    // Una mascota puede tener varios permisos de acceso
    public function permisos(): HasMany
    {
        return $this->hasMany(
            PermisoClinica::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Una mascota puede tener varias citas veterinarias
    public function citas(): HasMany
    {
        return $this->hasMany(
            Cita::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Una mascota puede tener varios registros clínicos
    public function historialesClinicos(): HasMany
    {
        return $this->hasMany(
            HistorialClinico::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Una mascota puede estar asociada a varias notificaciones
    public function notificaciones(): HasMany
    {
        return $this->hasMany(
            Notificacion::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Una mascota puede estar asociada a varios registros de acceso
    public function logAccesos(): HasMany
    {
        return $this->hasMany(
            LogAcceso::class,
            'id_mascota',
            'id_mascota'
        );
    }
}
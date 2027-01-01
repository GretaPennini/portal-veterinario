<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAcceso extends Model
{
    // Tabla asociada al modelo
    protected $table = 'log_accesos';

    // Clave primaria
    protected $primaryKey = 'id_log';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos utilizados para registrar las acciones desde el servidor
    protected $fillable = [
        'id_usuario',
        'id_clinica',
        'id_mascota',
        'id_historial',
        'accion',
        'direccion_ip',
        'descripcion',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    // Usuario que ha realizado la acción
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    // Clínica asociada a la acción, si existe
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Mascota asociada a la acción, si existe
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Registro del historial clínico asociado a la acción
    public function historialClinico(): BelongsTo
    {
        return $this->belongsTo(
            HistorialClinico::class,
            'id_historial',
            'id_historial'
        );
    }
}
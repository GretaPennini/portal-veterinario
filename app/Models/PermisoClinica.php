<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermisoClinica extends Model
{
    // Tabla asociada al modelo
    protected $table = 'permisos_clinicas';

    // Clave primaria
    protected $primaryKey = 'id_permiso';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_mascota',
        'id_clinica',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_solicitud' => 'datetime',
            'fecha_autorizacion' => 'datetime',
            'fecha_caducidad' => 'datetime',
            'fecha_revocacion' => 'datetime',
        ];
    }

    // Cada permiso está asociado a una mascota
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota',
            'id_mascota'
        );
    }

    // Cada permiso corresponde a una clínica
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Usuario que ha otorgado el permiso
    public function otorgadoPor(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'otorgado_por',
            'id_usuario'
        );
    }
}

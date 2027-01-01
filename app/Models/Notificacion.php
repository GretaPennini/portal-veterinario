<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    // Tabla asociada al modelo
    protected $table = 'notificaciones';

    // Clave primaria
    protected $primaryKey = 'id_notificacion';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_usuario',
        'id_mascota',
        'tipo',
        'titulo',
        'mensaje',
        'fecha_programada',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_creacion' => 'datetime',
            'fecha_programada' => 'datetime',
            'fecha_envio' => 'datetime',
            'enviada' => 'boolean',
            'leida' => 'boolean',
        ];
    }

    // Usuario destinatario de la notificación
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    // Mascota asociada a la notificación, si existe
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(
            Mascota::class,
            'id_mascota',
            'id_mascota'
        );
    }
}
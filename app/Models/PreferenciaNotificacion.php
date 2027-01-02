<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreferenciaNotificacion extends Model
{
    //Tabla asociada al modelo
    protected $table = 'preferencias_notificaciones';

    //Clave primaria
    protected $primaryKey = 'id_preferencia';

    //La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    //Campos permitidos para la asignación masiva
    protected $fillable = [
        'tipo',
        'antelacion_horas',
        'activo',
    ];

    //Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'antelacion_horas' => 'integer',
            'activo' => 'boolean',
        ];
    }

    //Cada preferencia pertenece a un usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }
}
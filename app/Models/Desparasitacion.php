<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Desparasitacion extends Model
{
    // Tabla asociada al modelo
    protected $table = 'desparasitaciones';

    // Clave primaria
    protected $primaryKey = 'id_desparasitacion';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_historial',
        'producto',
        'tipo',
        'dosis',
        'fecha_administracion',
        'proxima_dosis',
        'observaciones',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_administracion' => 'date',
            'proxima_dosis' => 'date',
        ];
    }

    // Cada desparasitación pertenece a un registro clínico
    public function historialClinico(): BelongsTo
    {
        return $this->belongsTo(
            HistorialClinico::class,
            'id_historial',
            'id_historial'
        );
    }
}
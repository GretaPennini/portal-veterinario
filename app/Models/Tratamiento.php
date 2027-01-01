<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tratamiento extends Model
{
    // Tabla asociada al modelo
    protected $table = 'tratamientos';

    // Clave primaria
    protected $primaryKey = 'id_tratamiento';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_historial',
        'medicamento',
        'dosis',
        'frecuencia',
        'fecha_inicio',
        'fecha_fin',
        'instrucciones',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
        ];
    }

    // Cada tratamiento pertenece a un registro clínico
    public function historialClinico(): BelongsTo
    {
        return $this->belongsTo(
            HistorialClinico::class,
            'id_historial',
            'id_historial'
        );
    }
}
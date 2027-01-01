<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vacuna extends Model
{
    // Tabla asociada al modelo
    protected $table = 'vacunas';

    // Clave primaria
    protected $primaryKey = 'id_vacuna';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_historial',
        'id_vacuna_catalogo',
        'laboratorio',
        'numero_lote',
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

    // Cada vacuna administrada pertenece a un registro clínico
    public function historialClinico(): BelongsTo
    {
        return $this->belongsTo(
            HistorialClinico::class,
            'id_historial',
            'id_historial'
        );
    }

    // Tipo de vacuna administrada
    public function catalogo(): BelongsTo
    {
        return $this->belongsTo(
            VacunaCatalogo::class,
            'id_vacuna_catalogo',
            'id_vacuna_catalogo'
        );
    }
}
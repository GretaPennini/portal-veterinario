<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalClinica extends Model
{
    // Tabla asociada al modelo
    protected $table = 'personal_clinica';

    // Clave primaria
    protected $primaryKey = 'id_personal';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_usuario',
        'id_clinica',
        'cargo',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    // Cada miembro del personal corresponde a un usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    // Cada miembro del personal pertenece a una clínica
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }
}
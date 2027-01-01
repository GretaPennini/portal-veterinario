<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Clinica extends Model
{
    // Tabla asociada al modelo
    protected $table = 'clinicas';

    // Clave primaria
    protected $primaryKey = 'id_clinica';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'nombre',
        'cif',
        'direccion',
        'localidad',
        'codigo_postal',
        'telefono',
        'email',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    // Una clínica puede tener varios miembros del personal
    public function personal(): HasMany
    {
        return $this->hasMany(
            PersonalClinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede tener varios veterinarios
    public function veterinarios(): HasMany
    {
        return $this->hasMany(
            Veterinario::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede tener varios permisos de acceso
    public function permisos(): HasMany
    {
        return $this->hasMany(
            PermisoClinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede gestionar varias citas
    public function citas(): HasMany
    {
        return $this->hasMany(
            Cita::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede generar varios registros clínicos
    public function historialesClinicos(): HasMany
    {
        return $this->hasMany(
            HistorialClinico::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede estar asociada a varios registros de acceso
    public function logAccesos(): HasMany
    {
        return $this->hasMany(
            LogAcceso::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede tener varios productos en su tienda
    public function productos(): HasMany
    {
        return $this->hasMany(
            Producto::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Una clínica puede recibir varios pedidos
    public function pedidos(): HasMany
    {
        return $this->hasMany(
            Pedido::class,
            'id_clinica',
            'id_clinica'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    // Tabla asociada al modelo
    protected $table = 'roles';

    // Clave primaria
    protected $primaryKey = 'id_rol';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Un rol puede estar asignado a varios usuarios
    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'id_rol', 'id_rol');
    }
}
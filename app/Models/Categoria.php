<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    // Tabla asociada al modelo
    protected $table = 'categorias';

    // Clave primaria
    protected $primaryKey = 'id_categoria';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Una categoría puede contener varios productos
    public function productos(): HasMany
    {
        return $this->hasMany(
            Producto::class,
            'id_categoria',
            'id_categoria'
        );
    }
}
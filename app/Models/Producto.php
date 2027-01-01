<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    // Tabla asociada al modelo
    protected $table = 'productos';

    // Clave primaria
    protected $primaryKey = 'id_producto';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'id_categoria',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'activo' => 'boolean',
        ];
    }

    // Cada producto pertenece a una categoría
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            Categoria::class,
            'id_categoria',
            'id_categoria'
        );
    }

    // Cada producto pertenece a una clínica
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Un producto puede aparecer en varios detalles de pedido
    public function detallesPedido(): HasMany
    {
        return $this->hasMany(
            DetallePedido::class,
            'id_producto',
            'id_producto'
        );
    }
}
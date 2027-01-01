<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    // Tabla asociada al modelo
    protected $table = 'pedidos';

    // Clave primaria
    protected $primaryKey = 'id_pedido';

    // La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    // Campos permitidos para la asignación masiva
    protected $fillable = [
        'direccion_envio',
    ];

    // Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'fecha_pedido' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    // Cada pedido pertenece a un usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    // Cada pedido pertenece a una clínica
    public function clinica(): BelongsTo
    {
        return $this->belongsTo(
            Clinica::class,
            'id_clinica',
            'id_clinica'
        );
    }

    // Un pedido puede contener varios detalles
    public function detalles(): HasMany
    {
        return $this->hasMany(
            DetallePedido::class,
            'id_pedido',
            'id_pedido'
        );
    }
}
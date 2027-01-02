<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    //Tabla asociada al modelo
    protected $table = 'usuarios';

    //Clave primaria
    protected $primaryKey = 'id_usuario';

    //La tabla no utiliza created_at ni updated_at
    public $timestamps = false;

    //Campos permitidos para la asignación masiva
    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'contrasena',
        'telefono',
        'direccion',
    ];

    //Campos sensibles que no deben aparecer al serializar el modelo
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    //Conversión de los tipos de datos
    protected function casts(): array
    {
        return [
            'contrasena' => 'hashed',
            'fecha_registro' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    //Campo utilizado por Laravel para autenticar al usuario
    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    //Cada usuario pertenece a un rol
    public function rol(): BelongsTo
    {
        return $this->belongsTo(
            Rol::class,
            'id_rol',
            'id_rol'
        );
    }

    //Un usuario puede formar parte del personal de varias clínicas
    public function personalClinica(): HasMany
    {
        return $this->hasMany(
            PersonalClinica::class,
            'id_usuario',
            'id_usuario'
        );
    }

    //Un usuario puede tener un registro como veterinario
    public function veterinario(): HasOne
    {
        return $this->hasOne(
            Veterinario::class,
            'id_usuario',
            'id_usuario'
        );
    }

    //Un usuario puede tener varias mascotas
    public function mascotas(): HasMany
    {
        return $this->hasMany(
            Mascota::class,
            'id_usuario',
            'id_usuario'
        );
    }

    //Un usuario puede otorgar varios permisos de acceso
    public function permisosOtorgados(): HasMany
    {
        return $this->hasMany(
            PermisoClinica::class,
            'otorgado_por',
            'id_usuario'
        );
    }

    //Un usuario puede recibir varias notificaciones
    public function notificaciones(): HasMany
    {
        return $this->hasMany(
            Notificacion::class,
            'id_usuario',
            'id_usuario'
        );
    }

    //Un usuario puede configurar varias preferencias de notificaciones
    public function preferenciasNotificaciones(): HasMany
    {
        return $this->hasMany(
            PreferenciaNotificacion::class,
            'id_usuario',
            'id_usuario'
        );
    }

    //Un usuario puede generar varios registros de acceso
    public function logAccesos(): HasMany
    {
        return $this->hasMany(
            LogAcceso::class,
            'id_usuario',
            'id_usuario'
        );
    }

    //Un usuario puede realizar varios pedidos
    public function pedidos(): HasMany
    {
        return $this->hasMany(
            Pedido::class,
            'id_usuario',
            'id_usuario'
        );
    }
}
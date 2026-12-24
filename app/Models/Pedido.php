<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pedido extends Model
{
    public const ESTADOS =['pendiente','enviado', 'entregado', 'cancelado' ];

    protected $fillable = [
        'total',
        'gastos_envio',
        'nombre',
        'direccion',
        'ciudad',
        'cp',
        'estado',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function telefonos(): BelongsToMany
    {
        return $this->belongsToMany(Telefono::class, 'pedido_detalle')->withPivot('cantidad','precio_unitario');
    }


}

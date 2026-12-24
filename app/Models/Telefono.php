<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Telefono extends Model
{
    /** @use HasFactory<\Database\Factories\TelefonoFactory> */
    use HasFactory;
    protected $fillable = [
        'modelo',
        'marca_id',
        'almacenamiento',
        'color',
        'precio',
        'descuento',
        'stock',
        'lanzamiento',
        'destacado',
        'imagen',
    ];
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    public function pedidos(): BelongsToMany
    {
        return $this->belongsToMany(Pedido::class, 'pedido_detalle')->withPivot('cantidad','precio_unitario');
    }

    //casts
    protected function casts():array
    {
        return ['precio' => 'decimal:2',
                'almacenamiento' => 'integer',
                'descuento' => 'integer',
                'stock' => 'integer',
                'lanzamiento' => 'date',
                'destacado' => 'boolean',
                ];
    }

    //Devuelve precio tlf con dto, redondeado a 2 dec
    public function precioFinal():float
    {
        return round($this->precio * (1-($this->descuento /100)), 2);
    }

    //Scopes Para evitar repetir consultas utilizadas frecuentemente en el código
    //Destacados y Buscar
    public function scopeDestacados(Builder $query): Builder{
        return $query->where('destacado',true);
    }

    public function scopeBuscar(Builder $query, ?string $texto): Builder{
        if(empty(trim( (string) $texto)))
            return $query;
        return $query->where('modelo', 'like', '%' . $texto.'%');
    }
}

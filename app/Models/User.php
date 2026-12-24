<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    //Para ver si es admin
    public function esAdmin():bool{
        return this->rol === 'admin';
    }

    //Relacion
    public function pedidos():HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    //Scopes
    public function scopeDestacados(Builder $query): Builder
    {
        return $query->where('destacado',true);
    }

    public function scopeBuscar(Builder $query, ?string $texto): Builder
    {
        if(blank($texto))
            return $query;
        return $query->where('modelo', 'like', "%{$texto}%");
    }

}

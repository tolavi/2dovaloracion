<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion_estimada',
        'estado',
        'user_id'
    ];

    // Relación: Un servicio pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
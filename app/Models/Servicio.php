<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Servicio extends Model
{
    /** @use HasFactory<\Database\Factories\ServicioFactory> */
    use HasFactory, SoftDeletes;
    protected $fillable = ['nombre', 'precio'];
    public function reservas()
    {
        return $this->belongsToMany(Reserva::class)->withPivot('cantidad', 'precio_unitario')->withTimestamps();
    }
}

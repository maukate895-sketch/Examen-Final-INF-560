<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reserva extends Model
{
    /** @use HasFactory<\Database\Factories\ReservaFactory> */
    use HasFactory, SoftDeletes;
    protected $fillable = ['user_id', 'tour_id', 'personas', 'estado', 'total'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function tour()
    {
        return $this->belongsTo(Tour::class)->withTrashed();
    }
    public function servicios()
    {
        return $this->belongsToMany(Servicio::class)->withPivot('cantidad', 'precio_unitario')->withTimestamps();
    }
}


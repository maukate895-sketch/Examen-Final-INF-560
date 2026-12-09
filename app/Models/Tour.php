<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    /** @use HasFactory<\Database\Factories\TourFactory> */
    use HasFactory, SoftDeletes;
    protected $fillable = ['categoria_id', 'guia_id', 'nombre', 'descripcion', 'precio', 'duracion_horas', 'cupos', 'fecha', 'imagen'];
    protected function casts(): array
    {
        return ['fecha' => 'date', 'precio' => 'decimal:2'];
    }
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    public function guia()
    {
        return $this->belongsTo(Guia::class);
    }
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}

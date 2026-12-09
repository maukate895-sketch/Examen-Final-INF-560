<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guia extends Model
{
    /** @use HasFactory<\Database\Factories\GuiaFactory> */
    use HasFactory, SoftDeletes;
    protected $fillable = ['nombre', 'telefono', 'idiomas'];
    public function tours()
    {
        return $this->hasMany(Tour::class);
    }
}

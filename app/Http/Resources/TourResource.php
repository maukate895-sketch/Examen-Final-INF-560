<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio' => (float) $this->precio,
            'duracion_horas' => $this->duracion_horas,
            'cupos' => $this->cupos,
            'fecha' => $this->fecha->toDateString(),
            'imagen_url' => $this->imagen ? Storage::disk('public')->url($this->imagen) : null,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'guia' => new GuiaResource($this->whenLoaded('guia')),
        ];
    }
}
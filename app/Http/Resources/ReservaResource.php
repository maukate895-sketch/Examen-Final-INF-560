<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estado' => $this->estado,
            'personas' => $this->personas,
            'total' => (float) $this->total,
            'tour' => new TourResource($this->whenLoaded('tour')),
            'cliente' => new UserResource($this->whenLoaded('user')),
            'servicios' => $this->whenLoaded('servicios', fn() => $this->servicios->map(fn($s) => [
                'id' => $s->id,
                'nombre' => $s->nombre,
                'cantidad' => $s->pivot->cantidad,
                'precio_unitario' => (float) $s->pivot->precio_unitario,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

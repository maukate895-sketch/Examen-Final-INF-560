<?php

namespace App\Services;

use App\Models\Tour;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class TourService
{
    private const ORDENABLES = ['nombre', 'precio', 'fecha', 'created_at'];

    public function listar(array $f): LengthAwarePaginator
    {
        $query = Tour::query()->with(['categoria', 'guia'])
            ->when($f['q'] ?? null, fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('nombre', 'ilike', "%$t%")
                ->orWhere('descripcion', 'ilike', "%$t%")))
            ->when($f['categoria_id'] ?? null, fn ($q, $v) => $q->where('categoria_id', $v))
            ->when($f['guia_id'] ?? null, fn ($q, $v) => $q->where('guia_id', $v))
            ->when($f['precio_min'] ?? null, fn ($q, $v) => $q->where('precio', '>=', $v))
            ->when($f['precio_max'] ?? null, fn ($q, $v) => $q->where('precio', '<=', $v));

        $sort = $f['sort'] ?? '-created_at';
        $col = ltrim($sort, '-');
        if (in_array($col, self::ORDENABLES, true)) {
            $query->orderBy($col, str_starts_with($sort, '-') ? 'desc' : 'asc');
        }

        return $query->paginate(min((int) ($f['per_page'] ?? 15), 100))->withQueryString();
    }

    public function guardarImagen(Tour $tour, UploadedFile $file): string
    {
        if ($tour->imagen) {
            Storage::disk('public')->delete($tour->imagen);
        }
        $tour->update(['imagen' => $file->store('tours', 'public')]);

        return Storage::disk('public')->url($tour->imagen);
    }
}

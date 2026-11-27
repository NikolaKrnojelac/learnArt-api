<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BrowseController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $data = Cache::remember('browse.v1', now()->addHour(), fn() => [
            'periods' => $this->periods(),
            'mediums' => $this->mediums(),
            'artists' => $this->artists(),
        ]);

        return response()->json([
            'data' => $data,
        ]);
        
    }

    private function periods(): array
{
    return collect(config('atelier.periods'))
        ->map(function (array $period) {
            $query = Artwork::query()
                ->whereNotNull('image_url')
                ->betweenYears($period['from'], $period['to']);

            return [
                ...$period,
                'imageUrl' => (clone $query)->orderByRaw('MD5(id)')->value('image_url'),
                'count' => $query->count(),
            ];
        })
        ->all();
}

    private function mediums(): array
    {
        return collect(config('atelier.mediums'))
            ->map(function (string $label, string $type) {
                $query = Artwork::query()->whereNotNull('image_url')->ofType($type);

                return [
                    'id' => $type,
                    'label' => $label,
                    'artworkType' => $type,
                    'imageUrl' => (clone $query)->orderByRaw('MD5(id)')->value('image_url'),
                    'count' => $query->count(),
                ];
            })
            ->filter(fn (array $medium) => $medium['count'] > 0)
            ->values()
            ->all();
    }

    private function artists(): array
    {
        return Artwork::query()
            ->whereNotNull('artist')
            ->whereNotNull('image_url')
            ->select('artist', DB::raw('COUNT(*) as works'))
            ->groupBy('artist')
            ->having('works', '>=', config('atelier.featured_artists.min_works'))
            ->orderByDesc('works')
            ->orderBy('artist')
            ->limit(config('atelier.featured_artists.limit'))
            ->get()
            ->map(fn ($row) => [
                'name' => $row->artist,
                'count' => (int) $row->works,
                'imageUrl' => Artwork::byArtist($row->artist)
                    ->whereNotNull('image_url')
                    ->orderByRaw('MD5(id)')
                    ->value('image_url'),
            ])
            ->all();
    }
}
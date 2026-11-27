<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListArtworksRequest;
use App\Http\Resources\ArtworkResource;
use App\Http\Resources\ArtworkSummaryResource;
use App\Models\Artwork;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArtworkController extends Controller
{
    private const LIST_COLUMNS = [
        'id', 'title', 'artist', 'date_display', 'year', 'medium',
        'artwork_type', 'culture', 'image_url', 'aspect_ratio',
    ];

    private const MAX_IDS = 50;

    public function index(ListArtworksRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();

        $ids = $this->parseIds($filters['ids'] ?? null);
        $regions = $this->parseList($filters['regions'] ?? null);

        $query = Artwork::query()
            ->select(self::LIST_COLUMNS)
            ->ofType($filters['type'] ?? null)
            ->byArtist($filters['artist'] ?? null)
            ->inRegions($regions)
            ->betweenYears(
                $request->filled('year_from') ? $request->integer('year_from') : null,
                $request->filled('year_to') ? $request->integer('year_to') : null,
            )
            ->search($filters['q'] ?? null);

        if ($ids !== []) {
            $query->whereIn('id', $ids);
            $this->orderByIds($query, $ids);
        } elseif (($filters['sort'] ?? 'shuffle') === 'year') {
            $query->orderByRaw('year IS NULL')->orderBy('year')->orderBy('id');
        } else {
            
            $query->orderBy('shuffle_rank')->orderBy('id');
        }

        return ArtworkSummaryResource::collection(
            $query->paginate($filters['per_page'] ?? 20)->withQueryString()
        );
    }

    public function show(Artwork $artwork): ArtworkResource
    {
        return new ArtworkResource($artwork);
    }

    
    private function orderByIds(Builder $query, array $ids): void
    {
        $cases = implode(' ', array_map(
            fn (int $position) => "WHEN ? THEN {$position}",
            array_keys($ids)
        ));

        $query->orderByRaw("CASE id {$cases} END", $ids);
    }

    /** @return int[] */
    private function parseIds(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $raw)))));

        return array_slice($ids, 0, self::MAX_IDS);
    }

    /** @return string[] */
    private function parseList(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }
}
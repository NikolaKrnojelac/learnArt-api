<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class FilterOptionsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): JsonResponse
{
    $data = Cache::remember('filter-options.v1', now()->addHour(), function () {
        $regions = Artwork::query()
            ->whereNotNull('region')
            ->select('region', DB::raw('COUNT(*) as works'))
            ->groupBy('region')
            ->orderByDesc('works')
            ->orderBy('region')
            ->limit(config('atelier.filter_regions_limit'))
            ->get()
            ->map(fn ($row) => ['name' => $row->region, 'count' => (int) $row->works])
            ->all();

        $min = Artwork::min('year');
        $max = Artwork::max('year');

        return [
            'regions' => $regions,
            'yearBounds' => $min === null
                ? [0, 2000]
                : [(int) (floor($min / 10) * 10), (int) (ceil($max / 10) * 10)],
        ];
    });

    return response()->json(['data' => $data]);
}
}

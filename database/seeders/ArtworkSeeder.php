<?php

namespace Database\Seeders;

use App\Models\Artwork;
use App\Support\ArtworkMapper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class ArtworkSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/raw-artworks.json');

        if (!file_exists($path)) {
            throw new RuntimeException("Missing dataset: {$path}");
        }

        $items = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $rows = array_map(fn (array $item) => ArtworkMapper::map($item), $items);

        foreach (array_chunk($rows, 100) as $chunk) {
            Artwork::upsert($chunk, ['id']);
        }

        Cache::forget('browse.v1');
        Cache::forget('filter-options.v1');

    }
}
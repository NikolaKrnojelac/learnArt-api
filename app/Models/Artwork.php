<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    public $incrementing = false;

    protected $fillable = [
    'id', 'title', 'artist', 'artist_bio', 'date_display', 'year',
    'medium', 'artwork_type', 'dimensions', 'culture', 'region',
    'department', 'description', 'did_you_know', 'credit_line',
    'source_url', 'image_url', 'aspect_ratio', 'shuffle_rank',
];

    protected $casts = [
        'year' => 'integer',
        'aspect_ratio' => 'float',
    ];

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('artwork_type', $type) : $query;
    }

    public function scopeInRegions(Builder $query, array $regions): Builder
    {
        return $regions !== [] ? $query->whereIn('region', $regions) : $query;
    }

    public function scopeBetweenYears(Builder $query, ?int $from, ?int $to): Builder
    {
        if ($from !== null) {
            $query->where('year', '>=', $from);
        }

        if ($to !== null) {
            $query->where('year', '<=', $to);
        }

        return $query;
    }

    public function scopeByArtist(Builder $query, ?string $artist): Builder
    {
        return $artist ? $query->where('artist', $artist) : $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $tokens = preg_split('/\s+/', trim((string) $term), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($tokens as $token) {
            
            if (mb_strlen($token) > 3 && str_ends_with($token, 's')) {
                $token = mb_substr($token, 0, -1);
            }

            $like = '%' . addcslashes($token, '%_\\') . '%';

            $query->where(function (Builder $q) use ($like) {
                foreach (['title', 'artist', 'medium', 'artwork_type', 'culture', 'date_display'] as $column) {
                    $q->orWhere($column, 'like', $like);
                }
            });
        }

        return $query;
    }
}
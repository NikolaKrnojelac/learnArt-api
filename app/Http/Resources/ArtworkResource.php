<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtworkResource extends JsonResource
{
    public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'artist' => $this->artist,
        'artistBio' => $this->artist_bio,
        'dateDisplay' => $this->date_display,
        'year' => $this->year,
        'medium' => $this->medium,
        'artworkType' => $this->artwork_type,
        'dimensions' => $this->dimensions,
        'culture' => $this->culture,
        'department' => $this->department,
        'description' => $this->description,
        'didYouKnow' => $this->did_you_know,
        'creditLine' => $this->credit_line,
        'sourceUrl' => $this->source_url,
        'imageUrl' => $this->image_url,
        'aspectRatio' => $this->aspect_ratio,
    ];
}
}
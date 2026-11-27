<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArtworkSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'artist' => $this->artist,
            'dateDisplay' => $this->date_display,
            'year' => $this->year,
            'medium' => $this->medium,
            'artworkType' => $this->artwork_type,
            'culture' => $this->culture,
            'imageUrl' => $this->image_url,
            'aspectRatio' => $this->aspect_ratio,
        ];
    }
}
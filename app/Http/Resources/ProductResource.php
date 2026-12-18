<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'name'          => $this->name,
            'description'   => $this->description,
            'quantity'      => $this->quantity,
            'price_now'     => $this->price_now,
            'category'      => new CategoryResource($this->whenLoaded('category')), //whenloaded
            'reviews'       => ReviewResource::collection($this->whenLoaded('reviews')),
            'thumbnail'     => $this->getFirstMediaUrl('thumbnail'),
            'gallery'       => $this->getMedia('gallery')->map(fn($media) => [
                'id'  => $media->id,
                'url' => $media->getUrl(),
            ])
            // 'gallery'       => MediaResource::collection($this->whenLoaded('media')),

        ];
    }
}

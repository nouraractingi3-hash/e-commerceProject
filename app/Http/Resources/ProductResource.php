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
            'id'            => $this->id,
            'name'          => $this->name,
            'description'   => $this->description,
            'quantity'      => $this->quantity,
            'price_now'     => $this->price_now,
            'category'      => new CategoryResource($this->whenLoaded('category')),
            'reviews'       => ReviewResource::collection($this->whenLoaded('reviews')),
            'thumbnail'     => $this->getFirstMediaUrl('thumbnail'),
            'gallery'       => MediaResource::collection($this->whenLoaded('media')),



            //good but not best practice because it will load all media and then map it to get the url, which is not efficient
            // 'gallery'       => $this->getMedia('gallery')->map(fn($media) => [
            //     'id'  => $media->id,
            //     'url' => $media->getUrl(),
            // ])

        ];
    }
}

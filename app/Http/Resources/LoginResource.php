<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user' => [
                'id' => $this['user']->id,
                'name'  => $this['user']->name,
                'email' => $this['user']->email,
            ],
            // 'user' => UserResource::collection($this->whenLoaded('user')) ,
            'token' => $this['token'],
        ];
    }
}

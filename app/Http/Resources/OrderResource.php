<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'user'            => UserResource::make($this->whenLoaded('user')),
            'coupon_id'       => $this->coupon_id,
            'coupon_code'     => $this->coupon_code,
            'subtotal'        => $this->subtotal,
            'discount_amount' => $this->discount_amount,
            'total'           => $this->total,
            'status'          => $this->status,
        ];
    }
}

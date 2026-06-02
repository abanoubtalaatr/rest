<?php

namespace App\Http\Resources;

use App\Models\RestaurantSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin RestaurantSetting */
class RestaurantResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'address' => $this->address,
            'phones' => $this->phones ?? [],
            'social_links' => $this->social_links ?? [],
        ];
    }
}

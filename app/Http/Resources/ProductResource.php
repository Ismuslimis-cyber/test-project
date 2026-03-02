<?php
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'id_group' => $this->id_group,
            'price' => $this->price ? $this->price->price : 0,
            'price_formatted' => number_format($this->price ? (float)$this->price->price : 0, 2, '.', ' ') . ' руб.',
        ];
    }
}

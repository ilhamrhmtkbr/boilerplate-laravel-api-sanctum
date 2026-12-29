<?php

declare(strict_types=1);

namespace App\Presentation\Http\Resources\Inventory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read \App\Domain\Inventory\ProductCategory\Entities\ProductCategory $resource */
final class ProductCategoryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id(),
            'name' => $this->resource->name(),
            'created_at' => $this->resource->createdAt()?->format(DATE_ATOM),
            'updated_at' => $this->resource->updatedAt()?->format(DATE_ATOM),
        ];
    }
}

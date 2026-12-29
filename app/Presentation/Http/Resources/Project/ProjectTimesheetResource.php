<?php

declare(strict_types=1);

namespace App\Presentation\Http\Resources\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read \App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet $resource */
final class ProjectTimesheetResource extends JsonResource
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

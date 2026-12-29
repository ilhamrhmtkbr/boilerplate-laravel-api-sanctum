<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\PerformanceReview\Persistence;

use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;

/** Satu-satunya tempat yang memetakan kolom tabel performance_reviews ke Domain Entity. */
final class PerformanceReviewMapper
{
    public static function toEntity(PerformanceReviewModel $record): PerformanceReview
    {
        return PerformanceReview::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(PerformanceReview $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}

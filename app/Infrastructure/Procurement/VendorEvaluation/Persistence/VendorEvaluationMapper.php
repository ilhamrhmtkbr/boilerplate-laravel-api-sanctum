<?php

declare(strict_types=1);

namespace App\Infrastructure\Procurement\VendorEvaluation\Persistence;

use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;

/** Satu-satunya tempat yang memetakan kolom tabel vendor_evaluations ke Domain Entity. */
final class VendorEvaluationMapper
{
    public static function toEntity(VendorEvaluationModel $record): VendorEvaluation
    {
        return VendorEvaluation::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(VendorEvaluation $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Infrastructure\HRM\Position\Persistence;

use App\Domain\HRM\Position\Entities\Position;
use App\Infrastructure\HRM\Position\Models\PositionModel;

/** Satu-satunya tempat yang memetakan kolom tabel positions ke Domain Entity. */
final class PositionMapper
{
    public static function toEntity(PositionModel $record): Position
    {
        return Position::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Position $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}

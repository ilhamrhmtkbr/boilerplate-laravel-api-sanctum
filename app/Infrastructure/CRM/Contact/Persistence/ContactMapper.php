<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Contact\Persistence;

use App\Domain\CRM\Contact\Entities\Contact;
use App\Infrastructure\CRM\Contact\Models\ContactModel;

/** Satu-satunya tempat yang memetakan kolom tabel contacts ke Domain Entity. */
final class ContactMapper
{
    public static function toEntity(ContactModel $record): Contact
    {
        return Contact::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(Contact $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}

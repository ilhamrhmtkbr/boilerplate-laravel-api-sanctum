<?php

declare(strict_types=1);

namespace App\Infrastructure\CRM\Contact\Persistence;

use App\Domain\CRM\Contact\Entities\Contact;
use App\Domain\CRM\Contact\Exceptions\ContactNotFoundException;
use App\Domain\CRM\Contact\Repositories\ContactRepositoryInterface;
use App\Infrastructure\CRM\Contact\Models\ContactModel;

class EloquentContactRepository implements ContactRepositoryInterface
{
    public function findById(int $id): ?Contact
    {
        $record = ContactModel::query()->find($id);

        return $record === null ? null : ContactMapper::toEntity($record);
    }

    public function findOrFail(int $id): Contact
    {
        return $this->findById($id) ?? throw ContactNotFoundException::withId($id);
    }

    public function save(Contact $entity): Contact
    {
        $record = $entity->id() === null
            ? new ContactModel
            : ContactModel::query()->find($entity->id())
                ?? throw ContactNotFoundException::withId($entity->id());

        $record->fill(ContactMapper::toAttributes($entity))->save();

        return ContactMapper::toEntity($record->refresh());
    }

    public function delete(Contact $entity): void
    {
        if ($entity->id() !== null) {
            ContactModel::query()->find($entity->id())?->delete();
        }
    }
}

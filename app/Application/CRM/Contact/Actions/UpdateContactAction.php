<?php

declare(strict_types=1);

namespace App\Application\CRM\Contact\Actions;

use App\Application\CRM\Contact\DTOs\ContactData;
use App\Domain\CRM\Contact\Entities\Contact;
use App\Domain\CRM\Contact\Repositories\ContactRepositoryInterface;
use App\Domain\CRM\Contact\Services\ContactDomainService;

class UpdateContactAction
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository,
        private readonly ContactDomainService $service,
    ) {}

    public function handle(int $id, ContactData $data): Contact
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}

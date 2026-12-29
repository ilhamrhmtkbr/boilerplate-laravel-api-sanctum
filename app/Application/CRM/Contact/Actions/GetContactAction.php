<?php

declare(strict_types=1);

namespace App\Application\CRM\Contact\Actions;

use App\Domain\CRM\Contact\Entities\Contact;
use App\Domain\CRM\Contact\Repositories\ContactRepositoryInterface;

class GetContactAction
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Contact
    {
        return $this->repository->findOrFail($id);
    }
}

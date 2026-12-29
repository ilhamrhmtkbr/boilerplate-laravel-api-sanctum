<?php

declare(strict_types=1);

namespace App\Application\CRM\Contact\Actions;

use App\Application\CRM\Contact\Contracts\ContactQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListContactAction
{
    public function __construct(
        private readonly ContactQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\CRM\Contact\Entities\Contact> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}

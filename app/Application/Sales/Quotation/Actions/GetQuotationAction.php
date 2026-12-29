<?php

declare(strict_types=1);

namespace App\Application\Sales\Quotation\Actions;

use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Domain\Sales\Quotation\Repositories\QuotationRepositoryInterface;

class GetQuotationAction
{
    public function __construct(
        private readonly QuotationRepositoryInterface $repository,
    ) {}

    public function handle(int $id): Quotation
    {
        return $this->repository->findOrFail($id);
    }
}

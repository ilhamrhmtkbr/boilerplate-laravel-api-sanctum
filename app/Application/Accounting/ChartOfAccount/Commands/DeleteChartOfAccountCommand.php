<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

final class DeleteChartOfAccountCommand
{
    public function __construct(
        public readonly int $id,
    ) {}
}

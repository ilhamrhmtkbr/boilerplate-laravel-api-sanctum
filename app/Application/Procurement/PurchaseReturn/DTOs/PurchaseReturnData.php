<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\DTOs;

/**
 * Data masukan Purchase Return yang sudah lolos validasi HTTP.
 * null berarti field tidak dikirim (dipakai untuk update sebagian).
 */
final class PurchaseReturnData
{
    public function __construct(
        public readonly ?string $name = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: isset($data['name']) ? (string) $data['name'] : null,
        );
    }
}

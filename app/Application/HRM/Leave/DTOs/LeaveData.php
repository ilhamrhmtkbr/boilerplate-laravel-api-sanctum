<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\DTOs;

/**
 * Data masukan Leave yang sudah lolos validasi HTTP.
 * null berarti field tidak dikirim (dipakai untuk update sebagian).
 */
final class LeaveData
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

<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\DTOs;

/**
 * Data masukan Asset Maintenance yang sudah lolos validasi HTTP.
 * null berarti field tidak dikirim (dipakai untuk update sebagian).
 */
final class AssetMaintenanceData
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

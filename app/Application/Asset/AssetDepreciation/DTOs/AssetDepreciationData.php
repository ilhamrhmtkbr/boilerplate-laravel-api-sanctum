<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\DTOs;

/**
 * Data masukan Asset Depreciation yang sudah lolos validasi HTTP.
 * null berarti field tidak dikirim (dipakai untuk update sebagian).
 */
final class AssetDepreciationData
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

<?php

namespace Opotopo\SellerApi\Sync;

use DateTimeImmutable;

final class ItemState
{
    public const REMARKS = ['unknownBrand', 'unknownAttributes', 'unsupportedModel3dUrl', 'packageGitSource'];

    /**
     * @param  ?array<string, mixed>  $remarks
     */
    public function __construct(
        public readonly string $key,
        public readonly string $sku,
        public readonly ?string $advertisementId,
        public readonly ?string $fingerprint,
        public readonly ?string $error,
        public readonly ?array $errorDetails,
        public readonly ?DateTimeImmutable $syncedAt,
        public readonly ?string $errorText = null,
        public readonly ?array $remarks = null,
    ) {}
}

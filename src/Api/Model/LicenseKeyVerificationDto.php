<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $status
 * @property-read string $advertisementId
 * @property-read int $advertisementNumber
 * @property-read string $variantId
 * @property-read string|null $variantName
 * @property-read \DateTimeImmutable|null $expiresAt
 */
final class LicenseKeyVerificationDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'expiresAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     status: string,
     *     advertisementId: string,
     *     advertisementNumber: int,
     *     variantId: string,
     *     variantName?: string,
     *     expiresAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

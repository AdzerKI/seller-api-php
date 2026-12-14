<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read bool $downloadAvailable
 * @property-read \DateTimeImmutable|null $downloadExpiresAt
 * @property-read \DateTimeImmutable|null $revokedAt
 * @property-read bool $files
 * @property-read int $userDownloads
 * @property-read int|null $allowedDownloads
 * @property-read bool $limitExceeded
 */
final class FulfillmentItemIssuanceDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'downloadExpiresAt' => \DateTimeImmutable::class,
        'revokedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     downloadAvailable: bool,
     *     downloadExpiresAt?: string,
     *     revokedAt?: string,
     *     files: bool,
     *     userDownloads: int,
     *     allowedDownloads?: int,
     *     limitExceeded: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

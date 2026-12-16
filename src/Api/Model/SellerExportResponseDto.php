<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $status
 * @property-read string|null $downloadUrl
 * @property-read string|null $failureReasonCode
 * @property-read \DateTimeImmutable $createdAt
 */
final class SellerExportResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     status: string,
     *     downloadUrl?: string,
     *     failureReasonCode?: string,
     *     createdAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

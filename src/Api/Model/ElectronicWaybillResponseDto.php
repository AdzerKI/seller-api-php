<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $provider
 * @property-read string $link
 * @property-read string|null $stage
 * @property-read \DateTimeImmutable|null $stageAt
 */
final class ElectronicWaybillResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'stageAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     provider: string,
     *     link: string,
     *     stage?: string,
     *     stageAt?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

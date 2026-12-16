<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $side
 * @property-read string $fullName
 * @property-read string|null $position
 * @property-read \DateTimeImmutable $signedAt
 */
final class Signature extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'signedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     side: string,
     *     fullName: string,
     *     position?: string,
     *     signedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

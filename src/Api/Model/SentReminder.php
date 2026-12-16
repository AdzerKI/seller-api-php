<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $stage
 * @property-read \DateTimeImmutable $dueOn
 * @property-read \DateTimeImmutable $sentAt
 */
final class SentReminder extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'dueOn' => \DateTimeImmutable::class,
        'sentAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     stage: string,
     *     dueOn: string,
     *     sentAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

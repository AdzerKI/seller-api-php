<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $userId
 * @property-read string|null $organizationId
 * @property-read string|null $displayName
 * @property-read string|null $avatarUrl
 * @property-read \DateTimeImmutable|null $lastSeenAt
 * @property-read bool $deleted
 */
final class ChatCounterpartyDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'lastSeenAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     userId?: string,
     *     organizationId?: string,
     *     displayName?: string,
     *     avatarUrl?: string,
     *     lastSeenAt?: string,
     *     deleted: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

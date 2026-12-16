<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $chatId
 * @property-read string|null $userId
 * @property-read string|null $displayName
 * @property-read string|null $avatarUrl
 * @property-read \DateTimeImmutable|null $lastSeenAt
 * @property-read string|null $role
 * @property-read bool|null $isCreator
 * @property-read \DateTimeImmutable|null $joinedAt
 * @property-read \DateTimeImmutable|null $leftAt
 * @property-read bool|null $blocked
 */
final class ChatMemberResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'lastSeenAt' => \DateTimeImmutable::class,
        'joinedAt' => \DateTimeImmutable::class,
        'leftAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     chatId?: string,
     *     userId?: string,
     *     displayName?: string,
     *     avatarUrl?: string,
     *     lastSeenAt?: string,
     *     role?: string,
     *     isCreator?: bool,
     *     joinedAt?: string,
     *     leftAt?: string,
     *     blocked?: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

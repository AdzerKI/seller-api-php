<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $advertisementId
 * @property-read string|null $advertisementTitle
 * @property-read int|null $advertisementNumber
 * @property-read string $senderId
 * @property-read string|null $senderOrganizationId
 * @property-read string|null $senderName
 * @property-read string|null $receiverId
 * @property-read string|null $authorName
 * @property-read string $partyRole
 * @property-read string $chatId
 * @property-read int|null $seats
 * @property-read string $status
 * @property-read \DateTimeImmutable|null $viewedAt
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 */
final class InquiryResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'viewedAt' => \DateTimeImmutable::class,
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     advertisementId: string,
     *     advertisementTitle?: string,
     *     advertisementNumber?: int,
     *     senderId: string,
     *     senderOrganizationId?: string,
     *     senderName?: string,
     *     receiverId?: string,
     *     authorName?: string,
     *     partyRole: string,
     *     chatId: string,
     *     seats?: int,
     *     status: string,
     *     viewedAt?: string,
     *     createdAt: string,
     *     updatedAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

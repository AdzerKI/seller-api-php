<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $chatType
 * @property-read string|null $name
 * @property-read list<\Opotopo\SellerApi\Api\Model\ChatMemberResponseDto>|null $members
 * @property-read \Opotopo\SellerApi\Api\Model\ChatCounterpartyDto|null $counterparty
 * @property-read string|null $blocking
 * @property-read bool $blockable
 * @property-read \Opotopo\SellerApi\Api\Model\MessageResponseDto|null $lastMessage
 * @property-read int $unreadCount
 * @property-read string|null $status
 * @property-read string|null $organizationId
 * @property-read string|null $advertisementId
 * @property-read string|null $advertisementTitle
 * @property-read list<string>|null $channelAttachmentTypes
 * @property-read bool $channelServiceReply
 * @property-read bool $sellerResponseLate
 * @property-read bool $pinned
 * @property-read bool $pinnable
 * @property-read bool $removable
 * @property-read bool $notifiable
 */
final class ChatResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'members' => [\Opotopo\SellerApi\Api\Model\ChatMemberResponseDto::class],
        'counterparty' => \Opotopo\SellerApi\Api\Model\ChatCounterpartyDto::class,
        'lastMessage' => \Opotopo\SellerApi\Api\Model\MessageResponseDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     chatType?: string,
     *     name?: string,
     *     members?: list<\Opotopo\SellerApi\Api\Model\ChatMemberResponseDto>,
     *     counterparty?: \Opotopo\SellerApi\Api\Model\ChatCounterpartyDto,
     *     blocking?: string,
     *     blockable: bool,
     *     lastMessage?: \Opotopo\SellerApi\Api\Model\MessageResponseDto,
     *     unreadCount: int,
     *     status?: string,
     *     organizationId?: string,
     *     advertisementId?: string,
     *     advertisementTitle?: string,
     *     channelAttachmentTypes?: list<string>,
     *     channelServiceReply: bool,
     *     sellerResponseLate: bool,
     *     pinned: bool,
     *     pinnable: bool,
     *     removable: bool,
     *     notifiable: bool,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read \DateTimeImmutable $createdAt
 * @property-read \DateTimeImmutable $updatedAt
 * @property-read string|null $chatId
 * @property-read string|null $senderId
 * @property-read string|null $senderOrganizationId
 * @property-read string|null $senderName
 * @property-read string|null $senderAvatarUrl
 * @property-read string|null $messageType
 * @property-read string|null $content
 * @property-read string|null $fileId
 * @property-read \Opotopo\SellerApi\Api\Model\FileDto|null $file
 * @property-read string|null $replyToMessageId
 * @property-read string|null $replyToContent
 * @property-read list<\Opotopo\SellerApi\Api\Model\VerifiedContactDto>|null $contacts
 * @property-read string|null $inquiryId
 * @property-read string|null $proposalId
 * @property-read \DateTimeImmutable|null $sentAt
 * @property-read \DateTimeImmutable|null $editedAt
 * @property-read \DateTimeImmutable|null $editableUntil
 * @property-read \DateTimeImmutable|null $deletableUntil
 * @property-read bool $anonymized
 * @property-read bool $read
 * @property-read string|null $clientMessageId
 * @property-read string|null $automation
 * @property-read string|null $channelSubject
 * @property-read list<string> $channelRecipients
 */
final class MessageResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'createdAt' => \DateTimeImmutable::class,
        'updatedAt' => \DateTimeImmutable::class,
        'file' => \Opotopo\SellerApi\Api\Model\FileDto::class,
        'contacts' => [\Opotopo\SellerApi\Api\Model\VerifiedContactDto::class],
        'sentAt' => \DateTimeImmutable::class,
        'editedAt' => \DateTimeImmutable::class,
        'editableUntil' => \DateTimeImmutable::class,
        'deletableUntil' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     createdAt: string,
     *     updatedAt: string,
     *     chatId?: string,
     *     senderId?: string,
     *     senderOrganizationId?: string,
     *     senderName?: string,
     *     senderAvatarUrl?: string,
     *     messageType?: string,
     *     content?: string,
     *     fileId?: string,
     *     file?: \Opotopo\SellerApi\Api\Model\FileDto,
     *     replyToMessageId?: string,
     *     replyToContent?: string,
     *     contacts?: list<\Opotopo\SellerApi\Api\Model\VerifiedContactDto>,
     *     inquiryId?: string,
     *     proposalId?: string,
     *     sentAt?: string,
     *     editedAt?: string,
     *     editableUntil?: string,
     *     deletableUntil?: string,
     *     anonymized: bool,
     *     read: bool,
     *     clientMessageId?: string,
     *     automation?: string,
     *     channelSubject?: string,
     *     channelRecipients: list<string>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

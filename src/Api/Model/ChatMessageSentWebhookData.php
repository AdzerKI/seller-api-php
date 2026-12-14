<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $messageId
 * @property-read string $chatId
 * @property-read string $messageType
 * @property-read \DateTimeImmutable $sentAt
 */
final class ChatMessageSentWebhookData extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'sentAt' => \DateTimeImmutable::class,
    ];

    /**
     * @param  array{
     *     messageId: string,
     *     chatId: string,
     *     messageType: string,
     *     sentAt: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

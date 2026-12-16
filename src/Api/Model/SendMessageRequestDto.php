<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $messageType
 * @property-read string|null $content
 * @property-read string|null $fileId
 * @property-read string|null $replyToMessageId
 * @property-read list<string>|null $contactChannels
 * @property-read string|null $clientMessageId
 */
final class SendMessageRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     messageType: string,
     *     content?: string|null,
     *     fileId?: string|null,
     *     replyToMessageId?: string|null,
     *     contactChannels?: list<string>|null,
     *     clientMessageId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

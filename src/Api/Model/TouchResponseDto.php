<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $id
 * @property-read string $kind
 * @property-read string|null $leadId
 * @property-read string|null $leadSubject
 * @property-read string|null $counterpartyId
 * @property-read string|null $counterpartyName
 * @property-read string|null $authorUserId
 * @property-read string|null $authorName
 * @property-read \DateTimeImmutable $occurredAt
 * @property-read string|null $state
 * @property-read string|null $outcome
 * @property-read string|null $stageId
 * @property-read string|null $stageName
 * @property-read string|null $managerUserId
 * @property-read string|null $managerName
 * @property-read string|null $calendarEventId
 * @property-read string|null $text
 * @property-read string|null $ruleName
 * @property-read string|null $ruleAction
 * @property-read string|null $ruleFailure
 * @property-read \Opotopo\SellerApi\Api\Model\ChannelCallResponseDto|null $call
 * @property-read string|null $chatId
 * @property-read int|null $rating
 */
final class TouchResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'occurredAt' => \DateTimeImmutable::class,
        'call' => \Opotopo\SellerApi\Api\Model\ChannelCallResponseDto::class,
    ];

    /**
     * @param  array{
     *     id: string,
     *     kind: string,
     *     leadId?: string,
     *     leadSubject?: string,
     *     counterpartyId?: string,
     *     counterpartyName?: string,
     *     authorUserId?: string,
     *     authorName?: string,
     *     occurredAt: string,
     *     state?: string,
     *     outcome?: string,
     *     stageId?: string,
     *     stageName?: string,
     *     managerUserId?: string,
     *     managerName?: string,
     *     calendarEventId?: string,
     *     text?: string,
     *     ruleName?: string,
     *     ruleAction?: string,
     *     ruleFailure?: string,
     *     call?: \Opotopo\SellerApi\Api\Model\ChannelCallResponseDto,
     *     chatId?: string,
     *     rating?: int,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

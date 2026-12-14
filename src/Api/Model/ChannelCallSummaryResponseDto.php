<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $text
 * @property-read list<string> $agreements
 * @property-read string|null $nextContact
 * @property-read list<\Opotopo\SellerApi\Api\Model\ScriptMark> $script
 * @property-read \Opotopo\SellerApi\Api\Model\Proposal|null $proposal
 */
final class ChannelCallSummaryResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'script' => [\Opotopo\SellerApi\Api\Model\ScriptMark::class],
        'proposal' => \Opotopo\SellerApi\Api\Model\Proposal::class,
    ];

    /**
     * @param  array{
     *     text: string,
     *     agreements: list<string>,
     *     nextContact?: string,
     *     script: list<\Opotopo\SellerApi\Api\Model\ScriptMark>,
     *     proposal?: \Opotopo\SellerApi\Api\Model\Proposal,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

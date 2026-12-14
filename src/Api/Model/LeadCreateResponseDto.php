<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \Opotopo\SellerApi\Api\Model\LeadResponseDto $lead
 * @property-read string|null $similarLeadId
 */
final class LeadCreateResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'lead' => \Opotopo\SellerApi\Api\Model\LeadResponseDto::class,
    ];

    /**
     * @param  array{
     *     lead: \Opotopo\SellerApi\Api\Model\LeadResponseDto,
     *     similarLeadId?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $action
 * @property-read string|null $cancellationReason Причина отмены
 * @property-read \Opotopo\SellerApi\Api\Model\FulfillmentReturnRequestDto|null $returnRequest Заявка возврата, обязательна действию RETURN
 * @property-read \Opotopo\SellerApi\Api\Model\SandboxDisputeDto|null $dispute Спор, обязателен действию DISPUTE
 */
final class SandboxOrderActionRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'returnRequest' => \Opotopo\SellerApi\Api\Model\FulfillmentReturnRequestDto::class,
        'dispute' => \Opotopo\SellerApi\Api\Model\SandboxDisputeDto::class,
    ];

    /**
     * @param  array{
     *     action: string,
     *     cancellationReason?: string|null,
     *     returnRequest?: \Opotopo\SellerApi\Api\Model\FulfillmentReturnRequestDto|null,
     *     dispute?: \Opotopo\SellerApi\Api\Model\SandboxDisputeDto|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

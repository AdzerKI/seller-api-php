<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $advertisementId
 * @property-read string|null $variantId
 * @property-read float|null $quantity
 * @property-read \Opotopo\SellerApi\Api\Model\SandboxReceivingDto|null $receiving Способ получения товара; цифровой выдаче не нужен
 * @property-read string|null $buyerData Данные покупателя варианта, который их запрашивает
 */
final class SandboxOrderRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'receiving' => \Opotopo\SellerApi\Api\Model\SandboxReceivingDto::class,
    ];

    /**
     * @param  array{
     *     advertisementId: string,
     *     variantId?: string|null,
     *     quantity?: float|null,
     *     receiving?: \Opotopo\SellerApi\Api\Model\SandboxReceivingDto|null,
     *     buyerData?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

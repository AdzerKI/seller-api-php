<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $orderId
 * @property-read string $status
 * @property-read list<string> $lineIds Строки заказа: их несёт заявка возврата
 * @property-read string|null $fulfillmentId Подзаказ продавца, без него — цифровая выдача сразу после оплаты
 * @property-read string|null $fulfillmentStatus
 * @property-read string|null $pickupCode Код, который покупатель называет при выдаче самовывоза
 */
final class SandboxOrderResponseDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     orderId: string,
     *     status: string,
     *     lineIds: list<string>,
     *     fulfillmentId?: string,
     *     fulfillmentStatus?: string,
     *     pickupCode?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $binId
 * @property-read string|null $targetBinId
 * @property-read float $quantity
 */
final class LineBinRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     binId?: string|null,
     *     targetBinId?: string|null,
     *     quantity: float,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

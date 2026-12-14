<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $kind
 * @property-read string $text
 * @property-read string|null $calendarEventId
 */
final class TouchRequestDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     kind: string,
     *     text: string,
     *     calendarEventId?: string|null,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

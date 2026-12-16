<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read bool $off
 * @property-read list<\Opotopo\SellerApi\Api\Model\SentReminder> $sent
 */
final class InvoiceRemindersDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'sent' => [\Opotopo\SellerApi\Api\Model\SentReminder::class],
    ];

    /**
     * @param  array{
     *     off: bool,
     *     sent: list<\Opotopo\SellerApi\Api\Model\SentReminder>,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

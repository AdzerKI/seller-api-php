<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read \DateTimeImmutable|null $transferDate
 * @property-read string|null $basis
 * @property-read string|null $consignor
 * @property-read string|null $consignee
 * @property-read \Opotopo\SellerApi\Api\Model\B2bWaybillDetails|null $waybill
 * @property-read string|null $paymentTerms
 */
final class B2bDocumentDetails extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
        'transferDate' => \DateTimeImmutable::class,
        'waybill' => \Opotopo\SellerApi\Api\Model\B2bWaybillDetails::class,
    ];

    /**
     * @param  array{
     *     transferDate?: string,
     *     basis?: string,
     *     consignor?: string,
     *     consignee?: string,
     *     waybill?: \Opotopo\SellerApi\Api\Model\B2bWaybillDetails,
     *     paymentTerms?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

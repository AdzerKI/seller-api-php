<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string $entityGuid
 * @property-read string $siteGuid
 * @property-read string $siteName
 */
final class VeterinaryRecipientDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     entityGuid: string,
     *     siteGuid: string,
     *     siteName: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

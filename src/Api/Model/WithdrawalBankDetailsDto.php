<?php

namespace Opotopo\SellerApi\Api\Model;

/**
 * @property-read string|null $bankName
 * @property-read string|null $bik
 * @property-read string|null $accountNumber
 * @property-read string|null $corrAccount
 * @property-read string|null $recipient
 * @property-read string|null $inn
 */
final class WithdrawalBankDetailsDto extends \Opotopo\SellerApi\ApiModel
{
    protected const TYPES = [
    ];

    /**
     * @param  array{
     *     bankName?: string,
     *     bik?: string,
     *     accountNumber?: string,
     *     corrAccount?: string,
     *     recipient?: string,
     *     inn?: string,
     * }  $data
     */
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }
}

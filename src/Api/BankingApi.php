<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class BankingApi
{
    public const WITHDRAWAL_GET_SELLER_WITHDRAWALS = '/rest/v1/banking/seller/withdrawals';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Заявки продавца на вывод средств за период
     *
     * @param  string|null  $source
     * @param  \DateTimeInterface|null  $from
     * @param  \DateTimeInterface|null  $to
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function withdrawalGetSellerWithdrawals(
        ?string $source = null,
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoWithdrawalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoWithdrawalResponseDto($this->client->json(
            'GET',
            self::WITHDRAWAL_GET_SELLER_WITHDRAWALS,
            query: [
                'source' => $source,
                'from' => SellerApiClient::instant($from),
                'to' => SellerApiClient::instant($to),
                'page' => $page,
                'size' => $size,
            ],
        ));
    }
}

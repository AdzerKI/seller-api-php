<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class PaymentApi
{
    public const RECEIPT_GET_FULFILLMENT_RECEIPTS = '/rest/v1/payment/seller/fulfillments/{id}/receipts';

    public const WALLET_GET_SELLER_BALANCE = '/rest/v1/payment/seller/wallet/balance';

    public const WALLET_GET_SELLER_EARNINGS = '/rest/v1/payment/seller/wallet/earnings';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Кассовые чеки заказа продавца: оплата, закрывающий и возврат
     *
     * @param  string  $id
     * @return list<Model\SellerReceiptResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function receiptGetFulfillmentReceipts(
        string $id,
    ): array {
        return Model\SellerReceiptResponseDto::list($this->client->json(
            'GET',
            self::RECEIPT_GET_FULFILLMENT_RECEIPTS,
            path: ['id' => $id],
        ));
    }

    /**
     * Баланс кошелька продавца и остатки его источников
     *
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function walletGetSellerBalance(
    ): \Opotopo\SellerApi\Api\Model\WalletBalanceResponseDto {
        return new \Opotopo\SellerApi\Api\Model\WalletBalanceResponseDto($this->client->json(
            'GET',
            self::WALLET_GET_SELLER_BALANCE,
        ));
    }

    /**
     * Движения заработка продавца за период
     *
     * @param  \DateTimeInterface|null  $from
     * @param  \DateTimeInterface|null  $to
     * @param  string|null  $cursor
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function walletGetSellerEarnings(
        ?\DateTimeInterface $from = null,
        ?\DateTimeInterface $to = null,
        ?string $cursor = null,
    ): \Opotopo\SellerApi\Api\Model\CursorPageResponseDtoEarningsMovementResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CursorPageResponseDtoEarningsMovementResponseDto($this->client->json(
            'GET',
            self::WALLET_GET_SELLER_EARNINGS,
            query: [
                'from' => SellerApiClient::instant($from),
                'to' => SellerApiClient::instant($to),
                'cursor' => $cursor,
            ],
        ));
    }
}

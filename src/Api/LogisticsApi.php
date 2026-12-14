<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class LogisticsApi
{
    public const DOCUMENT = '/rest/v1/logistics/seller/shipments/{id}/document';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Ярлык либо накладная отправления заказа
     *
     * @param  string  $id
     * @param  string  $type
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function document(
        string $id,
        string $type,
    ): \Psr\Http\Message\StreamInterface {
        return $this->client->stream(
            'GET',
            self::DOCUMENT,
            path: ['id' => $id],
            query: [
                'type' => $type,
            ],
        );
    }
}

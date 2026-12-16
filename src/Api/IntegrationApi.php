<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class IntegrationApi
{
    public const UTM_ANSWER = '/rest/v1/integration/seller/utm/requests/{id}/answer';

    public const UTM_CLAIM = '/rest/v1/integration/seller/utm/requests/{id}/claim';

    public const UTM_REGISTER = '/rest/v1/integration/seller/utm/connectors/{fsrarId}';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Отдать ответ УТМ ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\UtmAnswerRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function utmAnswer(
        string $id,
        \Opotopo\SellerApi\Api\Model\UtmAnswerRequestDto $request,
    ): void {
        $this->client->json(
            'PUT',
            self::UTM_ANSWER,
            path: ['id' => $id],
            body: $request,
        );
    }

    /**
     * Взять запрос к УТМ ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\UtmClaimRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function utmClaim(
        string $id,
        \Opotopo\SellerApi\Api\Model\UtmClaimRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\UtmCallDto {
        return new \Opotopo\SellerApi\Api\Model\UtmCallDto($this->client->json(
            'PUT',
            self::UTM_CLAIM,
            path: ['id' => $id],
            body: $request,
        ));
    }

    /**
     * Зарегистрировать коннектор УТМ ключом Seller API
     *
     * @param  string  $fsrarId
     * @param  \Opotopo\SellerApi\Api\Model\UtmRegistrationRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function utmRegister(
        string $fsrarId,
        \Opotopo\SellerApi\Api\Model\UtmRegistrationRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\UtmRegistrationDto {
        return new \Opotopo\SellerApi\Api\Model\UtmRegistrationDto($this->client->json(
            'PUT',
            self::UTM_REGISTER,
            path: ['fsrarId' => $fsrarId],
            body: $request,
        ));
    }
}

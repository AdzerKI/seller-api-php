<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class IdentityApi
{
    public const WEBHOOK_CREATE_WEBHOOK = '/rest/v1/identity/seller/webhooks';

    public const WEBHOOK_DELETE_WEBHOOK = '/rest/v1/identity/seller/webhooks/{id}';

    public const WEBHOOK_GET_WEBHOOK_SECRET = '/rest/v1/identity/seller/webhooks/{id}/secret';

    public const WEBHOOK_GET_WEBHOOKS = '/rest/v1/identity/seller/webhooks';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Завести адрес уведомлений о выбранных событиях
     *
     * @param  \Opotopo\SellerApi\Api\Model\ApiKeyWebhookCreateRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function webhookCreateWebhook(
        \Opotopo\SellerApi\Api\Model\ApiKeyWebhookCreateRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\ApiKeyWebhookResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ApiKeyWebhookResponseDto($this->client->json(
            'POST',
            self::WEBHOOK_CREATE_WEBHOOK,
            body: $request,
        ));
    }

    /**
     * Снять адрес уведомлений
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function webhookDeleteWebhook(
        string $id,
    ): void {
        $this->client->json(
            'DELETE',
            self::WEBHOOK_DELETE_WEBHOOK,
            path: ['id' => $id],
        );
    }

    /**
     * Секрет подписи доставок адреса уведомлений
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function webhookGetWebhookSecret(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\ApiKeyWebhookSecretResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ApiKeyWebhookSecretResponseDto($this->client->json(
            'GET',
            self::WEBHOOK_GET_WEBHOOK_SECRET,
            path: ['id' => $id],
        ));
    }

    /**
     * Адреса уведомлений владельца ключа
     *
     * @return list<Model\ApiKeyWebhookResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function webhookGetWebhooks(
    ): array {
        return Model\ApiKeyWebhookResponseDto::list($this->client->json(
            'GET',
            self::WEBHOOK_GET_WEBHOOKS,
        ));
    }
}

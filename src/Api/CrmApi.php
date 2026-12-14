<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class CrmApi
{
    public const CRM_ADD_COUNTERPARTY = '/rest/v1/crm/seller/counterparties';

    public const CRM_ADD_LEAD_TOUCH = '/rest/v1/crm/seller/leads/{id}/touches';

    public const CRM_COUNTERPARTIES = '/rest/v1/crm/seller/counterparties';

    public const CRM_CREATE_LEAD = '/rest/v1/crm/seller/leads';

    public const CRM_LEAD = '/rest/v1/crm/seller/leads/{id}';

    public const CRM_LEADS = '/rest/v1/crm/seller/leads';

    public const CRM_UPDATE_COUNTERPARTY = '/rest/v1/crm/seller/counterparties/{id}';

    public const CRM_UPDATE_LEAD = '/rest/v1/crm/seller/leads/{id}';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Завести контрагента ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\CounterpartyCreateRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmAddCounterparty(
        \Opotopo\SellerApi\Api\Model\CounterpartyCreateRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\CounterpartyResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CounterpartyResponseDto($this->client->json(
            'POST',
            self::CRM_ADD_COUNTERPARTY,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Заметка сделки ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\TouchRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmAddLeadTouch(
        string $id,
        \Opotopo\SellerApi\Api\Model\TouchRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\TouchResponseDto {
        return new \Opotopo\SellerApi\Api\Model\TouchResponseDto($this->client->json(
            'POST',
            self::CRM_ADD_LEAD_TOUCH,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Контрагенты ключом Seller API
     *
     * @param  string|null  $inn
     * @param  string|null  $phone
     * @param  string|null  $email
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmCounterparties(
        ?string $inn = null,
        ?string $phone = null,
        ?string $email = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoCounterpartyResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoCounterpartyResponseDto($this->client->json(
            'GET',
            self::CRM_COUNTERPARTIES,
            query: [
                'inn' => $inn,
                'phone' => $phone,
                'email' => $email,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Завести сделку ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\LeadCreateRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmCreateLead(
        \Opotopo\SellerApi\Api\Model\LeadCreateRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\LeadCreateResponseDto {
        return new \Opotopo\SellerApi\Api\Model\LeadCreateResponseDto($this->client->json(
            'POST',
            self::CRM_CREATE_LEAD,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Сделка ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmLead(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\LeadResponseDto {
        return new \Opotopo\SellerApi\Api\Model\LeadResponseDto($this->client->json(
            'GET',
            self::CRM_LEAD,
            path: ['id' => $id],
        ));
    }

    /**
     * Сделки ключом Seller API
     *
     * @param  string|null  $pipelineId
     * @param  string|null  $stageId
     * @param  string|null  $managerUserId
     * @param  \DateTimeInterface|null  $createdFrom
     * @param  \DateTimeInterface|null  $createdBefore
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmLeads(
        ?string $pipelineId = null,
        ?string $stageId = null,
        ?string $managerUserId = null,
        ?\DateTimeInterface $createdFrom = null,
        ?\DateTimeInterface $createdBefore = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoLeadResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoLeadResponseDto($this->client->json(
            'GET',
            self::CRM_LEADS,
            query: [
                'pipelineId' => $pipelineId,
                'stageId' => $stageId,
                'managerUserId' => $managerUserId,
                'createdFrom' => SellerApiClient::instant($createdFrom),
                'createdBefore' => SellerApiClient::instant($createdBefore),
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Правка контрагента ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\CounterpartyUpdateRequestDtoPatch|null  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmUpdateCounterparty(
        string $id,
        ?\Opotopo\SellerApi\Api\Model\CounterpartyUpdateRequestDtoPatch $request = null,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\CounterpartyResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CounterpartyResponseDto($this->client->json(
            'PATCH',
            self::CRM_UPDATE_COUNTERPARTY,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Правка сделки ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\SellerLeadUpdateRequestDto|null  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function crmUpdateLead(
        string $id,
        ?\Opotopo\SellerApi\Api\Model\SellerLeadUpdateRequestDto $request = null,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\LeadResponseDto {
        return new \Opotopo\SellerApi\Api\Model\LeadResponseDto($this->client->json(
            'PATCH',
            self::CRM_UPDATE_LEAD,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}

<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class DocflowApi
{
    public const DOCUMENT_FULFILLMENT_DOCUMENTS = '/rest/v1/docflow/seller/fulfillments/{id}/documents';

    public const DOCUMENT_PDF = '/rest/v1/docflow/seller/documents/{id}/pdf';

    public const INCOMING_ANSWER_PRICE_REQUEST = '/rest/v1/docflow/seller/price-requests/{id}/answer';

    public const INCOMING_DECIDE_INCOMING_ORDER = '/rest/v1/docflow/seller/incoming-orders/{id}/decision';

    public const INCOMING_INVOICE_INCOMING_ORDER = '/rest/v1/docflow/seller/incoming-orders/{id}/invoice';

    public const INCOMING_ORDER = '/rest/v1/docflow/seller/incoming-orders/{id}';

    public const INCOMING_ORDERS = '/rest/v1/docflow/seller/incoming-orders';

    public const INCOMING_PRICE_REQUEST = '/rest/v1/docflow/seller/price-requests/{id}';

    public const INCOMING_PRICE_REQUESTS = '/rest/v1/docflow/seller/price-requests';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Закрывающие документы заказа продавца ключом Seller API
     *
     * @param  string  $id
     * @return list<Model\B2bDocumentResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function documentFulfillmentDocuments(
        string $id,
    ): array {
        return Model\B2bDocumentResponseDto::list($this->client->json(
            'GET',
            self::DOCUMENT_FULFILLMENT_DOCUMENTS,
            path: ['id' => $id],
        ));
    }

    /**
     * Печатная форма документа продавца ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function documentPdf(
        string $id,
    ): \Psr\Http\Message\StreamInterface {
        return $this->client->stream(
            'GET',
            self::DOCUMENT_PDF,
            path: ['id' => $id],
        );
    }

    /**
     * Ответить на запрос цен ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\ProposalUpdateRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingAnswerPriceRequest(
        string $id,
        \Opotopo\SellerApi\Api\Model\ProposalUpdateRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\CommercialProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CommercialProposalResponseDto($this->client->json(
            'POST',
            self::INCOMING_ANSWER_PRICE_REQUEST,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Подтвердить либо отклонить входящий заказ ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\SupplierOrderDecisionRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingDecideIncomingOrder(
        string $id,
        \Opotopo\SellerApi\Api\Model\SupplierOrderDecisionRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto($this->client->json(
            'POST',
            self::INCOMING_DECIDE_INCOMING_ORDER,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Выставить счёт по входящему заказу ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingInvoiceIncomingOrder(
        string $id,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto($this->client->json(
            'POST',
            self::INCOMING_INVOICE_INCOMING_ORDER,
            path: ['id' => $id],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Входящий заказ ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingOrder(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\B2bDocumentResponseDto($this->client->json(
            'GET',
            self::INCOMING_ORDER,
            path: ['id' => $id],
        ));
    }

    /**
     * Входящие заказы ключом Seller API
     *
     * @param  list<string>|null  $status
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingOrders(
        ?array $status = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoB2bDocumentResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoB2bDocumentResponseDto($this->client->json(
            'GET',
            self::INCOMING_ORDERS,
            query: [
                'status' => $status,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Входящий запрос цен ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingPriceRequest(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\CommercialProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CommercialProposalResponseDto($this->client->json(
            'GET',
            self::INCOMING_PRICE_REQUEST,
            path: ['id' => $id],
        ));
    }

    /**
     * Входящие запросы цен ключом Seller API
     *
     * @param  list<string>|null  $status
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function incomingPriceRequests(
        ?array $status = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoCommercialProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoCommercialProposalResponseDto($this->client->json(
            'GET',
            self::INCOMING_PRICE_REQUESTS,
            query: [
                'status' => $status,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }
}

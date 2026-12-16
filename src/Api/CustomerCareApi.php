<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class CustomerCareApi
{
    public const DISPUTE_ADD_SELLER_DISPUTE_EVIDENCE = '/rest/v1/customer-care/seller/disputes/{id}/evidence';

    public const DISPUTE_APPEAL_SELLER_DISPUTE = '/rest/v1/customer-care/seller/disputes/{id}/appeal';

    public const DISPUTE_GET_SELLER_DISPUTE = '/rest/v1/customer-care/seller/disputes/{id}';

    public const DISPUTE_GET_SELLER_DISPUTE_EVIDENCE = '/rest/v1/customer-care/seller/disputes/{id}/evidence';

    public const DISPUTE_GET_SELLER_DISPUTES = '/rest/v1/customer-care/seller/disputes';

    public const PUBLICATION_CREATE_PUBLICATION = '/rest/v1/customer-care/seller/publications';

    public const PUBLICATION_DELETE_PUBLICATION = '/rest/v1/customer-care/seller/publications/{id}';

    public const PUBLICATION_GET_PUBLICATIONS = '/rest/v1/customer-care/seller/publications';

    public const PUBLICATION_UPDATE_PUBLICATION = '/rest/v1/customer-care/seller/publications/{id}';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Приложить доказательство к спору: файл бакета ORDER_EVIDENCE
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\AddDisputeEvidenceRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function disputeAddSellerDisputeEvidence(
        string $id,
        \Opotopo\SellerApi\Api\Model\AddDisputeEvidenceRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\DisputeEvidenceResponseDto {
        return new \Opotopo\SellerApi\Api\Model\DisputeEvidenceResponseDto($this->client->json(
            'POST',
            self::DISPUTE_ADD_SELLER_DISPUTE_EVIDENCE,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Обжаловать решение по спору в срок обжалования
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\AppealDisputeRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function disputeAppealSellerDispute(
        string $id,
        \Opotopo\SellerApi\Api\Model\AppealDisputeRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\DisputeResponseDto {
        return new \Opotopo\SellerApi\Api\Model\DisputeResponseDto($this->client->json(
            'POST',
            self::DISPUTE_APPEAL_SELLER_DISPUTE,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Спор по заказу продавца с решением и сроком обжалования
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function disputeGetSellerDispute(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\DisputeResponseDto {
        return new \Opotopo\SellerApi\Api\Model\DisputeResponseDto($this->client->json(
            'GET',
            self::DISPUTE_GET_SELLER_DISPUTE,
            path: ['id' => $id],
        ));
    }

    /**
     * Доказательства спора по заказу продавца
     *
     * @param  string  $id
     * @return list<Model\DisputeEvidenceResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function disputeGetSellerDisputeEvidence(
        string $id,
    ): array {
        return Model\DisputeEvidenceResponseDto::list($this->client->json(
            'GET',
            self::DISPUTE_GET_SELLER_DISPUTE_EVIDENCE,
            path: ['id' => $id],
        ));
    }

    /**
     * Споры по заказам продавца статусами
     *
     * @param  list<string>|null  $status
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function disputeGetSellerDisputes(
        ?array $status = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoDisputeResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoDisputeResponseDto($this->client->json(
            'GET',
            self::DISPUTE_GET_SELLER_DISPUTES,
            query: [
                'status' => $status,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Завести публикацию черновиком либо отправить её статусом ACTIVE
     *
     * @param  \Opotopo\SellerApi\Api\Model\KbArticleRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function publicationCreatePublication(
        \Opotopo\SellerApi\Api\Model\KbArticleRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\KbArticleResponseDto {
        return new \Opotopo\SellerApi\Api\Model\KbArticleResponseDto($this->client->json(
            'POST',
            self::PUBLICATION_CREATE_PUBLICATION,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Удалить публикацию
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function publicationDeletePublication(
        string $id,
    ): void {
        $this->client->json(
            'DELETE',
            self::PUBLICATION_DELETE_PUBLICATION,
            path: ['id' => $id],
        );
    }

    /**
     * Публикации владельца ключа: отбор статусом и поиск по заголовку
     *
     * @param  string|null  $categoryId
     * @param  string|null  $status
     * @param  string|null  $visibility
     * @param  string|null  $query
     * @param  string|null  $sortBy
     * @param  bool|null  $verificationRequired
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function publicationGetPublications(
        ?string $categoryId = null,
        ?string $status = null,
        ?string $visibility = null,
        ?string $query = null,
        ?string $sortBy = null,
        ?bool $verificationRequired = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoKbArticleResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoKbArticleResponseDto($this->client->json(
            'GET',
            self::PUBLICATION_GET_PUBLICATIONS,
            query: [
                'categoryId' => $categoryId,
                'status' => $status,
                'visibility' => $visibility,
                'query' => $query,
                'sortBy' => $sortBy,
                'verificationRequired' => $verificationRequired,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Правка публикации; статус ARCHIVED снимает её с показа
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\KbArticleRequestDtoPatch|null  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function publicationUpdatePublication(
        string $id,
        ?\Opotopo\SellerApi\Api\Model\KbArticleRequestDtoPatch $request = null,
    ): \Opotopo\SellerApi\Api\Model\KbArticleResponseDto {
        return new \Opotopo\SellerApi\Api\Model\KbArticleResponseDto($this->client->json(
            'PATCH',
            self::PUBLICATION_UPDATE_PUBLICATION,
            path: ['id' => $id],
            body: $request,
        ));
    }
}

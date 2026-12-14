<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class CustomerCareApi
{
    public const PUBLICATION_CREATE_PUBLICATION = '/rest/v1/customer-care/seller/publications';

    public const PUBLICATION_DELETE_PUBLICATION = '/rest/v1/customer-care/seller/publications/{id}';

    public const PUBLICATION_GET_PUBLICATIONS = '/rest/v1/customer-care/seller/publications';

    public const PUBLICATION_UPDATE_PUBLICATION = '/rest/v1/customer-care/seller/publications/{id}';

    public function __construct(private readonly SellerApiClient $client) {}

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

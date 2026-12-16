<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class RatingApi
{
    public const REVIEW_GET_SELLER_REVIEWS = '/rest/v1/rating/seller/reviews';

    public const REVIEW_REPLY_TO_SELLER_REVIEW = '/rest/v1/rating/seller/reviews/{id}/reply';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Отзывы о продавце и его объявлениях
     *
     * @param  bool|null  $unanswered
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function reviewGetSellerReviews(
        ?bool $unanswered = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoReviewResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoReviewResponseDto($this->client->json(
            'GET',
            self::REVIEW_GET_SELLER_REVIEWS,
            query: [
                'unanswered' => $unanswered,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Ответить на отзыв
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\RespondToReviewRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function reviewReplyToSellerReview(
        string $id,
        \Opotopo\SellerApi\Api\Model\RespondToReviewRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\ReviewResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ReviewResponseDto($this->client->json(
            'POST',
            self::REVIEW_REPLY_TO_SELLER_REVIEW,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}

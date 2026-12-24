<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class DealApi
{
    public const INQUIRY_ACCEPT_SELLER_PROPOSAL = '/rest/v1/deal/seller/proposals/{proposalId}/accept';

    public const INQUIRY_CREATE_SELLER_INQUIRY_PROPOSAL = '/rest/v1/deal/seller/inquiries/{inquiryId}/proposals';

    public const INQUIRY_GET_SELLER_INQUIRIES = '/rest/v1/deal/seller/inquiries';

    public const INQUIRY_GET_SELLER_INQUIRY_PROPOSALS = '/rest/v1/deal/seller/inquiries/{inquiryId}/proposals';

    public const INQUIRY_REJECT_SELLER_PROPOSAL = '/rest/v1/deal/seller/proposals/{proposalId}/reject';

    public const INQUIRY_WITHDRAW_SELLER_PROPOSAL = '/rest/v1/deal/seller/proposals/{proposalId}/withdraw';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Принять предложение цены покупателя
     *
     * @param  string  $proposalId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inquiryAcceptSellerProposal(
        string $proposalId,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\ProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ProposalResponseDto($this->client->json(
            'POST',
            self::INQUIRY_ACCEPT_SELLER_PROPOSAL,
            path: ['proposalId' => $proposalId],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Предложить покупателю цену, в том числе встречную
     *
     * @param  string  $inquiryId
     * @param  \Opotopo\SellerApi\Api\Model\CreateProposalRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inquiryCreateSellerInquiryProposal(
        string $inquiryId,
        \Opotopo\SellerApi\Api\Model\CreateProposalRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\ProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ProposalResponseDto($this->client->json(
            'POST',
            self::INQUIRY_CREATE_SELLER_INQUIRY_PROPOSAL,
            path: ['inquiryId' => $inquiryId],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Отклики по объявлениям продавца
     *
     * @param  string|null  $advertisementId
     * @param  list<string>|null  $status
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inquiryGetSellerInquiries(
        ?string $advertisementId = null,
        ?array $status = null,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoInquiryResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoInquiryResponseDto($this->client->json(
            'GET',
            self::INQUIRY_GET_SELLER_INQUIRIES,
            query: [
                'advertisementId' => $advertisementId,
                'status' => $status,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Предложения цены по отклику
     *
     * @param  string  $inquiryId
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inquiryGetSellerInquiryProposals(
        string $inquiryId,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoProposalResponseDto($this->client->json(
            'GET',
            self::INQUIRY_GET_SELLER_INQUIRY_PROPOSALS,
            path: ['inquiryId' => $inquiryId],
            query: [
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Отклонить предложение цены покупателя
     *
     * @param  string  $proposalId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inquiryRejectSellerProposal(
        string $proposalId,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\ProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ProposalResponseDto($this->client->json(
            'POST',
            self::INQUIRY_REJECT_SELLER_PROPOSAL,
            path: ['proposalId' => $proposalId],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Отозвать условия исполнителя
     *
     * @param  string  $proposalId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function inquiryWithdrawSellerProposal(
        string $proposalId,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\ProposalResponseDto {
        return new \Opotopo\SellerApi\Api\Model\ProposalResponseDto($this->client->json(
            'POST',
            self::INQUIRY_WITHDRAW_SELLER_PROPOSAL,
            path: ['proposalId' => $proposalId],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}

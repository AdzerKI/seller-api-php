<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class FileApi
{
    public const FILE_COMPLETE_UPLOAD = '/rest/v1/file/seller/upload/complete';

    public const FILE_INITIATE_UPLOAD = '/rest/v1/file/seller/upload/initiate';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Завершение загрузки файла продавцом: scope цели файла
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerUploadCompleteRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fileCompleteUpload(
        \Opotopo\SellerApi\Api\Model\SellerUploadCompleteRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\FileResponseDto {
        return new \Opotopo\SellerApi\Api\Model\FileResponseDto($this->client->json(
            'POST',
            self::FILE_COMPLETE_UPLOAD,
            body: $request,
        ));
    }

    /**
     * Инициация загрузки файла продавцом: цель — галерея объявления с категорией (ADS_WRITE) либо бакет своего scope; ответ несёт адрес записи содержимого в хранилище
     *
     * @param  \Opotopo\SellerApi\Api\Model\SellerUploadInitiateRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function fileInitiateUpload(
        \Opotopo\SellerApi\Api\Model\SellerUploadInitiateRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\UploadInitiateResponseDto {
        return new \Opotopo\SellerApi\Api\Model\UploadInitiateResponseDto($this->client->json(
            'POST',
            self::FILE_INITIATE_UPLOAD,
            body: $request,
        ));
    }
}

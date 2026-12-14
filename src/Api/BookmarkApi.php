<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class BookmarkApi
{
    public const COLLECTION_MOVE_ITEMS = '/rest/v1/bookmark/seller/collection-items/move';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Поместить объявления и модели в коллекцию владельца ключа, без коллекции — снять их позиции
     *
     * @param  \Opotopo\SellerApi\Api\Model\MoveCollectionItemsRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function collectionMoveItems(
        \Opotopo\SellerApi\Api\Model\MoveCollectionItemsRequestDto $request,
    ): void {
        $this->client->json(
            'PUT',
            self::COLLECTION_MOVE_ITEMS,
            body: $request,
        );
    }
}

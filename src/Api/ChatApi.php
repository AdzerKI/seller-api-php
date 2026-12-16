<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class ChatApi
{
    public const CHAT_GET_SELLER_CHAT_MESSAGES = '/rest/v1/chat/seller/chats/{chatId}/messages';

    public const CHAT_GET_SELLER_CHATS = '/rest/v1/chat/seller/chats';

    public const CHAT_READ_SELLER_CHAT = '/rest/v1/chat/seller/chats/{chatId}/messages/read';

    public const CHAT_SEND_SELLER_CHAT_MESSAGE = '/rest/v1/chat/seller/chats/{chatId}/messages';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Сообщения переписки с покупателем
     *
     * @param  string  $chatId
     * @param  string|null  $cursor
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function chatGetSellerChatMessages(
        string $chatId,
        ?string $cursor = null,
    ): \Opotopo\SellerApi\Api\Model\CursorPageResponseDtoMessageResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CursorPageResponseDtoMessageResponseDto($this->client->json(
            'GET',
            self::CHAT_GET_SELLER_CHAT_MESSAGES,
            path: ['chatId' => $chatId],
            query: [
                'cursor' => $cursor,
            ],
        ));
    }

    /**
     * Переписки с покупателями по объявлениям продавца
     *
     * @param  string|null  $advertisementId
     * @param  bool|null  $unreadOnly
     * @param  string|null  $cursor
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function chatGetSellerChats(
        ?string $advertisementId = null,
        ?bool $unreadOnly = null,
        ?string $cursor = null,
    ): \Opotopo\SellerApi\Api\Model\CursorPageResponseDtoChatResponseDto {
        return new \Opotopo\SellerApi\Api\Model\CursorPageResponseDtoChatResponseDto($this->client->json(
            'GET',
            self::CHAT_GET_SELLER_CHATS,
            query: [
                'advertisementId' => $advertisementId,
                'unreadOnly' => $unreadOnly,
                'cursor' => $cursor,
            ],
        ));
    }

    /**
     * Отметить переписку с покупателем прочитанной
     *
     * @param  string  $chatId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function chatReadSellerChat(
        string $chatId,
    ): void {
        $this->client->json(
            'POST',
            self::CHAT_READ_SELLER_CHAT,
            path: ['chatId' => $chatId],
        );
    }

    /**
     * Ответить покупателю
     *
     * @param  string  $chatId
     * @param  \Opotopo\SellerApi\Api\Model\SendMessageRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function chatSendSellerChatMessage(
        string $chatId,
        \Opotopo\SellerApi\Api\Model\SendMessageRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\MessageResponseDto {
        return new \Opotopo\SellerApi\Api\Model\MessageResponseDto($this->client->json(
            'POST',
            self::CHAT_SEND_SELLER_CHAT_MESSAGE,
            path: ['chatId' => $chatId],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }
}

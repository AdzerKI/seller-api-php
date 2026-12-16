<?php

namespace Opotopo\SellerApi\Api;

use Opotopo\SellerApi\SellerApiClient;

final class TaskApi
{
    public const BOOKING_BOOK = '/rest/v1/task/seller/booking/bookings';

    public const BOOKING_BOOK_VISIT = '/rest/v1/task/seller/booking/bookings/visits';

    public const BOOKING_BOOKING = '/rest/v1/task/seller/booking/bookings/{id}';

    public const BOOKING_BOOKINGS = '/rest/v1/task/seller/booking/bookings';

    public const BOOKING_CANCEL = '/rest/v1/task/seller/booking/bookings/{id}/cancel';

    public const BOOKING_CANCEL_SESSION = '/rest/v1/task/seller/booking/sessions/{id}/cancel';

    public const BOOKING_CLOSE_DAYS = '/rest/v1/task/seller/booking/resources/{id}/closed-days';

    public const BOOKING_MOVE = '/rest/v1/task/seller/booking/bookings/{id}/move';

    public const BOOKING_MOVE_VISIT = '/rest/v1/task/seller/booking/bookings/{id}/visit-move';

    public const BOOKING_PASSES = '/rest/v1/task/seller/booking/passes';

    public const BOOKING_SELL_PASS = '/rest/v1/task/seller/booking/passes';

    public const BOOKING_SERIES = '/rest/v1/task/seller/booking/series';

    public const BOOKING_SERVICES = '/rest/v1/task/seller/booking/services';

    public const BOOKING_SESSIONS = '/rest/v1/task/seller/booking/sessions';

    public const BOOKING_SLOTS = '/rest/v1/task/seller/booking/slots';

    public const BOOKING_STAY_DAYS = '/rest/v1/task/seller/booking/stay-days';

    public const BOOKING_STAY_QUOTES = '/rest/v1/task/seller/booking/stay-quotes';

    public const BOOKING_VISIT_SLOTS = '/rest/v1/task/seller/booking/visit-slots';

    public function __construct(private readonly SellerApiClient $client) {}

    /**
     * Записать клиента ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\BookingManualRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingBook(
        \Opotopo\SellerApi\Api\Model\BookingManualRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BookingResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingResponseDto($this->client->json(
            'POST',
            self::BOOKING_BOOK,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Записать клиента визитом ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\BookingManualVisitRequestDto  $request
     * @return list<Model\BookingResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingBookVisit(
        \Opotopo\SellerApi\Api\Model\BookingManualVisitRequestDto $request,
        ?string $idempotencyKey = null,
    ): array {
        return Model\BookingResponseDto::list($this->client->json(
            'POST',
            self::BOOKING_BOOK_VISIT,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Запись владельца ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingBooking(
        string $id,
    ): \Opotopo\SellerApi\Api\Model\BookingResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingResponseDto($this->client->json(
            'GET',
            self::BOOKING_BOOKING,
            path: ['id' => $id],
        ));
    }

    /**
     * Записи клиента по телефону ключом Seller API
     *
     * @param  string  $phone
     * @param  \DateTimeInterface  $from
     * @param  \DateTimeInterface  $to
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingBookings(
        string $phone,
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoBookingResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoBookingResponseDto($this->client->json(
            'GET',
            self::BOOKING_BOOKINGS,
            query: [
                'phone' => $phone,
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Отклонить запись ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingCancel(
        string $id,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BookingResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingResponseDto($this->client->json(
            'POST',
            self::BOOKING_CANCEL,
            path: ['id' => $id],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Отменить занятие ключом Seller API
     *
     * @param  string  $id
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingCancelSession(
        string $id,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BookingSessionResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingSessionResponseDto($this->client->json(
            'POST',
            self::BOOKING_CANCEL_SESSION,
            path: ['id' => $id],
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Закрыть либо открыть даты объекта аренды ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\BookingClosedDaysRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingCloseDays(
        string $id,
        \Opotopo\SellerApi\Api\Model\BookingClosedDaysRequestDto $request,
    ): void {
        $this->client->json(
            'PUT',
            self::BOOKING_CLOSE_DAYS,
            path: ['id' => $id],
            body: $request,
        );
    }

    /**
     * Перенести запись ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\BookingMoveRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingMove(
        string $id,
        \Opotopo\SellerApi\Api\Model\BookingMoveRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BookingResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingResponseDto($this->client->json(
            'POST',
            self::BOOKING_MOVE,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Перенести визит ключом Seller API
     *
     * @param  string  $id
     * @param  \Opotopo\SellerApi\Api\Model\BookingVisitMoveRequestDto  $request
     * @return list<Model\BookingResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingMoveVisit(
        string $id,
        \Opotopo\SellerApi\Api\Model\BookingVisitMoveRequestDto $request,
        ?string $idempotencyKey = null,
    ): array {
        return Model\BookingResponseDto::list($this->client->json(
            'POST',
            self::BOOKING_MOVE_VISIT,
            path: ['id' => $id],
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Абонементы клиента по телефону ключом Seller API
     *
     * @param  string  $phone
     * @param  int|null  $page
     * @param  int|null  $size
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingPasses(
        string $phone,
        ?int $page = null,
        ?int $size = null,
    ): \Opotopo\SellerApi\Api\Model\PageResponseDtoBookingPassResponseDto {
        return new \Opotopo\SellerApi\Api\Model\PageResponseDtoBookingPassResponseDto($this->client->json(
            'GET',
            self::BOOKING_PASSES,
            query: [
                'phone' => $phone,
                'page' => $page,
                'size' => $size,
            ],
        ));
    }

    /**
     * Продать абонемент на месте ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\BookingPassSaleRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingSellPass(
        \Opotopo\SellerApi\Api\Model\BookingPassSaleRequestDto $request,
        ?string $idempotencyKey = null,
    ): \Opotopo\SellerApi\Api\Model\BookingPassResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingPassResponseDto($this->client->json(
            'POST',
            self::BOOKING_SELL_PASS,
            body: $request,
            idempotencyKey: $idempotencyKey ?? SellerApiClient::idempotencyKey(),
        ));
    }

    /**
     * Расписания групп ключом Seller API
     *
     * @return list<Model\BookingSessionSeriesResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingSeries(
    ): array {
        return Model\BookingSessionSeriesResponseDto::list($this->client->json(
            'GET',
            self::BOOKING_SERIES,
        ));
    }

    /**
     * Услуги записи ключом Seller API
     *
     * @return list<Model\BookingDeskServiceResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingServices(
    ): array {
        return Model\BookingDeskServiceResponseDto::list($this->client->json(
            'GET',
            self::BOOKING_SERVICES,
        ));
    }

    /**
     * Занятия групп с остатком мест ключом Seller API
     *
     * @param  \DateTimeInterface  $from
     * @param  \DateTimeInterface  $to
     * @return list<Model\BookingSessionResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingSessions(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
    ): array {
        return Model\BookingSessionResponseDto::list($this->client->json(
            'GET',
            self::BOOKING_SESSIONS,
            query: [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
            ],
        ));
    }

    /**
     * Свободные окна услуги за период ключом Seller API
     *
     * @param  string  $advertisementId
     * @param  \DateTimeInterface  $from
     * @param  \DateTimeInterface  $to
     * @param  string|null  $variantId
     * @param  string|null  $resourceId
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingSlots(
        string $advertisementId,
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $variantId = null,
        ?string $resourceId = null,
    ): \Opotopo\SellerApi\Api\Model\BookingDaySlotsResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingDaySlotsResponseDto($this->client->json(
            'GET',
            self::BOOKING_SLOTS,
            query: [
                'advertisementId' => $advertisementId,
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
                'variantId' => $variantId,
                'resourceId' => $resourceId,
            ],
        ));
    }

    /**
     * Дни объектов аренды за период ключом Seller API
     *
     * @param  string  $advertisementId
     * @param  \DateTimeInterface  $from
     * @param  \DateTimeInterface  $to
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingStayDays(
        string $advertisementId,
        \DateTimeInterface $from,
        \DateTimeInterface $to,
    ): \Opotopo\SellerApi\Api\Model\BookingDeskStayDaysResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingDeskStayDaysResponseDto($this->client->json(
            'GET',
            self::BOOKING_STAY_DAYS,
            query: [
                'advertisementId' => $advertisementId,
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
            ],
        ));
    }

    /**
     * Доступность и итог аренды за срок ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\BookingStayQuotesRequestDto  $request
     * @return list<Model\BookingStayQuoteResponseDto>
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingStayQuotes(
        \Opotopo\SellerApi\Api\Model\BookingStayQuotesRequestDto $request,
    ): array {
        return Model\BookingStayQuoteResponseDto::list($this->client->json(
            'POST',
            self::BOOKING_STAY_QUOTES,
            body: $request,
        ));
    }

    /**
     * Свободные окна визита услуг за период ключом Seller API
     *
     * @param  \Opotopo\SellerApi\Api\Model\BookingVisitPeriodRequestDto  $request
     *
     * @throws \Opotopo\SellerApi\ApiException
     * @throws \Psr\Http\Client\ClientExceptionInterface
     */
    public function bookingVisitSlots(
        \Opotopo\SellerApi\Api\Model\BookingVisitPeriodRequestDto $request,
    ): \Opotopo\SellerApi\Api\Model\BookingVisitSlotsResponseDto {
        return new \Opotopo\SellerApi\Api\Model\BookingVisitSlotsResponseDto($this->client->json(
            'POST',
            self::BOOKING_VISIT_SLOTS,
            body: $request,
        ));
    }
}

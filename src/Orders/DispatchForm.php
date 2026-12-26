<?php

namespace Opotopo\SellerApi\Orders;

use Opotopo\SellerApi\Api\Model\DeliveryDocumentType;
use Opotopo\SellerApi\Api\Model\DispatchFulfillmentRequestDto;
use Opotopo\SellerApi\Api\Model\FulfillmentMethod;
use Opotopo\SellerApi\Api\Model\FulfillmentResponseDto;
use Opotopo\SellerApi\Catalog\Parcel;
use Opotopo\SellerApi\JsonNumber;

final class DispatchForm
{
    public const OWN_DELIVERY = FulfillmentMethod::COURIER;

    public const PICKUP = FulfillmentMethod::SELLER_PICKUP;

    public const CARRIER = [FulfillmentMethod::CARRIER_DELIVERY, FulfillmentMethod::CARRIER_POINT];

    public const DOCUMENTS = [DeliveryDocumentType::LABEL, DeliveryDocumentType::WAYBILL];

    public const TRACKING = ['carrierName', 'trackingNumber', 'trackingUrl'];

    public const DROP_OFF_POINT = 'dropOffPointId';

    public const COURIER_DATE = 'courierDate';

    public const COURIER_FROM = 'from';

    public const COURIER_TO = 'to';

    public const COURIER_HOURS = [self::COURIER_FROM, self::COURIER_TO];

    public const COURIER_DAYS = 'courierDays';

    public const SIZES = ['weight', 'length', 'width', 'height'];

    public const LINES = 'lines';

    /**
     * @param  array<string, mixed>  $fields
     * @param  list<array<string, mixed>>  $places
     * @param  callable(float): float  $grams
     * @param  callable(float): float  $centimeters
     *
     * @throws InvalidPlace
     * @throws MissingTrackingNumber
     */
    public static function request(
        FulfillmentResponseDto $fulfillment,
        array $fields,
        array $places,
        callable $grams,
        callable $centimeters,
    ): DispatchFulfillmentRequestDto {
        return new DispatchFulfillmentRequestDto(match (true) {
            $fulfillment->method === self::OWN_DELIVERY => self::tracking($fulfillment, $fields),
            in_array($fulfillment->method, self::CARRIER, true) => array_filter(
                self::handover($fields) + ['places' => self::places($fulfillment, $places, $grams, $centimeters)],
            ),
            default => [],
        });
    }

    /**
     * @return array<string, mixed>
     */
    private static function handover(array $fields): array
    {
        $point = self::texts($fields, [self::DROP_OFF_POINT]);
        $date = self::texts($fields, [self::COURIER_DATE])[self::COURIER_DATE] ?? null;
        if ($point !== [] || $date === null) {
            return $point;
        }

        return ['courierWindow' => ['date' => $date] + self::texts((array) ($fields[self::COURIER_DAYS][$date] ?? []), self::COURIER_HOURS)];
    }

    /**
     * @return array<string, string>
     */
    private static function tracking(FulfillmentResponseDto $fulfillment, array $fields): array
    {
        $tracking = self::texts($fields, self::TRACKING);
        if ($fulfillment->trackingRequired && ! isset($tracking['trackingNumber'])) {
            throw new MissingTrackingNumber;
        }

        return $tracking;
    }

    /**
     * @param  list<string>  $names
     * @return array<string, string>
     */
    private static function texts(array $fields, array $names): array
    {
        $texts = [];
        foreach ($names as $name) {
            $value = trim((string) ($fields[$name] ?? ''));
            if ($value !== '') {
                $texts[$name] = $value;
            }
        }

        return $texts;
    }

    private static function places(FulfillmentResponseDto $fulfillment, array $places, callable $grams, callable $centimeters): array
    {
        $lines = array_flip(array_column($fulfillment['items'], 'id'));
        $requested = [];
        foreach (array_values($places) as $index => $place) {
            $quantities = array_filter(
                array_map(JsonNumber::of(...), array_intersect_key((array) ($place[self::LINES] ?? []), $lines)),
                static fn (int|float|null $quantity) => $quantity > 0,
            );
            $sizes = array_map(static fn (string $size) => trim((string) ($place[$size] ?? '')), self::SIZES);
            if ($quantities === [] && implode('', $sizes) === '') {
                continue;
            }
            [$weight, $length, $width, $height] = array_map(static fn (string $size) => is_numeric($size) ? (float) $size : 0.0, $sizes);
            $parcel = Parcel::of($grams($weight), $centimeters($length), $centimeters($width), $centimeters($height));
            if ($parcel === null) {
                throw new InvalidPlace($index + 1);
            }
            $requested[] = [
                'parcel' => $parcel,
                'lines' => array_map(
                    static fn (string|int $lineId, int|float $quantity) => ['lineId' => (string) $lineId, 'quantity' => $quantity],
                    array_keys($quantities),
                    $quantities,
                ),
            ];
        }

        return $requested;
    }
}

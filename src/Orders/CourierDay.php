<?php

namespace Opotopo\SellerApi\Orders;

use Opotopo\SellerApi\Api\Model\CourierDayResponseDto;

final class CourierDay
{
    private const HOUR_LENGTH = 2;

    /**
     * @param  array<string, list<string>>  $hours
     * @param  array<string, string>  $proposed
     */
    private function __construct(
        public readonly string $date,
        public readonly array $hours,
        public readonly array $proposed,
    ) {}

    // OTO-CLI-0179
    public static function of(CourierDayResponseDto $offered): self
    {
        $day = $offered['day'];
        $opens = self::hour($day['from']);
        $closes = self::hour($day['to']);

        return new self(
            $day['date'],
            [
                DispatchForm::COURIER_FROM => self::times($opens, $closes - $day['minHours']),
                DispatchForm::COURIER_TO => self::times($opens + $day['minHours'], $closes),
            ],
            array_map(
                static fn (string $time) => self::time(self::hour($time)),
                array_intersect_key($offered['proposed'], array_flip(DispatchForm::COURIER_HOURS)),
            ),
        );
    }

    /**
     * @return list<string>
     */
    private static function times(int $first, int $last): array
    {
        return array_map(self::time(...), range($first, $last));
    }

    private static function hour(string $time): int
    {
        return (int) substr($time, 0, self::HOUR_LENGTH);
    }

    private static function time(int $hour): string
    {
        return sprintf('%02d:00', $hour);
    }
}

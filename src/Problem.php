<?php

namespace Opotopo\SellerApi;

use Throwable;

final class Problem
{
    private const SEPARATOR = '; ';

    private const DETAILS_SEPARATOR = ' — ';

    public static function message(Throwable $failure, array $details = []): string
    {
        $problem = $failure instanceof ApiException ? $failure->problem() : [];
        $reasons = is_array($problem['errors'] ?? null) ? array_unique(array_filter($problem['errors'], 'is_string')) : [];

        return self::detailed(
            implode(self::SEPARATOR, $reasons) ?: $problem['detail'] ?? $problem['title'] ?? $failure->getMessage(),
            (is_array($problem['details'] ?? null) ? $problem['details'] : []) + $details,
        );
    }

    public static function reason(string $error, ?string $text, ?array $details): string
    {
        return $text ?? self::detailed($error, $details ?? []);
    }

    public static function detailed(string $reason, array $details): string
    {
        return implode(self::DETAILS_SEPARATOR, array_filter([$reason, self::details($details)]));
    }

    public static function details(array $details): string
    {
        return implode(self::SEPARATOR, array_map(
            fn ($key, $value) => $key.': '.(is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
            array_keys($details),
            $details,
        ));
    }
}

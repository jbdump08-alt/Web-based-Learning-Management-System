<?php

namespace App\Support;

class InputSanitizer
{
    private const EXCLUDED_FIELDS = [
        '_token',
        'password',
        'password_confirmation',
    ];

    public static function clean(array $input): array
    {
        return self::sanitize($input);
    }

    private static function sanitize(mixed $value, ?string $key = null): mixed
    {
        if (in_array($key, self::EXCLUDED_FIELDS, true)) {
            return $value;
        }

        if (is_array($value)) {
            $sanitized = [];
            foreach ($value as $itemKey => $item) {
                $sanitized[$itemKey] = self::sanitize($item, (string) $itemKey);
            }

            return $sanitized;
        }

        return is_string($value) ? trim(strip_tags($value)) : $value;
    }
}

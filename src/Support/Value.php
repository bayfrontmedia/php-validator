<?php

namespace Bayfront\Validator\Support;

use Stringable;

/**
 * Value conversion helpers used by the included rules.
 *
 * @internal
 */
final class Value
{

    /**
     * Convert a value to a string, if it can be converted
     * without a warning or error.
     *
     * Scalars, NULL and Stringable objects are converted as strval() would.
     * Any other value (array, object, resource) returns NULL.
     *
     * @param mixed $value
     * @return string|null
     */
    public static function toString(mixed $value): ?string
    {

        if (is_string($value)) {
            return $value;
        }

        if (is_scalar($value) || $value === null || $value instanceof Stringable) {
            return strval($value);
        }

        return null;

    }

    /**
     * Convert a value to a float, if it can be converted
     * without a warning or error.
     *
     * Scalars and NULL are converted as floatval() would.
     * Any other value (array, object, resource) returns NULL.
     *
     * @param mixed $value
     * @return float|null
     */
    public static function toFloat(mixed $value): ?float
    {

        if (is_scalar($value) || $value === null) {
            return floatval($value);
        }

        return null;

    }

    /**
     * Convert a value to an integer, if it can be converted
     * without a warning or error.
     *
     * Scalars and NULL are converted as intval() would.
     * Any other value (array, object, resource) returns 0.
     *
     * @param mixed $value
     * @return int
     */
    public static function toInt(mixed $value): int
    {

        if (is_scalar($value) || $value === null) {
            return intval($value);
        }

        return 0;

    }

    /**
     * Get the length of a string in characters.
     *
     * Valid UTF-8 strings are counted by character.
     * Other strings are counted by byte.
     *
     * @param string $value
     * @return int
     */
    public static function length(string $value): int
    {

        $length = preg_match_all('/./su', $value);

        if ($length === false) { // Invalid UTF-8
            return strlen($value);
        }

        return $length;

    }

}

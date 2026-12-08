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
     * Convert a rule parameter to a string, the same as strval()
     * without the warning for arrays ("Array").
     *
     * Objects which are not Stringable return NULL.
     *
     * @param mixed $param
     * @return string|null
     */
    public static function paramToString(mixed $param): ?string
    {

        if (is_array($param)) {
            return 'Array';
        }

        return self::toString($param);

    }

    /**
     * Convert a rule parameter to a float, the same as floatval()
     * without the warning for objects.
     *
     * @param mixed $param
     * @return float
     */
    public static function paramToFloat(mixed $param): float
    {

        if (is_array($param)) {
            return $param === [] ? 0.0 : 1.0;
        }

        if (is_object($param)) {
            return 1.0;
        }

        if (is_scalar($param) || $param === null || is_resource($param)) {
            return floatval($param);
        }

        return 0.0; // Closed resource

    }

    /**
     * Convert a rule parameter to an integer, the same as intval()
     * without the warning for objects.
     *
     * @param mixed $param
     * @return int
     */
    public static function paramToInt(mixed $param): int
    {

        if (is_array($param)) {
            return $param === [] ? 0 : 1;
        }

        if (is_object($param)) {
            return 1;
        }

        if (is_scalar($param) || $param === null || is_resource($param)) {
            return intval($param);
        }

        return 0; // Closed resource

    }

}

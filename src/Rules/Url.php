<?php /** @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection */

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string validates as a URL.
 *
 * Optionally, the URL scheme must be one of the given schemes (case-insensitive).
 */
class Url extends Rule
{

    private ?string $value;
    /** @var list<string>|null */
    private ?array $schemes;

    /**
     * @param mixed $value (string)
     * @param mixed ...$schemes (string, or a single array of strings: Allowed schemes, such as http and https. Any scheme is allowed if none are given)
     */
    public function __construct(mixed $value, mixed ...$schemes)
    {

        $this->value = Value::toString($value);
        $this->schemes = self::toStrings($schemes);

        $this->setMessage('The value must be a URL');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        if ($this->value === null || $this->schemes === null
            || filter_var($this->value, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        if ($this->schemes === []) {
            return true;
        }

        $scheme = parse_url($this->value, PHP_URL_SCHEME);

        return is_string($scheme) && in_array(strtolower($scheme), array_map('strtolower', $this->schemes), true);
    }

    /**
     * Normalize variadic arguments, which may also be given as a single array.
     *
     * @param array<mixed> $args
     * @return list<string>|null (Null if any value cannot be converted to a string)
     */
    private static function toStrings(array $args): ?array
    {

        $args = array_values($args);

        if (count($args) === 1 && is_array($args[0])) {
            $args = array_values($args[0]);
        }

        $strings = [];

        foreach ($args as $arg) {

            $string = Value::toString($arg);

            if ($string === null) {
                return null;
            }

            $strings[] = $string;

        }

        return $strings;

    }

}

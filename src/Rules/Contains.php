<?php /** @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection */

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string value contains case-sensitive needle(s).
 */
class Contains extends Rule
{

    private ?string $value;
    /** @var list<string>|null */
    private ?array $needles;

    /**
     * @param mixed $value (string)
     * @param mixed ...$needles (string, or a single array of strings)
     */
    public function __construct(mixed $value, mixed ...$needles)
    {

        $this->value = Value::toString($value);
        $this->needles = self::toStrings($needles);

        $this->setMessage('The value does not contain a required needle');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        if ($this->value === null || $this->needles === null) {
            return false;
        }

        foreach ($this->needles as $needle) {

            if (!str_contains($this->value, $needle)) {
                return false;
            }

        }

        return true;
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

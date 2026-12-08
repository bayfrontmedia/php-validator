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
    /** @var array<mixed> */
    private array $needles;

    /**
     * @param mixed $value (string)
     * @param mixed $needles (array)
     */
    public function __construct(mixed $value, mixed $needles)
    {

        $this->value = Value::toString($value);
        $this->needles = (array)$needles;

        $this->setMessage('The value does not contain a required needle');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {

        if ($this->value === null) {
            return false;
        }

        foreach ($this->needles as $needle) {

            $needle = Value::paramToString($needle);

            if ($needle === null || !str_contains($this->value, $needle)) {
                return false;
            }

        }

        return true;

    }

}

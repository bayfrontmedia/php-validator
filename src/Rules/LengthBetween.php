<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string length is between min and max length.
 */
class LengthBetween extends Rule
{

    private ?string $value;
    private int $min;
    private int $max;

    /**
     * @param mixed $value (string)
     * @param mixed $min (int)
     * @param mixed $max (int)
     */
    public function __construct(mixed $value, mixed $min, mixed $max)
    {

        $this->value = Value::toString($value);
        $this->min = Value::paramToInt($min);
        $this->max = Value::paramToInt($max);

        $this->setMessage('The value must have a length between ' . $this->min . '-' . $this->max);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        if ($this->value === null) {
            return false;
        }

        $length = strlen($this->value);

        return $length >= $this->min && $length <= $this->max;
    }

}

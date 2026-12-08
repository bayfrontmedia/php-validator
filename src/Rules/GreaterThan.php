<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if value is greater than a given number.
 */
class GreaterThan extends Rule
{

    private ?float $value;
    private ?float $compare;

    /**
     * @param mixed $value (float)
     * @param mixed $compare (float)
     */
    public function __construct(mixed $value, mixed $compare)
    {

        $this->value = Value::toFloat($value);
        $this->compare = Value::toFloat($compare);

        $this->setMessage('The value must be greater than ' . $this->compare);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && $this->compare !== null && $this->value > $this->compare;
    }

}

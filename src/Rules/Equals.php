<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if values are equal.
 *
 * Numeric values are compared as numbers.
 * Other values are compared as case-sensitive strings.
 */
class Equals extends Rule
{

    private mixed $value;
    private mixed $compare;

    /**
     * @param mixed $value (float|string)
     * @param mixed $compare (float|string)
     */
    public function __construct(mixed $value, mixed $compare)
    {

        $this->value = $value;
        $this->compare = $compare;

        $this->setMessage('The values do not equal');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        if (is_numeric($this->value) && is_numeric($this->compare)) {
            return floatval($this->value) == floatval($this->compare);
        }

        $value = Value::toString($this->value);

        return $value !== null && $value === Value::toString($this->compare);
    }

}

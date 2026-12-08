<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if value is between given min and max values.
 */
class Between extends Rule
{

    private ?float $value;
    private ?float $min;
    private ?float $max;

    /**
     * @param mixed $value (float)
     * @param mixed $min (float)
     * @param mixed $max (float)
     */
    public function __construct(mixed $value, mixed $min, mixed $max)
    {

        $this->value = Value::toFloat($value);
        $this->min = Value::toFloat($min);
        $this->max = Value::toFloat($max);

        $this->setMessage('The value must be between ' . $this->min . ' and ' . $this->max);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && $this->min !== null && $this->max !== null
            && $this->value >= $this->min && $this->value <= $this->max;
    }

}

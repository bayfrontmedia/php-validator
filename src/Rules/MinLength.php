<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string length is greater than or equal to a given length.
 * Length is counted in characters for valid UTF-8 strings, otherwise in bytes.
 */
class MinLength extends Rule
{

    private ?string $value;
    private int $length;

    /**
     * @param mixed $value (string)
     * @param mixed $length (int)
     */
    public function __construct(mixed $value, mixed $length)
    {

        $this->value = Value::toString($value);
        $this->length = Value::toInt($length);

        $this->setMessage('The value must have a minimum length of ' . $this->length);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && Value::length($this->value) >= $this->length;
    }

}

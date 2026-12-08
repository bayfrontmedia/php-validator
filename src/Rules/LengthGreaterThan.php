<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if value length is greater than a given length.
 * Length is counted in characters for valid UTF-8 strings, otherwise in bytes.
 */
class LengthGreaterThan extends Rule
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

        $this->setMessage('The value must have a length greater than ' . $this->length);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && Value::length($this->value) > $this->length;
    }

}

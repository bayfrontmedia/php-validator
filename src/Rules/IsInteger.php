<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;

/**
 * Value is an integer.
 */
class IsInteger extends Rule
{

    private mixed $value;

    /**
     * @param mixed $value
     */
    public function __construct(mixed $value)
    {
        $this->value = $value;
        $this->setMessage('The value must be an integer');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return is_int($this->value);
    }

}
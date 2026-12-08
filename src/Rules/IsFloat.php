<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;

/**
 * Value is a float.
 */
class IsFloat extends Rule
{

    private mixed $value;

    /**
     * @param mixed $value
     */
    public function __construct(mixed $value)
    {
        $this->value = $value;
        $this->setMessage('The value must be a float');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return is_float($this->value);
    }

}
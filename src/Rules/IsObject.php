<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;

/**
 * Value is an object.
 */
class IsObject extends Rule
{

    private mixed $value;

    /**
     * @param mixed $value
     */
    public function __construct(mixed $value)
    {
        $this->value = $value;
        $this->setMessage('The value must be an object');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return is_object($this->value);
    }

}
<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;

/**
 * Value is an empty string.
 */
class IsEmpty extends Rule
{

    private mixed $value;

    /**
     * @param mixed $value
     */
    public function __construct(mixed $value)
    {
        $this->value = $value;
        $this->setMessage('The value must be empty');
    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return empty($this->value);
    }

}
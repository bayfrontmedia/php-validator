<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;

/**
 * Value is null.
 */
class IsNull extends Rule
{

    private mixed $value;

    /**
     * @param mixed $value
     */
    public function __construct(mixed $value)
    {
        $this->value = $value;
        $this->setMessage('The value must be NULL');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return is_null($this->value);
    }

}
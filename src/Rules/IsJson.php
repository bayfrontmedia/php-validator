<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;

/**
 * Value is a JSON string.
 */
class IsJson extends Rule
{

    private mixed $value;

    /**
     * @param mixed $value
     */
    public function __construct(mixed $value)
    {

        $this->value = $value;
        $this->setMessage('The value must be a JSON string');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        if (!is_string($this->value)) {
            return false;
        }

        if (function_exists('json_validate')) { // PHP 8.3+
            return json_validate($this->value);
        }

        json_decode($this->value);

        return json_last_error() === JSON_ERROR_NONE;
    }

}

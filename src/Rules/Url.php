<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string validates as a URL.
 */
class Url extends Rule
{

    private ?string $value;

    /**
     * @param mixed $value (string)
     */
    public function __construct(mixed $value)
    {

        $this->value = Value::toString($value);
        $this->setMessage('The value must be a URL');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && filter_var($this->value, FILTER_VALIDATE_URL) !== false;
    }

}

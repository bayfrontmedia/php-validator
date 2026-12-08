<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string is a valid UUIDv4 (case-insensitive).
 */
class Uuidv4 extends Rule
{

    private ?string $value;

    /**
     * @param mixed $value (string)
     */
    public function __construct(mixed $value)
    {

        $this->value = Value::toString($value);
        $this->setMessage('The value must be a valid UUIDv4');

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/Di', $this->value) === 1;
    }

}

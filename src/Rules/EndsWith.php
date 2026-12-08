<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string ends with a given needle.
 */
class EndsWith extends Rule
{

    private ?string $value;
    private ?string $needle;

    /**
     * @param mixed $value (string)
     * @param mixed $needle (string)
     */
    public function __construct(mixed $value, mixed $needle)
    {

        $this->value = Value::toString($value);
        $this->needle = Value::paramToString($needle);

        $this->setMessage('The value must end with: ' . $this->needle);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && $this->needle !== null && str_ends_with($this->value, $this->needle);
    }

}

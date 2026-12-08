<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;

/**
 * Checks if string begins with a given needle.
 */
class StartsWith extends Rule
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

        $this->setMessage('The value must start with: ' . $this->needle);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        return $this->value !== null && $this->needle !== null && str_starts_with($this->value, $this->needle);
    }

}

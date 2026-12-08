<?php

namespace Bayfront\Validator\Rules;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Support\Value;
use DateTime;

/**
 * Checks if string is a valid date according to a given format.
 * See: https://www.php.net/manual/en/datetime.format.php
 */
class Date extends Rule
{

    private ?string $value;
    private ?string $format;

    /**
     * @param mixed $value (string)
     * @param mixed $format (string: Any format accepted by DateTime::createFromFormat)
     */
    public function __construct(mixed $value, mixed $format = 'Y-m-d H:i:s')
    {

        $this->value = Value::toString($value);
        $this->format = Value::paramToString($format);

        $this->setMessage('The value must be of date type: ' . $this->format);

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {
        if ($this->value === null || $this->format === null) {
            return false;
        }

        $obj = DateTime::createFromFormat($this->format, $this->value);

        return $obj && $obj->format($this->format) == $this->value;
    }

}

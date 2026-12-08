<?php

namespace Bayfront\Validator\Support\Rules;

use Bayfront\Validator\Rules\Contains;

/**
 * Used by the Validator for the `contains` rule,
 * so that needles can be separated by a comma (`contains:a,b`).
 *
 * @internal
 */
final class ContainsNeedles extends Contains
{

    /**
     * @param mixed $value (string)
     * @param mixed ...$needles (string, or a single array of strings)
     */
    public function __construct(mixed $value, mixed ...$needles)
    {

        if (count($needles) === 1 && is_array(reset($needles))) {
            $needles = reset($needles);
        }

        parent::__construct($value, $needles);

    }

}

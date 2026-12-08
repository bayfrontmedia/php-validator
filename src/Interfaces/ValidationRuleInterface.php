<?php

namespace Bayfront\Validator\Interfaces;

interface ValidationRuleInterface
{

    /**
     * Set validation error message.
     *
     * @param string $message
     * @return ValidationRuleInterface
     */
    public function setMessage(string $message): ValidationRuleInterface;

    /**
     * Get validation error message.
     *
     * If a message has not been set, the default message for the rule will be used.
     *
     * @return string
     */
    public function getMessage(): string;

    /**
     * Is validation valid?
     *
     * @return bool
     */
    public function isValid(): bool;

}

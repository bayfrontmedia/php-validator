<?php

namespace Bayfront\Validator\Support\Rules;

use Bayfront\Validator\Rules\Url;
use Bayfront\Validator\Support\Value;

/**
 * Used by the Validator for the `url` rule,
 * so that allowed URL schemes can optionally be defined (`url:http,https`).
 *
 * Schemes are case-insensitive. Any scheme is allowed if none are given.
 *
 * @internal
 */
final class UrlSchemes extends Url
{

    private ?string $scheme;

    /** @var list<string>|null */
    private ?array $schemes = [];

    /**
     * @param mixed $value (string)
     * @param mixed ...$schemes (string, or a single array of strings)
     */
    public function __construct(mixed $value, mixed ...$schemes)
    {

        parent::__construct($value);

        $value = Value::toString($value);
        $scheme = $value === null ? null : parse_url($value, PHP_URL_SCHEME);
        $this->scheme = is_string($scheme) ? strtolower($scheme) : null;

        if (count($schemes) === 1 && is_array(reset($schemes))) {
            $schemes = reset($schemes);
        }

        foreach ($schemes as $allowed) {

            $allowed = Value::toString($allowed);

            if ($allowed === null) {
                $this->schemes = null;
                break;
            }

            $this->schemes[] = strtolower($allowed);

        }

    }

    /**
     * @inheritDoc
     */
    public function isValid(): bool
    {

        if (!parent::isValid() || $this->schemes === null) {
            return false;
        }

        return $this->schemes === [] || in_array($this->scheme, $this->schemes, true);

    }

}

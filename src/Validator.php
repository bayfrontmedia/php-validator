<?php /** @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection */

namespace Bayfront\Validator;

use Bayfront\ArrayHelpers\Arr;
use Bayfront\Validator\Interfaces\ValidationRuleInterface;
use Bayfront\Validator\Rules\Alpha;
use Bayfront\Validator\Rules\AlphaNumeric;
use Bayfront\Validator\Rules\Between;
use Bayfront\Validator\Rules\Date;
use Bayfront\Validator\Rules\Different;
use Bayfront\Validator\Rules\Email;
use Bayfront\Validator\Rules\EndsWith;
use Bayfront\Validator\Rules\Equals;
use Bayfront\Validator\Rules\GreaterThan;
use Bayfront\Validator\Rules\GreaterThanOrEqual;
use Bayfront\Validator\Rules\Ip;
use Bayfront\Validator\Rules\Ipv4;
use Bayfront\Validator\Rules\Ipv6;
use Bayfront\Validator\Rules\IsArray;
use Bayfront\Validator\Rules\IsBoolean;
use Bayfront\Validator\Rules\IsEmpty;
use Bayfront\Validator\Rules\IsFile;
use Bayfront\Validator\Rules\IsFloat;
use Bayfront\Validator\Rules\IsInteger;
use Bayfront\Validator\Rules\IsJson;
use Bayfront\Validator\Rules\IsNull;
use Bayfront\Validator\Rules\IsObject;
use Bayfront\Validator\Rules\IsString;
use Bayfront\Validator\Rules\LengthBetween;
use Bayfront\Validator\Rules\LengthEquals;
use Bayfront\Validator\Rules\LengthGreaterThan;
use Bayfront\Validator\Rules\LengthLessThan;
use Bayfront\Validator\Rules\LessThan;
use Bayfront\Validator\Rules\LessThanOrEqual;
use Bayfront\Validator\Rules\Matches;
use Bayfront\Validator\Rules\MaxLength;
use Bayfront\Validator\Rules\MinLength;
use Bayfront\Validator\Rules\Numeric;
use Bayfront\Validator\Rules\Required;
use Bayfront\Validator\Rules\StartsWith;
use Bayfront\Validator\Rules\Uuid;
use Bayfront\Validator\Rules\Uuidv4;
use Bayfront\Validator\Support\Rules\ContainsNeedles;
use Bayfront\Validator\Support\Rules\UrlSchemes;
use ReflectionClass;
use Stringable;
use TypeError;

class Validator
{

    /**
     * Was the validation valid?
     *
     * @var bool
     */
    private bool $is_valid = true;

    /**
     * Validation messages.
     *
     * @var array<string, array<string, string>>
     */
    private array $messages = [];

    /**
     * Available validation rules.
     *
     * @var array<string, string> (Key = rule name, value = class name)
     */
    private array $rules = [
        'alpha' => Alpha::class,
        'alphaNumeric' => AlphaNumeric::class,
        'between' => Between::class,
        'contains' => ContainsNeedles::class,
        'date' => Date::class,
        'different' => Different::class,
        'email' => Email::class,
        'endsWith' => EndsWith::class,
        'equals' => Equals::class,
        'greaterThan' => GreaterThan::class,
        'greaterThanOrEqual' => GreaterThanOrEqual::class,
        'ip' => Ip::class,
        'ipv4' => Ipv4::class,
        'ipv6' => Ipv6::class,
        'isArray' => IsArray::class,
        'isBoolean' => IsBoolean::class,
        'isEmpty' => IsEmpty::class,
        'isFile' => IsFile::class,
        'isFloat' => IsFloat::class,
        'isInteger' => IsInteger::class,
        'isJson' => IsJson::class,
        'isNull' => IsNull::class,
        'isObject' => IsObject::class,
        'isString' => IsString::class,
        'lengthBetween' => LengthBetween::class,
        'lengthEquals' => LengthEquals::class,
        'lengthGreaterThan' => LengthGreaterThan::class,
        'lengthLessThan' => LengthLessThan::class,
        'lessThan' => LessThan::class,
        'lessThanOrEqual' => LessThanOrEqual::class,
        'matches' => Matches::class,
        'maxLength' => MaxLength::class,
        'minLength' => MinLength::class,
        'numeric' => Numeric::class,
        'required' => Required::class,
        'startsWith' => StartsWith::class,
        'url' => UrlSchemes::class,
        'uuid' => Uuid::class,
        'uuidv4' => Uuidv4::class
    ];

    /**
     * Minimum and maximum number of constructor parameters for each rule class,
     * or false if the class is not a valid rule.
     *
     * Shared by all instances, since a class's constructor cannot change once loaded.
     *
     * @var array<string, array{int, int}|false>
     */
    private static array $rule_params = [];

    /**
     * Add a custom validation rule, or replace an existing rule.
     *
     * The class must implement ValidationRuleInterface. Its constructor receives
     * the value being validated, followed by any parameters defined in the rule.
     * If the class does not exist or does not implement ValidationRuleInterface,
     * using the rule will result in an "Invalid rule" validation message.
     *
     * The `required` and `nullable` rules are handled by the validator and cannot be replaced.
     *
     * @param string $name (Rule name, which must not contain `|`, `:` or `,`)
     * @param string $class (Fully qualified class name)
     * @return $this
     */
    public function addRule(string $name, string $class): Validator
    {
        $this->rules[$name] = $class;
        return $this;
    }

    /**
     * Reset the validation result and messages from any previous validation.
     *
     * Messages defined using setKeyMessages and setRuleMessages are kept.
     *
     * @return $this
     */
    public function reset(): Validator
    {
        $this->is_valid = true;
        $this->messages = [];
        return $this;
    }

    /**
     * Get the minimum and maximum number of constructor parameters for a rule class.
     *
     * @param string $class
     * @return array{int, int}|null (Null if the class is not a valid rule)
     */
    private function getParamRange(string $class): ?array
    {

        if (!array_key_exists($class, self::$rule_params)) {
            self::$rule_params[$class] = $this->resolveParamRange($class);
        }

        return self::$rule_params[$class] ?: null;

    }

    /**
     * @param string $class
     * @return array{int, int}|false
     */
    private function resolveParamRange(string $class): array|false
    {

        if (!class_exists($class) || !is_subclass_of($class, ValidationRuleInterface::class)) {
            return false;
        }

        $rc = new ReflectionClass($class);

        if (!$rc->isInstantiable()) {
            return false;
        }

        $constructor = $rc->getConstructor();

        if ($constructor === null) {
            return [0, 0];
        }

        return [
            $constructor->getNumberOfRequiredParameters(),
            $constructor->isVariadic() ? PHP_INT_MAX : $constructor->getNumberOfParameters()
        ];

    }

    /**
     * Parse a list of rules into rule names and parameters.
     *
     * @param mixed $rule_list (String separated by a pipe, or array)
     * @return list<array{string, list<mixed>}>
     */
    private function parseRules(mixed $rule_list): array
    {

        if (!is_array($rule_list)) {
            return array_map([$this, 'parseDefinition'], explode('|', $this->stringify($rule_list)));
        }

        $definitions = [];

        foreach ($rule_list as $key => $definition) {

            if (is_string($key)) { // Rule name => parameters
                $definitions[] = [$key, is_array($definition) ? array_values($definition) : [$definition]];
            } else {
                $definitions[] = $this->parseDefinition($definition);
            }

        }

        return $definitions;

    }

    /**
     * Parse a single rule definition string.
     *
     * @param mixed $definition
     * @return array{string, list<mixed>}
     */
    private function parseDefinition(mixed $definition): array
    {

        $definition = explode(':', $this->stringify($definition), 2);

        return [$definition[0], isset($definition[1]) ? explode(',', $definition[1]) : []];

    }

    /**
     * @param mixed $value
     * @return string
     */
    private function stringify(mixed $value): string
    {

        if (is_scalar($value) || $value instanceof Stringable) {
            return strval($value);
        }

        return '';

    }

    /**
     * Add a validation message.
     *
     * @param string $input_key
     * @param string $rule
     * @param string $message
     * @return void
     */
    private function addMessage(string $input_key, string $rule, string $message): void
    {
        $this->is_valid = false;
        $this->messages[$input_key][$rule] = $message;
    }

    /**
     * Validate input against a set of rules.
     *
     * Validation results are added to those of any previous validation.
     * Use reset to clear them.
     *
     * @param array<mixed> $input
     * @param array<mixed> $rules (Key = array key in dot notation, value = rules separated by a pipe, or an array of rules)
     * @param bool $require_all (Require all rule keys to exist on the array?)
     * @param bool $first_error_only (Stop validation and return first error only)
     * @return self
     */
    public function validate(array $input, array $rules, bool $require_all = false, bool $first_error_only = false): Validator
    {

        foreach ($rules as $input_key => $rule_list) {

            $input_key = (string)$input_key;

            $definitions = $this->parseRules($rule_list);

            $is_required = in_array(['required', []], $definitions, true); // Without parameters

            /*
             * Check if the key exists and get its value.
             * If it is required and does not exist, ignore all other rules for this key.
             *
             * The first two conditions resolve keys the same way as Arr::get,
             * without the cost of dot notation for top-level keys.
             */

            if (isset($input[$input_key])) { // Key is set (Arr::get returns this value first)

                $value = $input[$input_key];

            } else if (!str_contains($input_key, '.') && array_key_exists($input_key, $input)) { // Top-level key = null

                $value = null;

            } else { // Dot notation, or does not exist

                $required = new Required($input, $input_key);

                if (!$required->isValid()) {

                    if ($require_all) {
                        $this->addMessage($input_key, 'required', 'Key does not exist: ' . $input_key);
                    } else if ($is_required) {
                        $this->addMessage($input_key, 'required', $required->getMessage());
                    } else {
                        continue; // Not required and does not exist, no need to validate
                    }

                    if ($first_error_only) {
                        return $this;
                    }

                    continue;

                }

                $value = Arr::get($input, $input_key);

            }

            /*
             * A null value is not validated by any other rules,
             * whether the nullable rule is used or not.
             */

            if ($value === null) {
                continue;
            }

            foreach ($definitions as [$rule, $params]) {

                if ($rule === 'required' || $rule === 'nullable') {
                    continue; // Already checked
                }

                $class = $this->rules[$rule] ?? null;
                $range = $class === null ? null : $this->getParamRange($class);

                if ($class === null || $range === null) {

                    $this->addMessage($input_key, $rule, 'Invalid rule: ' . $rule);

                    if ($first_error_only) {
                        return $this;
                    }

                    continue;

                }

                array_unshift($params, $value); // Add subject to start of parameters

                $rule_class = null;

                if (count($params) >= $range[0] && count($params) <= $range[1]) {

                    try {
                        $rule_class = new $class(...$params);
                    } catch (TypeError) {
                        $rule_class = null;
                    }

                }

                if (!$rule_class instanceof ValidationRuleInterface) {

                    $this->addMessage($input_key, $rule, 'Invalid rule parameters: ' . $rule);

                    if ($first_error_only) {
                        return $this;
                    }

                    continue;

                }

                if (!$rule_class->isValid()) {

                    $this->addMessage($input_key, $rule, $rule_class->getMessage());

                    if ($first_error_only) {
                        return $this;
                    }

                }

            }

        }

        return $this;

    }

    /**
     * Is validation valid?
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return $this->is_valid;
    }

    /**
     * Defined validation messages for specific array keys.
     *
     * @var array<string, string>
     */
    private array $key_messages = [];

    /**
     * Set validation messages for specific array keys.
     *
     * Only this validation message will be returned with the key "key", regardless of the rule which caused it.
     *
     * @param array<string, string> $messages (key = array key in dot notation, value = message)
     * @return $this
     */
    public function setKeyMessages(array $messages): Validator
    {

        foreach ($messages as $key => $message) {
            $this->key_messages[$key] = $message;
        }

        return $this;

    }

    /**
     * Defined validation messages for specific array key rules.
     *
     * @var array<string, array<string, string>>
     */
    private array $rule_messages = [];

    /**
     * Set validation messages for a specific array key rule.
     *
     * @param string $key (Array key in dot notation)
     * @param array<string, string> $rule_messages (Key = rule, Value = message)
     * @return $this
     */
    public function setRuleMessages(string $key, array $rule_messages): Validator
    {

        foreach ($rule_messages as $rule => $message) {
            $this->rule_messages[$key][$rule] = $message;
        }

        return $this;

    }

    /**
     * Get all validation messages.
     *
     * Array keys equal the array key in which the validation error occurred.
     * Array values are returned as an array whose keys equal the rule
     * (or `key` when defined using the `setKeyMessages` method),
     * and whose value equal the message.
     *
     * @return array<string, array<string, string>>
     */
    public function getMessages(): array
    {

        $messages = $this->messages; // Messages returned by rules

        foreach ($messages as $key => $message) {

            if (isset($this->key_messages[$key])) { // Key message exists, only return this

                $messages[$key] = [
                    'key' => $this->key_messages[$key]
                ];

            } else if (isset($this->rule_messages[$key])) {

                foreach ($this->rule_messages[$key] as $rule => $rule_message) {

                    if (isset($messages[$key][$rule])) { // Overwrite message
                        $messages[$key][$rule] = $rule_message;
                    }

                }

            }

        }

        return $messages;

    }

}

<?php

namespace Bayfront\Validator\Tests;

use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Validator;
use PHPUnit\Framework\TestCase;
use stdClass;
use Stringable;

class ValidatorTestDivisibleBy extends Rule
{

    private int $value;
    private int $divisor;

    public function __construct(int $value, int $divisor = 2)
    {
        $this->value = $value;
        $this->divisor = $divisor;
        $this->setMessage('The value must be divisible by ' . $divisor);
    }

    public function isValid(): bool
    {
        return $this->value % $this->divisor === 0;
    }

}

class ValidatorTestStringable implements Stringable
{

    public function __toString(): string
    {
        return 'stringable';
    }

}

class ValidatorTest extends TestCase
{

    private Validator $validator;

    protected function setUp(): void
    {
        $this->validator = new Validator();
    }

    /**
     * @param array<mixed> $input
     * @param array<mixed> $rules
     * @return array<string, array<string, string>>
     */
    private function messages(array $input, array $rules, bool $require_all = false, bool $first_error_only = false): array
    {
        return $this->validator->reset()->validate($input, $rules, $require_all, $first_error_only)->getMessages();
    }

    /*
     * Valid / invalid
     */

    public function testValidInput(): void
    {

        $this->validator->validate(['name' => 'John', 'age' => 30], [
            'name' => 'required|isString|alpha',
            'age' => 'required|isInteger|between:18,120'
        ]);

        $this->assertTrue($this->validator->isValid());
        $this->assertSame([], $this->validator->getMessages());

    }

    public function testInvalidInput(): void
    {

        $this->validator->validate(['name' => 'John1'], ['name' => 'alpha']);

        $this->assertFalse($this->validator->isValid());
        $this->assertSame([
            'name' => [
                'alpha' => 'The value must contain only alpha characters'
            ]
        ], $this->validator->getMessages());

    }

    /*
     * Dot notation
     */

    public function testNestedKeysAreValidated(): void
    {

        $this->assertSame([
            'a.b' => [
                'isInteger' => 'The value must be an integer'
            ]
        ], $this->messages(['a' => ['b' => 'not-int']], ['a.b' => 'required|isInteger']));

        $this->assertSame([
            'a.b' => [
                'isInteger' => 'The value must be an integer'
            ]
        ], $this->messages(['a' => ['b' => 'not-int']], ['a.b' => 'isInteger']));

        $this->assertSame([], $this->messages(['a' => ['b' => 5]], ['a.b' => 'required|isInteger']));

    }

    public function testTopLevelNullValue(): void
    {

        $this->assertSame([], $this->messages(['a' => null], ['a' => 'required|isString'], true));
        $this->assertSame([], $this->messages(['a' => null], ['a' => 'required|nullable|isString'], true));
        $this->assertSame([], $this->messages([null], [0 => 'required|isString']));

    }

    public function testTopLevelMissingKey(): void
    {

        $this->assertSame([
            'a' => [
                'required' => 'Key does not exist: a'
            ]
        ], $this->messages(['b' => 1], ['a' => 'isString'], true));

    }

    public function testLiteralDottedKey(): void
    {

        // A literal key containing a dot is used before dot notation
        $this->assertSame([
            'a.b' => [
                'isString' => 'The value must be a string'
            ]
        ], $this->messages(['a.b' => 5], ['a.b' => 'isString']));

        $this->assertSame([], $this->messages(['a.b' => 5, 'a' => ['b' => 'x']], ['a.b' => 'isInteger']));

    }

    public function testLiteralDottedKeyWithNullValueUsesDotNotation(): void
    {

        $this->assertSame([
            'a.b' => [
                'isInteger' => 'The value must be an integer'
            ]
        ], $this->messages(['a.b' => null, 'a' => ['b' => 'x']], ['a.b' => 'isInteger']));

        // As with Arr::get, a literal dotted key with a null value is ignored
        $this->assertSame([
            'a.b' => [
                'required' => 'Required array key is missing'
            ]
        ], $this->messages(['a.b' => null], ['a.b' => 'required|isInteger']));

        $this->assertSame([], $this->messages(['a' => ['b' => null]], ['a.b' => 'required|nullable|isInteger']));

    }

    public function testDocumentationExample(): void
    {

        $array = [
            'sku' => 1234567,
            'type' => 'shirt',
            'color' => 'blue',
            'sizes' => [
                'small' => [
                    'quantity' => 3,
                    'price' => -19.99
                ]
            ],
            'on_sale' => true,
            'meta' => [
                'tags' => [
                    'popular',
                    'sale',
                    'mens'
                ]
            ]
        ];

        $rules = [
            'sku' => 'isInteger|lengthBetween:4,6',
            'color' => 'isString',
            'sizes.small.quantity' => 'isInteger|greaterThanOrEqual:0',
            'sizes.small.price' => 'isFloat|greaterThanOrEqual:0',
            'on_sale' => 'isBoolean',
            'meta.tags' => 'nullable|isArray'
        ];

        $this->validator->setKeyMessages([
            'sku' => 'Incorrect SKU format'
        ]);

        $this->validator->setRuleMessages('sizes.small.quantity', [
            'greaterThanOrEqual' => 'Item quantity must be greater than 0'
        ]);

        $this->assertSame([
            'sku' => [
                'key' => 'Incorrect SKU format'
            ],
            'sizes.small.price' => [
                'greaterThanOrEqual' => 'The value must be greater than or equal to 0'
            ]
        ], $this->messages($array, $rules, true));

    }

    /*
     * Required
     */

    public function testRequiredKeyMissing(): void
    {

        $this->assertSame([
            'name' => [
                'required' => 'Required array key is missing'
            ]
        ], $this->messages([], ['name' => 'required|isString']));

    }

    public function testRequiredKeyWithNullValueExists(): void
    {
        $this->assertSame([], $this->messages(['name' => null], ['name' => 'required|nullable|isString']));
    }

    public function testMissingKeyIsNotValidated(): void
    {
        $this->assertSame([], $this->messages([], ['name' => 'isString|alpha']));
    }

    public function testRequireAll(): void
    {

        $this->assertSame([
            'a.b' => [
                'required' => 'Key does not exist: a.b'
            ]
        ], $this->messages(['a' => []], ['a.b' => 'isString'], true));

        $this->assertSame([], $this->messages(['a' => ['b' => null]], ['a.b' => 'nullable|isString'], true));

    }

    /*
     * Nullable
     */

    public function testNullableAllowsNull(): void
    {
        $this->assertSame([], $this->messages(['name' => null], ['name' => 'nullable|isString']));
    }

    public function testNullableValidatesNonNull(): void
    {

        $this->assertSame([
            'name' => [
                'isString' => 'The value must be a string'
            ]
        ], $this->messages(['name' => 5], ['name' => 'nullable|isString']));

    }

    public function testNullValuesAreNotValidated(): void
    {
        $this->assertSame([], $this->messages(['name' => null], ['name' => 'required|isString']));
        $this->assertSame([], $this->messages(['a' => ['b' => null]], ['a.b' => 'isInteger']));
    }

    public function testRequiredWithParametersIsNotRequired(): void
    {
        $this->assertSame([], $this->messages([], ['a' => 'required:x|isString']));
    }

    /*
     * First error only
     */

    public function testFirstErrorOnly(): void
    {

        $this->assertSame([
            'a' => [
                'isString' => 'The value must be a string'
            ]
        ], $this->messages(['a' => 1, 'b' => 2], ['a' => 'isString|alpha', 'b' => 'isString'], false, true));

        $this->assertSame([
            'a' => [
                'required' => 'Required array key is missing'
            ]
        ], $this->messages([], ['a' => 'required', 'b' => 'required'], false, true));

        $this->assertSame([
            'a' => [
                'unknown' => 'Invalid rule: unknown'
            ]
        ], $this->messages(['a' => 1], ['a' => 'unknown|isString'], false, true));

    }

    /*
     * Invalid rules and parameters
     */

    public function testInvalidRule(): void
    {

        $this->assertSame([
            'a' => [
                'unknown' => 'Invalid rule: unknown'
            ]
        ], $this->messages(['a' => 1], ['a' => 'unknown']));

    }

    public function testInvalidRuleParameters(): void
    {

        $this->assertSame([
            'a' => [
                'between' => 'Invalid rule parameters: between',
                'isInteger' => 'Invalid rule parameters: isInteger'
            ]
        ], $this->messages(['a' => 1], ['a' => 'between:1|isInteger:1']));

    }

    public function testOptionalRuleParameters(): void
    {

        $this->assertSame([], $this->messages(['d' => '2024-01-01 00:00:00'], ['d' => 'date']));
        $this->assertSame([], $this->messages(['d' => '2024-01-01'], ['d' => 'date:Y-m-d']));

        $this->assertSame([
            'd' => [
                'date' => 'The value must be of date type: Y-m-d H:i:s'
            ]
        ], $this->messages(['d' => '2024-01-01'], ['d' => 'date']));

    }

    public function testRuleNamesAreNotTrimmed(): void
    {

        $this->assertSame([
            'a' => [
                ' isString ' => 'Invalid rule:  isString ',
                ' email' => 'Invalid rule:  email'
            ]
        ], $this->messages(['a' => 'abc'], ['a' => 'required| isString | email']));

        $this->assertSame([], $this->messages([], ['a' => ' required']));

    }

    /*
     * Array rule lists
     */

    public function testArrayRuleList(): void
    {

        $rules = [
            'a' => ['required', 'isString', 'startsWith' => ['a,b'], 'lengthBetween:1,5'],
            'b' => ['matches' => [5]],
            'c' => ['between' => [1, 10]],
            'd' => ['equals' => 'foo']
        ];

        $this->assertSame([], $this->messages(['a' => 'a,b', 'b' => 5, 'c' => 5, 'd' => 'foo'], $rules));

        $this->assertSame([
            'a' => [
                'startsWith' => 'The value must start with: a,b'
            ],
            'b' => [
                'matches' => 'Both values must match'
            ]
        ], $this->messages(['a' => 'ab', 'b' => '5', 'c' => 5, 'd' => 'foo'], $rules));

    }

    public function testInvalidRuleListValues(): void
    {

        $this->assertSame([
            'a' => [
                '' => 'Invalid rule: '
            ]
        ], $this->messages(['a' => 1], ['a' => [new stdClass()]]));

        $this->assertSame([
            'a' => [
                '' => 'Invalid rule: '
            ]
        ], $this->messages(['a' => 1], ['a' => null]));

    }

    public function testIntegerInputKeys(): void
    {

        $this->assertSame([
            0 => [
                'isString' => 'The value must be a string'
            ]
        ], $this->messages([1], [0 => 'isString']));

    }

    /*
     * Registered rules
     */

    public function testContainsRule(): void
    {

        $this->assertSame([], $this->messages(['a' => 'abc'], ['a' => 'contains:a,c']));

        $this->assertSame([
            'a' => [
                'contains' => 'The value does not contain a required needle'
            ]
        ], $this->messages(['a' => 'abc'], ['a' => 'contains:a,d']));

    }

    public function testUrlSchemes(): void
    {

        $this->assertSame([], $this->messages(['a' => 'https://example.com'], ['a' => 'url:http,https']));
        $this->assertSame([], $this->messages(['a' => 'ftp://example.com'], ['a' => 'url']));

        $this->assertSame([], $this->messages(['a' => 'HTTPS://example.com'], ['a' => ['url' => [['http', 'https']]]]));

        $this->assertSame([
            'a' => [
                'url' => 'The value must be a URL'
            ]
        ], $this->messages(['a' => 'javascript://comment%0Aalert(1)'], ['a' => 'url:http,https']));

        $this->assertSame([
            'a' => [
                'url' => 'The value must be a URL'
            ]
        ], $this->messages(['a' => 'https://example.com'], ['a' => ['url' => [new stdClass()]]]));

    }

    /*
     * Values which cannot be converted
     */

    public function testNoErrorsForUnconvertibleValues(): void
    {

        $rules = [
            'alpha', 'alphaNumeric', 'between:1,10', 'contains:a', 'date', 'different:a', 'email', 'endsWith:a',
            'equals:a', 'greaterThan:0', 'greaterThanOrEqual:0', 'ip', 'ipv4', 'ipv6', 'isJson', 'lengthBetween:1,5',
            'lengthEquals:1', 'lengthGreaterThan:0', 'lengthLessThan:5', 'lessThan:5', 'lessThanOrEqual:5', 'matches:a',
            'maxLength:5', 'minLength:0', 'numeric', 'startsWith:a', 'url', 'uuid', 'uuidv4', 'isFile'
        ];

        foreach ([[1], new stdClass(), ['tmp_name' => ['a'], 'name' => ['a']]] as $value) {

            foreach ($rules as $rule) {

                $name = explode(':', $rule)[0];

                $messages = $this->messages(['a' => $value], ['a' => $rule]);

                if ($name === 'different') {
                    $this->assertSame([], $messages, $rule);
                } else {
                    $this->assertArrayHasKey($name, $messages['a'] ?? [], $rule);
                }

            }

        }

    }

    public function testStringableValues(): void
    {
        $this->assertSame([], $this->messages(['a' => new ValidatorTestStringable()], ['a' => 'alpha|startsWith:string']));
    }

    /*
     * Custom rules
     */

    public function testAddRule(): void
    {

        $this->validator->addRule('divisibleBy', ValidatorTestDivisibleBy::class);

        $this->assertSame([], $this->messages(['a' => 10], ['a' => 'divisibleBy|divisibleBy:5']));

        $this->assertSame([
            'a' => [
                'divisibleBy' => 'The value must be divisible by 3'
            ]
        ], $this->messages(['a' => 10], ['a' => 'divisibleBy:3']));

    }

    public function testAddRuleWithInvalidParameterTypes(): void
    {

        $this->validator->addRule('divisibleBy', ValidatorTestDivisibleBy::class);

        $this->assertSame([
            'a' => [
                'divisibleBy' => 'Invalid rule parameters: divisibleBy'
            ]
        ], $this->messages(['a' => 'abc'], ['a' => 'divisibleBy:3']));

        $this->assertSame([
            'a' => [
                'divisibleBy' => 'Invalid rule parameters: divisibleBy'
            ]
        ], $this->messages(['a' => 10], ['a' => 'divisibleBy:3,4']));

    }

    public function testAddRuleWithInvalidClass(): void
    {

        $this->validator->addRule('missing', 'Bayfront\Validator\Tests\DoesNotExist');
        $this->validator->addRule('notRule', stdClass::class);
        $this->validator->addRule('abstract', Rule::class);

        $this->assertSame([
            'a' => [
                'missing' => 'Invalid rule: missing',
                'notRule' => 'Invalid rule: notRule',
                'abstract' => 'Invalid rule: abstract'
            ]
        ], $this->messages(['a' => 1], ['a' => 'missing|notRule|abstract']));

    }

    public function testAddRuleReplacesExistingRule(): void
    {

        $this->validator->addRule('isString', ValidatorTestDivisibleBy::class);

        $this->assertSame([], $this->messages(['a' => 4], ['a' => 'isString']));

    }

    public function testRuleClassesAreSharedSafelyBetweenInstances(): void
    {

        $first = (new Validator())->addRule('custom', ValidatorTestDivisibleBy::class);
        $second = (new Validator())->addRule('custom', ValidatorTestStringable::class);

        $this->assertTrue($first->validate(['a' => 4], ['a' => 'custom:2'])->isValid());

        $this->assertSame([
            'a' => [
                'custom' => 'Invalid rule: custom'
            ]
        ], $second->validate(['a' => 4], ['a' => 'custom:2'])->getMessages());

        $this->assertTrue((new Validator())->validate(['a' => 4], ['a' => 'isInteger'])->isValid());

    }

    /*
     * Reset
     */

    public function testResultsAccumulateUntilReset(): void
    {

        $this->validator->setKeyMessages(['a' => 'Custom']);

        $this->validator->validate(['a' => 1], ['a' => 'isString']);
        $this->validator->validate(['b' => 'x'], ['b' => 'isString']);

        $this->assertFalse($this->validator->isValid());
        $this->assertSame(['a' => ['key' => 'Custom']], $this->validator->getMessages());

        $this->validator->reset();

        $this->assertTrue($this->validator->isValid());
        $this->assertSame([], $this->validator->getMessages());

        $this->validator->validate(['a' => 1], ['a' => 'isString']);

        $this->assertSame(['a' => ['key' => 'Custom']], $this->validator->getMessages());

    }

    /*
     * Messages
     */

    public function testRuleMessagesOnlyOverwriteExistingErrors(): void
    {

        $this->validator->setRuleMessages('a', [
            'isString' => 'Must be a string',
            'alpha' => 'Must be alpha'
        ]);

        $this->assertSame([
            'a' => [
                'isString' => 'Must be a string'
            ]
        ], $this->messages(['a' => 1], ['a' => 'isString']));

    }

}

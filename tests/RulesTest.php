<?php

namespace Bayfront\Validator\Tests;

use Bayfront\Validator\Interfaces\ValidationRuleInterface;
use Bayfront\Validator\Rules\Alpha;
use Bayfront\Validator\Rules\AlphaNumeric;
use Bayfront\Validator\Rules\Between;
use Bayfront\Validator\Rules\Callback;
use Bayfront\Validator\Rules\Contains;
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
use Bayfront\Validator\Rules\Url;
use Bayfront\Validator\Rules\Uuid;
use Bayfront\Validator\Rules\Uuidv4;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use stdClass;

class RulesTest extends TestCase
{

    /**
     * @return array<string, array{ValidationRuleInterface, bool}>
     */
    public function rulesProvider(): array
    {

        $uuid = '123e4567-e89b-12d3-a456-426614174000';
        $uuidv4 = '123e4567-e89b-42d3-a456-426614174000';

        return [

            'alpha' => [new Alpha('abc'), true],
            'alpha digits' => [new Alpha('abc1'), false],
            'alpha empty' => [new Alpha(''), false],
            'alpha array' => [new Alpha(['a']), false],
            'alpha object' => [new Alpha(new stdClass()), false],

            'alphaNumeric' => [new AlphaNumeric('abc1'), true],
            'alphaNumeric symbol' => [new AlphaNumeric('abc-1'), false],

            'between' => [new Between(5, 1, 10), true],
            'between min' => [new Between(1, 1, 10), true],
            'between out' => [new Between(11, 1, 10), false],
            'between array' => [new Between([5], 1, 10), false],
            'between object' => [new Between(new stdClass(), 0, 10), false],

            'callback' => [new Callback('words', fn($value) => $value === 'words'), true],
            'callback false' => [new Callback('words', fn($value) => $value === 'other'), false],

            'contains single' => [new Contains('abc', 'b'), true],
            'contains array' => [new Contains('abc', ['a', 'c']), true],
            'contains extra arguments ignored' => [(new ReflectionClass(Contains::class))->newInstanceArgs(['abc', 'a', 'z']), true],
            'contains missing' => [new Contains('abc', ['a', 'd']), false],
            'contains array value' => [new Contains(['abc'], 'a'), false],
            'contains array needle' => [new Contains('abc', [['a']]), false],

            'date default format' => [new Date('2024-01-31 12:00:00'), true],
            'date format' => [new Date('2024-01-31', 'Y-m-d'), true],
            'date invalid' => [new Date('2024-02-31', 'Y-m-d'), false],
            'date array' => [new Date(['2024-01-31'], 'Y-m-d'), false],

            'different' => [new Different('a', 'b'), true],
            'different same' => [new Different('a', 'a'), false],
            'different types' => [new Different(5, '5'), true],

            'email' => [new Email('name@example.com'), true],
            'email invalid' => [new Email('name'), false],
            'email array' => [new Email(['name@example.com']), false],

            'endsWith' => [new EndsWith('abc', 'bc'), true],
            'endsWith false' => [new EndsWith('abc', 'ab'), false],
            'endsWith array needle' => [new EndsWith('abc', ['c']), false],

            'equals numbers' => [new Equals(5, '5.0'), true],
            'equals not equal' => [new Equals(5, 6), false],
            'equals non-numeric compared as numbers' => [new Equals('bar', 'foo'), true],
            'equals boolean' => [new Equals(true, '1'), true],
            'equals array' => [new Equals([], ''), false],
            'equals array parameter' => [new Equals(1, [1]), true],

            'greaterThan' => [new GreaterThan(5, 4), true],
            'greaterThan equal' => [new GreaterThan(5, 5), false],
            'greaterThan array' => [new GreaterThan([1], 0), false],
            'greaterThanOrEqual' => [new GreaterThanOrEqual(5, 5), true],
            'greaterThanOrEqual false' => [new GreaterThanOrEqual(4, 5), false],

            'ip v4' => [new Ip('127.0.0.1'), true],
            'ip v6' => [new Ip('::1'), true],
            'ip invalid' => [new Ip('abc'), false],
            'ipv4' => [new Ipv4('127.0.0.1'), true],
            'ipv4 v6' => [new Ipv4('::1'), false],
            'ipv6' => [new Ipv6('::1'), true],
            'ipv6 v4' => [new Ipv6('127.0.0.1'), false],

            'isArray' => [new IsArray([]), true],
            'isArray false' => [new IsArray('a'), false],
            'isBoolean' => [new IsBoolean(false), true],
            'isBoolean false' => [new IsBoolean(0), false],
            'isEmpty' => [new IsEmpty(''), true],
            'isEmpty false' => [new IsEmpty('a'), false],
            'isFile not uploaded' => [new IsFile(['name' => 'a', 'tmp_name' => __FILE__, 'error' => UPLOAD_ERR_OK]), false],
            'isFile multiple' => [new IsFile(['name' => ['a'], 'tmp_name' => ['a']]), false],
            'isFile string' => [new IsFile('a'), false],
            'isFloat' => [new IsFloat(1.5), true],
            'isFloat false' => [new IsFloat(1), false],
            'isInteger' => [new IsInteger(1), true],
            'isInteger false' => [new IsInteger('1'), false],

            'isJson object' => [new IsJson('{"a":1}'), true],
            'isJson null' => [new IsJson('null'), false],
            'isJson zero' => [new IsJson('0'), true],
            'isJson invalid' => [new IsJson('{a:1}'), false],
            'isJson empty' => [new IsJson(''), false],
            'isJson array' => [new IsJson([]), false],

            'isNull' => [new IsNull(null), true],
            'isNull false' => [new IsNull(''), false],
            'isObject' => [new IsObject(new stdClass()), true],
            'isObject false' => [new IsObject([]), false],
            'isString' => [new IsString('a'), true],
            'isString false' => [new IsString(1), false],

            'lengthBetween' => [new LengthBetween('abc', 1, 3), true],
            'lengthBetween bytes' => [new LengthBetween('ééé', 6, 6), true],
            'lengthBetween false' => [new LengthBetween('abcd', 1, 3), false],
            'lengthEquals bytes' => [new LengthEquals('ééé', 6), true],
            'lengthEquals invalid UTF-8' => [new LengthEquals("\xff\xfe", 2), true],
            'lengthEquals false' => [new LengthEquals('ab', 3), false],
            'lengthGreaterThan' => [new LengthGreaterThan('abc', 2), true],
            'lengthGreaterThan false' => [new LengthGreaterThan('ab', 2), false],
            'lengthLessThan' => [new LengthLessThan('ab', 3), true],
            'lengthLessThan false' => [new LengthLessThan('abc', 3), false],

            'lessThan' => [new LessThan(4, 5), true],
            'lessThan false' => [new LessThan(5, 5), false],
            'lessThanOrEqual' => [new LessThanOrEqual(5, 5), true],
            'lessThanOrEqual false' => [new LessThanOrEqual(6, 5), false],

            'matches' => [new Matches('a', 'a'), true],
            'matches types' => [new Matches(5, '5'), false],

            'maxLength' => [new MaxLength('abc', 3), true],
            'maxLength bytes' => [new MaxLength('ééé', 3), false],
            'maxLength false' => [new MaxLength('abcd', 3), false],
            'minLength' => [new MinLength('abc', 3), true],
            'minLength false' => [new MinLength('ab', 3), false],
            'minLength array' => [new MinLength([], 0), false],

            'numeric' => [new Numeric('1.5'), true],
            'numeric false' => [new Numeric('a'), false],

            'required' => [new Required(['a' => ['b' => 1]], 'a.b'), true],
            'required null' => [new Required(['a' => null], 'a'), true],
            'required missing' => [new Required(['a' => 1], 'b'), false],
            'required not array' => [new Required('a', 'a'), false],

            'startsWith' => [new StartsWith('abc', 'ab'), true],
            'startsWith false' => [new StartsWith('abc', 'bc'), false],

            'url' => [new Url('https://example.com'), true],
            'url invalid' => [new Url('example'), false],
            'url any scheme' => [new Url('javascript://comment%0Aalert(1)'), true],
            'url extra arguments ignored' => [(new ReflectionClass(Url::class))->newInstanceArgs(['javascript://comment%0Aalert(1)', 'http']), true],
            'url array' => [new Url(['https://example.com']), false],

            'uuid' => [new Uuid($uuid), true],
            'uuid uppercase' => [new Uuid(strtoupper($uuid)), false],
            'uuid newline' => [new Uuid($uuid . "\n"), false],
            'uuid invalid' => [new Uuid('abc'), false],
            'uuidv4' => [new Uuidv4($uuidv4), true],
            'uuidv4 uppercase' => [new Uuidv4(strtoupper($uuidv4)), false],
            'uuidv4 newline' => [new Uuidv4($uuidv4 . "\n"), false],
            'uuidv4 v1' => [new Uuidv4($uuid), false]

        ];

    }

    /**
     * @dataProvider rulesProvider
     */
    public function testRules(ValidationRuleInterface $rule, bool $expected): void
    {
        $this->assertSame($expected, $rule->isValid());
    }

    public function testMessages(): void
    {

        $this->assertSame('The value must be between 1-10', (new Between(5, 1, 10))->getMessage());
        $this->assertSame('The value must have a length between 1-10', (new LengthBetween('a', 1, 10))->getMessage());
        $this->assertSame('The value must be greater than 1', (new GreaterThan(5, [1]))->getMessage());
        $this->assertSame('The value must start with: Array', (new StartsWith('a', ['a']))->getMessage());
        $this->assertSame('The value must be of date type: Y-m-d H:i:s', (new Date('a'))->getMessage());

    }

    public function testSetMessage(): void
    {

        $rule = new Matches('a', 'b');

        $this->assertSame($rule, $rule->setMessage('Passwords must match'));
        $this->assertSame('Passwords must match', $rule->getMessage());

        $this->assertSame('The input is not valid', $rule->setMessage('')->getMessage());

    }

}

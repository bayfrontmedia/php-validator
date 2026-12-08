# Documentation > Validator

Validate an array using multiple [rules](rules.md).

All rules can be used except for [Callback](rules.md#callback).
[Custom rules](#addrule) can also be added.

In addition, the rule `nullable` is available to be used, 
which allows for an array key's value to optionally be `null`.
If an array key's value is `null` and the `nullable` rule is not used, all other rules are validated against `null`.

- Array keys are defined for the rules in dot notation
- [Rule names](rules.md) are in camel-case with the first letter being lowercase
- Rules are separated by a pipe (`|`), and whitespace around each rule name is ignored
- Rule parameters are added with a colon (`:`) separated by a comma (`,`)
- Rules can also be defined as an array (see [array rule lists](#array-rule-lists))
- If an array key does not exist and the `required` rule is not used, no other rules are validated

**Example:**

```php
use Bayfront\Validator\Validator;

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

$validator = new Validator();

// Optionally set key messages
$validator->setKeyMessages([
    'sku' => 'Incorrect SKU format'
]);

// Optionally set rule messages
$validator->setRuleMessages('sizes.small.quantity', [
    'greaterThanOrEqual' => 'Item quantity must be greater than 0'
]);

$validator->validate($array, $rules, true); // Require all keys to exist

if (!$validator->isValid()) {
    var_dump($validator->getMessages());
} else {
    die('Array is valid!');
}
```

## Array rule lists

Instead of a string, the rules for an array key can be defined as an array.
Each item can be either a rule string (such as `'between:1,10'`),
or a rule name as the key with its parameters as the value.

Parameters defined this way are passed to the rule as-is,
so they may contain commas, pipes and colons, and are not converted to strings.

```php
$rules = [
    'code' => ['required', 'isString', 'startsWith' => ['a,b']],
    'quantity' => ['isInteger', 'between' => [1, 10]],
    'confirm' => ['matches' => [5]] // Compared to the integer 5, not the string "5"
];
```

Available methods:

- [validate](#validate)
- [isValid](#isvalid)
- [addRule](#addrule)
- [reset](#reset)
- [setKeyMessages](#setkeymessages)
- [setRuleMessages](#setrulemessages)
- [getMessages](#getmessages)

### validate

**Description:**

Validate input against a set of rules.

Validation results are added to those of any previous validation using the same instance.
Use [reset](#reset) to clear them.

**Parameters:**

- `$input` (array)
- `$rules` (array): Key = array key in dot notation, value = rules separated by a pipe, or an [array of rules](#array-rule-lists)
- `$require_all = false` (bool): Require all rule keys to exist on the array?
- `$first_error_only = false` (bool): Stop validation and return first error only

**Returns:**

- `Bayfront\Validator\Validator`

<hr />

### isValid

**Description:**

Is validation valid?

**Parameters:**

- None

**Returns:**

- (bool)

<hr />

### addRule

**Description:**

Add a custom validation rule, or replace an existing rule.

The class must implement `Bayfront\Validator\Interfaces\ValidationRuleInterface`,
and its constructor receives the value being validated, followed by any parameters defined in the rule.
Optional and variadic constructor parameters are supported.

If the class does not exist or does not implement `ValidationRuleInterface`,
using the rule results in an `Invalid rule` validation message.
If the number or type of parameters is not accepted by the constructor,
using the rule results in an `Invalid rule parameters` validation message.

The `required` and `nullable` rules are handled by the validator and cannot be replaced.

**Parameters:**

- `$name` (string): Rule name, which must not contain `|`, `:` or `,`
- `$class` (string): Fully qualified class name

**Returns:**

- `Bayfront\Validator\Validator`

**Example:**

```php
use Bayfront\Validator\Abstracts\Rule;
use Bayfront\Validator\Validator;

class DivisibleBy extends Rule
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

$validator = new Validator();

$validator->addRule('divisibleBy', DivisibleBy::class);

$validator->validate(['quantity' => 10], [
    'quantity' => 'required|divisibleBy:5'
]);
```

<hr />

### reset

**Description:**

Reset the validation result and messages from any previous validation.

Messages defined using [setKeyMessages](#setkeymessages) and [setRuleMessages](#setrulemessages) are kept.

**Parameters:**

- None

**Returns:**

- `Bayfront\Validator\Validator`

**Example:**

```php
$validator->reset()->validate($input, $rules);
```

<hr />

### setKeyMessages

**Description:**

Set validation messages for specific array keys.

Only this validation message will be returned with the key `key`, regardless of the rule which caused it.

**Parameters:**

- `$messages` (array): key = array key in dot notation, value = message

**Returns:**

- `Bayfront\Validator\Validator`

<hr />

### setRuleMessages

**Description:**

Set validation messages for a specific array key rule.

**Parameters:**

- `$key` (string): Array key in dot notation
- `$rule_messages` (array): Key = rule, Value = message

**Returns:**

- `Bayfront\Validator\Validator`

<hr />

### getMessages

**Description:**

Get all validation messages.

Array keys equal the array key in which the validation error occurred.
Array values are returned as an array whose keys equal the rule 
(or `key` when defined using the `setKeyMessages` method), 
and whose value equal the message.

**Parameters:**

- None

**Returns:**

- (array)

<hr />

**Example:**

Example array returned by this method using the example [above](#documentation--validator):

```php
[
    'sku' => [
        'key' => 'Incorrect SKU format'
    ],
    'sizes.small.price' => [
        'greaterThanOrEqual' => 'The value must be greater than or equal to 0'
    ]
]
```
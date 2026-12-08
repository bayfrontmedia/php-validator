# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [4.2.0] - 2026.12.08

### Added

- Added `addRule` method to the `Validator` class to add custom rules.
- Added `reset` method to the `Validator` class to clear the results of previous validations.
- Added support for defining rules as an array, with parameters passed to the rule as-is.
- Added support for the `contains` rule to the `Validator` class.
- Added optional allowed schemes to the `Url` rule.
- Added PHPUnit tests, PHPStan analysis and a GitHub Actions workflow.

### Changed

- Rules with optional or variadic constructor parameters can be used by the `Validator` class without all parameters.
- Whitespace around rule names is ignored.
- `ValidationRuleInterface::setMessage` returns `ValidationRuleInterface` instead of `Rule`.
- `Contains` accepts needles as variadic parameters, or as a single array.
- Rule string lengths are counted in characters for valid UTF-8 strings.
- `Between` and `LengthBetween` messages use "between X and Y".
- Improved `Validator` performance by checking `required` and `nullable` once per key, looking up top-level keys directly
and caching rule parameter counts for all instances.
- Rule classes no longer redundantly implement `ValidationRuleInterface`, which is implemented by `Rule`.

### Fixed

- Fixed bug in `Validator` class where array keys in dot notation were not validated.
- Fixed bug in `Validator` class where `null` values were not validated unless the `nullable` rule was used.
- Fixed bug in `Validator` class where the `date` rule could not be used without a format.
- Fixed bug in `Equals` rule where any two non-numeric strings were equal.
- Fixed bug where rules which check a number were valid for arrays.
- Fixed bug where rules which check a string triggered a warning for arrays and an error for objects.
- Fixed bug in `IsFile` rule which threw a `TypeError` for multiple file uploads.
- Fixed bug in `IsJson` rule where the valid JSON string `null` was not valid.
- Fixed bug in `Uuid` and `Uuidv4` rules where uppercase characters were not valid.
- Fixed `MaxLength` and `MinLength` documentation.

### Security

- `Uuid` and `Uuidv4` rules no longer allow a trailing newline.
- Rules no longer throw an error or trigger a warning when given an unexpected type, such as an array or object.

## [4.1.0] - 2025.12.23

### Added

- Added `IsFile` rule.

## [4.0.2] - 2024.12.23

### Added

- Tested up to PHP v8.4.
- Updated GitHub issue templates.

## [4.0.1] - 2024.10.31

### Fixed

- Fixed bug in `Validator` class which was attempting to validate non-required fields.

### [4.0.0] - 2024.09.09

### Changed

- Rewrote entire library to utilize a `ValidationRuleInterface` rather than static methods. 
This update is not backwards compatible.

## [3.0.0] - 2023.05.14

### Changed

- Changed `as` method to return `bool` instead of throwing an exception.

## [2.2.0] - 2023.05.11

### Added

- Added `$require_existing` to `as` method.

## [2.1.0] - 2023.05.03

### Added

- Added `uuid` and `uuidv4` methods.

## [2.0.0] - 2023.01.26

### Added

- Added support for PHP 8.

## [1.3.0] - 2021.02.05

### Added

- Added the ability to specify multiple rules using the `as` method.

## [1.2.0] - 2021.01.27

### Added

- Added the `array` rule to the `as` method.

## [1.1.0] - 2021.01.13

### Added

- Added the following methods:
    - `null`
    - `numeric`
    - `date`
    - `as`

## [1.0.1] - 2020.09.14

### Fixed

- Updated accuracy of the `json` method.

## [1.0.0] - 2020.07.27

### Added

- Initial release.
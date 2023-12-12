# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.1.0...master)

### Changed

- Add `GisIntelligentSearchParameters` class.
- Add `AddressFormat` class.
- Add `GisGeocodeRequestParameters` class.
- Upgrade PHPCS and PHPCBF to 3.8.0.
- Replace PHPUnit annotations with attributes.
- Drop support for PHP 8.0.
- Include PHP 8.3 in CI pipeline.
- Upgrade `psr/http-message` to version 2.0.
- Upgrade PHPUnit to version 10.5.

## [0.1.0](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.9...0.1.0) - 2023-08-03

### Changed

- Drop support for PHP 7.4.
- Replace deprecated `php-http/message-factory` with `psr/http-factory-implementation`.
- Use PHPStan docker image instead of PHAR, include `phpstan/phpstan-phpunit` extension.

## [0.0.9](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.8...0.0.9) - 2023-05-16

### Added

- `getUnits` method in `Wialon` class to return all units.

## [0.0.8](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.7...0.0.8) - 2023-04-05

### Changed

- `RequestFactory` construct accepts `UriInterface` instance.
- `Wialon@baseUri` can update service configured base URI.

## [0.0.7](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.6...0.0.7) - 2023-03-29

### Added

- `geofencesByResourceId` method in `Wialon` class to return geofences in specified resource.

## [0.0.6](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.5...0.0.6) - 2023-02-24

### Added

- `baseUri` method to `Wialon` class to return configured base URI value.

## [0.0.5](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.4...0.0.5) - 2023-01-09

### Added

- PHPDoc comments for public methods.

## [0.0.4](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.3...0.0.4) - 2023-01-08

### Added

- Add license to source files.
- Add README
- Add CHANGELOG

## [0.0.3](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.2...0.0.3) - 2022-12-08

### Added

- Implement getLocations.

## [0.0.2](https://gitlab.com/xint0-open-source/wialon-php/-/compare/0.0.1...0.0.2) - 2022-12-08

### Added

- Implement unitByName.

## [0.0.1](https://gitlab.com/xint0-open-source/wialon-php/-/compare/7b2667d8f2f085f2fc88b619708f447b6da76c33...0.0.1) - 2022-12-07

### Added

- Initial release.
  - Implement login.
  - Implement logout.
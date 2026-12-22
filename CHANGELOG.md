# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]
### Changed
- With `DF_SCRIPTING_DISABLE=all`, a local email service uses the mail command of the instance; a command in the service configuration is refused (503).

## [0.14.2] - 2026-11-18
- Stability and reliability improvements.

## [0.8.0] - 2017-12-28
### Added
- Added package discovery
### Fixed
- DF-1150 Update copyright and support email
- Fixed deprecated function use on Local and SMTP email service

## [0.7.0] - 2017-11-03
### Added
- DF-1191 Added attachment support for email services and email templates
- Upgrade Swagger to OpenAPI 3.0 specification
- Fix SMTP port casting as integer

## [0.6.0] - 2017-08-17
### Changed
- Reworking API doc usage and generation

## [0.5.0] - 2017-07-27
- Give Sparkpost its own config

## [0.4.0] - 2017-06-05
### Added
- Add Sparkpost support and guzzle requirement to composer
- Add backward compatibility support for existing SMTP configuration
### Changed
- Cleanup - removal of php-utils dependency

## [0.3.0] - 2017-04-21
### Changed
- Update config handling to latest from df-core

## [0.2.0] - 2017-03-03
- Major restructuring to upgrade to Laravel 5.4 and be more dynamically available

## [0.1.1] - 2017-01-16
### Changed
- Update dependencies for latest df-core
- DF-920 Allowing SMTP service without authentication

## 0.1.0 - 2016-11-30
First official release working with the new [dreamfactory](https://github.com/dreamfactorysoftware/dreamfactory) project.

[Unreleased]: https://github.com/dreamfactorysoftware/df-email/compare/0.8.0...HEAD
[0.8.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.7.0...0.8.0
[0.7.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.6.0...0.7.0
[0.6.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.5.0...0.6.0
[0.5.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.4.0...0.5.0
[0.4.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.3.0...0.4.0
[0.3.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.2.0...0.3.0
[0.2.0]: https://github.com/dreamfactorysoftware/df-email/compare/0.1.1...0.2.0
[0.1.1]: https://github.com/dreamfactorysoftware/df-email/compare/0.1.0...0.1.1

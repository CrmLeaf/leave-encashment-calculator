# Changelog

Notable changes to `crmleaf/leave-encashment-calculator`.

Format per [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versioning
per [Semantic Versioning](https://semver.org/spec/v2.0.0.html) - with one extra
rule this package observes, because it computes statutory figures:

> **Any change that alters a published result is at minimum a minor release**,
> and is listed under `Changed` with the notification, circular or Act section
> that prompted it.

## [Unreleased]

## [1.0.0] - 2026-08-12

### Added

- Initial release. Encashes unused earned leave at separation and works out how much of it escapes tax, including the lifetime cap that counts exemptions already claimed from earlier employers.

### Statutory basis

- Income-tax Act 1961, section 10(10AA) - fully exempt for a government employee, and for everyone else the least of four figures, against a lifetime exemption ceiling of ₹25 lakh.

[Unreleased]: https://github.com/crmleaf/leave-encashment-calculator/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/crmleaf/leave-encashment-calculator/releases/tag/v1.0.0

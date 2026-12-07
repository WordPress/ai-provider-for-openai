# Changelog

All notable changes to this project will be documented in this file.  The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased] - TBD

## [1.3.1] - 2026-12-07
**Note: This version bumps the WordPress minimum supported version from 6.9 to 7.0.**

### Changed
- Bump WordPress tested-up-to version 7.2 ([#62](https://github.com/WordPress/ai-provider-for-openai/pull/62)).
- Bump WordPress minimum supported version to 7.0 ([#62](https://github.com/WordPress/ai-provider-for-openai/pull/62)).

### Fixed
- Disabled strict mode for function tools to support schemas such as uniqueItems and preserve optional properties ([#61](https://github.com/WordPress/ai-provider-for-openai/pull/61)).

### Developer
- Add Dependabot config and dependency review and Plugin Check workflows ([#63](https://github.com/WordPress/ai-provider-for-openai/pull/63)).
- Bump `actions/checkout` from 5.0.1 to 7.0.1 ([#66](https://github.com/WordPress/ai-provider-for-openai/pull/66)).
- Bump `actions/github-script` from 7.0.1 to 9.0.0 ([#66](https://github.com/WordPress/ai-provider-for-openai/pull/66)).
- Bump `dealerdirect/phpcodesniffer-composer-installer` from v1.2.0 to v1.2.1 ([#64](https://github.com/WordPress/ai-provider-for-openai/pull/64)).
- Bump `phpcsstandards/phpcsutils` from 1.2.2 to 1.2.3 ([#64](https://github.com/WordPress/ai-provider-for-openai/pull/64)).
- Bump `phpstan/phpstan` from 2.1.38 to 2.3.7 ([#65](https://github.com/WordPress/ai-provider-for-openai/pull/65)).
- Bump `shivammathur/setup-php` from 2.37.2 to 2.40.0 ([#66](https://github.com/WordPress/ai-provider-for-openai/pull/66)).
- Bump `slevomat/coding-standard` from 8.27.1 to 8.32.0 ([#65](https://github.com/WordPress/ai-provider-for-openai/pull/65)).
- Bump `squizlabs/php_codesniffer` from 4.0.1 to 4.0.4 ([#64](https://github.com/WordPress/ai-provider-for-openai/pull/64)).

## [1.3.0] - 2026-11-18
### Added
- Extensible OpenAI API profiles for alternate request routing, request preparation, response normalization, model catalog parsing, operation support, and cache identity. Profiles can be supplied through profile-aware authentication or the `ai_provider_for_openai_api_profile` filter ([#41](https://github.com/WordPress/ai-provider-for-openai/pull/41)).
- Preserve standard OpenAI behavior when no profile is supplied, and reject unsupported operations before authentication or transport ([#41](https://github.com/WordPress/ai-provider-for-openai/pull/41)).
- Support for classifying documented GPT-6 models (`gpt-6-astra`, `gpt-6-luna`, `gpt-6-sol`, and `gpt-6.1-sol`) as reasoning models that accept text and image input ([#54](https://github.com/WordPress/ai-provider-for-openai/pull/54)).

### Fixed
- Avoid listing models when resolving explicit OpenAI text model IDs, so model lookup doesn’t depend on the models-list endpoint. ([#23](https://github.com/WordPress/ai-provider-for-openai/pull/23)).
- Provider logo URL resolution for symlinked plugin installations to avoid WordPress 7.0 “doing it wrong” notices and ensure valid assets are recognized ([#49](https://github.com/WordPress/ai-provider-for-openai/pull/49)).

## [1.2.0] - 2026-09-21
### Added
- Support for text to speech conversion ([#42](https://github.com/WordPress/ai-provider-for-openai/pull/42)).
- PHPUnit CI matrix for `wordpress/php-ai-client` versions 1.3.1 and 1.4.0 ([#39](https://github.com/WordPress/ai-provider-for-openai/pull/39)).
- WordPress Playground preview blueprint ([#46](https://github.com/WordPress/ai-provider-for-openai/pull/46)).

### Changed
- Preserve reasoning items and reasoning token usage across multi-turn Responses API calls ([#26](https://github.com/WordPress/ai-provider-for-openai/pull/26)).

## [1.1.0] - 2026-08-17
### Added
- Support for OpenAI embedding models, including batch inputs, custom dimensions, token usage, and result metadata ([#34](https://github.com/WordPress/ai-provider-for-openai/pull/34)).
- Support for fine-tuned OpenAI models by deriving capabilities from their underlying base models ([#17](https://github.com/WordPress/ai-provider-for-openai/pull/17)).
- Support for editing and refining generated images using reference images and OpenAI’s image-editing endpoint ([#29](https://github.com/WordPress/ai-provider-for-openai/pull/29)).
- A `TokenLimitReachedException` when OpenAI responses are incomplete because the maximum output-token limit was reached ([#10](https://github.com/WordPress/ai-provider-for-openai/pull/10)).

### Changed
- Made sampling-option capabilities model-aware for reasoning models, added Responses API support for log probabilities, and reject incompatible sampling and reasoning configurations before sending a request ([#40](https://github.com/WordPress/ai-provider-for-openai/pull/40)).
- Bumped WordPress tested-up-to version 7.1 ([#43](https://github.com/WordPress/ai-provider-for-openai/pull/43)).

### Fixed
- Function-call name handling for names that do not meet OpenAI’s naming requirements, while preserving the original PHP AI Client function names returned to callers ([#31](https://github.com/WordPress/ai-provider-for-openai/pull/31)).

## [1.0.3] - 2026-05-13
### Added
- Add a provider logo to the metadata if the client version > 1.3.0 ([#19](https://github.com/WordPress/ai-provider-for-openai/pull/19)).

### Fixed
- Fix mapping of models that support multimodal inputs ([#22](https://github.com/WordPress/ai-provider-for-openai/pull/22)).

## [1.0.2] - 2026-03-04
### Added
- Add plugin directory assets by @shaunandrews in https://github.com/WordPress/ai-provider-for-openai/pull/7
- Add provider description by @felixarntz in https://github.com/WordPress/ai-provider-for-openai/pull/12

### Changed
- Update tags in readme.txt by @jeffpaul in https://github.com/WordPress/ai-provider-for-openai/pull/9

### Fixed
- Fix missing input and output modality combinations. by @felixarntz in https://github.com/WordPress/ai-provider-for-openai/pull/11

## [1.0.1] - 2026-02-23
### Added
- Initial release of the plugin
- Support for GPT text generation models
- Support for DALL-E image generation models
- Function calling support
- Web search support

## [1.0.0] - 2026-02-11
### Added
- Initial release of the Composer package

[Unreleased]: https://github.com/WordPress/ai-provider-for-openai/compare/1.3.1...HEAD
[1.3.1]: https://github.com/WordPress/ai-provider-for-openai/compare/1.3.0...1.3.1
[1.3.0]: https://github.com/WordPress/ai-provider-for-openai/compare/1.2.0...1.3.0
[1.2.0]: https://github.com/WordPress/ai-provider-for-openai/compare/1.1.0...1.2.0
[1.1.0]: https://github.com/WordPress/ai-provider-for-openai/compare/1.0.3...1.1.0
[1.0.3]: https://github.com/WordPress/ai-provider-for-openai/compare/1.0.2...1.0.3
[1.0.2]: https://github.com/WordPress/ai-provider-for-openai/compare/1.0.1...1.0.2
[1.0.1]: https://github.com/WordPress/ai-provider-for-openai/compare/1.0.0...1.0.1
[1.0.0]: https://github.com/WordPress/ai-provider-for-openai/tree/1.0.0
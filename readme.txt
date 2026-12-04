=== AI Provider for OpenAI ===
Contributors:      wordpressdotorg
Tags:              ai, openai, gpt, artificial-intelligence, connector
Requires at least: 7.0
Tested up to:      7.2
Stable tag:        1.3.1
Requires PHP:      7.4
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

AI Provider for OpenAI for the PHP AI Client SDK.

== Description ==

This plugin provides OpenAI integration for the PHP AI Client SDK. It enables WordPress sites to use OpenAI's GPT models for text generation, DALL-E for image generation, and other AI capabilities.

**Features:**

* Text generation with GPT models
* Image generation with DALL-E models
* Function calling support
* Web search support
* Automatic provider registration

Available models are dynamically discovered from the OpenAI API, including GPT models for text generation, DALL-E and GPT Image models for image generation, and TTS models for text-to-speech.

**Requirements:**

* PHP 7.4 or higher
* WordPress 7.0 or higher
* OpenAI API key

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/ai-provider-for-openai/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure your OpenAI API key via the `OPENAI_API_KEY` environment variable or constant

== Frequently Asked Questions ==

= How do I get an OpenAI API key? =

Visit the [OpenAI Platform](https://platform.openai.com/) to create an account and generate an API key.

= Does this plugin work without the PHP AI Client? =

No, this plugin requires the PHP AI Client plugin to be installed and activated. It provides the OpenAI-specific implementation that the PHP AI Client uses.

== Changelog ==

= 1.3.1 - 2026-12-04 =

**Changed**

- Bump WordPress tested-up-to version 7.2 ([#62](https://github.com/WordPress/ai-provider-for-openai/pull/62)).
- Bump WordPress minimum supported version to 7.0 ([#62](https://github.com/WordPress/ai-provider-for-openai/pull/62)).

**Fixed**

- Disabled strict mode for function tools to support schemas such as uniqueItems and preserve optional properties ([#61](https://github.com/WordPress/ai-provider-for-openai/pull/61)).

= 1.3.0 - 2026-11-18 =

**Added**

- Extensible OpenAI API profiles for alternate request routing, request preparation, response normalization, model catalog parsing, operation support, and cache identity. Profiles can be supplied through profile-aware authentication or the `ai_provider_for_openai_api_profile` filter ([#41](https://github.com/WordPress/ai-provider-for-openai/pull/41)).
- Preserve standard OpenAI behavior when no profile is supplied, and reject unsupported operations before authentication or transport ([#41](https://github.com/WordPress/ai-provider-for-openai/pull/41)).
- Support for classifying documented GPT-6 models (`gpt-6-astra`, `gpt-6-luna`, `gpt-6-sol`, and `gpt-6.1-sol`) as reasoning models that accept text and image input ([#54](https://github.com/WordPress/ai-provider-for-openai/pull/54)).

**Fixed**

- Avoid listing models when resolving explicit OpenAI text model IDs, so model lookup doesn’t depend on the models-list endpoint. ([#23](https://github.com/WordPress/ai-provider-for-openai/pull/23)).
- Provider logo URL resolution for symlinked plugin installations to avoid WordPress 7.0 “doing it wrong” notices and ensure valid assets are recognized ([#49](https://github.com/WordPress/ai-provider-for-openai/pull/49)).

= 1.2.0 - 2026-09-21 =

**Added**

* Support for text to speech conversion ([#42](https://github.com/WordPress/ai-provider-for-openai/pull/42)).
* PHPUnit CI matrix for `wordpress/php-ai-client` versions 1.3.1 and 1.4.0 ([#39](https://github.com/WordPress/ai-provider-for-openai/pull/39)).
* WordPress Playground preview blueprint ([#46](https://github.com/WordPress/ai-provider-for-openai/pull/46)).

**Changed**

* Preserve reasoning items and reasoning token usage across multi-turn Responses API calls ([#26](https://github.com/WordPress/ai-provider-for-openai/pull/26)).

Older changelog entries can be found in the [CHANGELOG.md](https://github.com/WordPress/ai-provider-for-openai/blob/trunk/CHANGELOG.md) file.

== Upgrade Notice ==

= 1.3.1 =
This version bumps the WordPress minimum supported version from 6.9 to 7.0.

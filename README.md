# AI Provider for OpenAI

![AI Provider for OpenAI](https://github.com/WordPress/ai-provider-for-openai/blob/trunk/.wordpress-org/banner-1544x500.png)

![Required PHP Version](https://img.shields.io/wordpress/plugin/required-php/ai-provider-for-openai?label=Requires%20PHP) ![Required WordPress Version](https://img.shields.io/wordpress/plugin/wp-version/ai-provider-for-openai?label=Requires%20WordPress) ![WordPress Tested Up To](https://img.shields.io/wordpress/plugin/tested/ai-provider-for-openai?label=WordPress) [![GPL-2.0-or-later License](https://img.shields.io/github/license/wordpress/ai-provider-for-openai.svg?label=License)](https://github.com/WordPress/ai-provider-for-openai/blob/trunk/LICENSE)

![WordPress.org Rating](https://img.shields.io/wordpress/plugin/rating/ai-provider-for-openai?label=WP.org%20Rating) ![WordPress Plugin Downloads](https://img.shields.io/wordpress/plugin/dt/ai-provider-for-openai?label=WP.org%20Downloads) ![WordPress Plugin Active Installs](https://img.shields.io/wordpress/plugin/installs/ai-provider-for-openai?label=WP.org%20Active%20Installs) [![WordPress Playground Demo](https://img.shields.io/wordpress/plugin/v/ai-provider-for-openai?logo=wordpress&logoColor=FFFFFF&label=Live%20Demo&labelColor=3858E9&color=3858E9)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/WordPress/ai-provider-for-openai/trunk/.wordpress-org/blueprints/blueprint.json)

[![CI](https://github.com/WordPress/ai-provider-for-openai/actions/workflows/ci.yml/badge.svg)](https://github.com/WordPress/ai-provider-for-openai/actions/workflows/ci.yml) [![Plugin Check](https://github.com/WordPress/ai-provider-for-openai/actions/workflows/plugin-check.yml/badge.svg)](https://github.com/WordPress/ai-provider-for-openai/actions/workflows/plugin-check.yml) [![Dependency Review](https://github.com/WordPress/ai-provider-for-openai/actions/workflows/dependency-review.yml/badge.svg)](https://github.com/WordPress/ai-provider-for-openai/actions/workflows/dependency-review.yml)

> An AI Provider for OpenAI for the [PHP AI Client](https://github.com/WordPress/php-ai-client) SDK. Works as both a Composer package and a WordPress plugin.

## Requirements

- PHP 7.4 or higher
- WordPress 7.0 or higher
- OpenAI API key

## Installation

### As a Composer Package

```bash
composer require wordpress/ai-provider-for-openai
```

### As a WordPress Plugin

1. Download the plugin files
2. Upload to `/wp-content/plugins/ai-provider-for-openai/`
3. Ensure the PHP AI Client plugin is installed and activated
4. Activate the plugin through the WordPress admin

## Usage

### With WordPress

The provider automatically registers itself with the PHP AI Client on the `init` hook. Simply ensure both plugins are active and configure your API key:

```php
// Set your OpenAI API key (or use the OPENAI_API_KEY environment variable)
putenv('OPENAI_API_KEY=your-api-key');

// Use the provider
$result = AiClient::prompt('Hello, world!')
    ->usingProvider('openai')
    ->generateTextResult();
```

### As a Standalone Package

```php
use WordPress\AiClient\AiClient;
use WordPress\OpenAiAiProvider\Provider\OpenAiProvider;

// Register the provider
$registry = AiClient::defaultRegistry();
$registry->registerProvider(OpenAiProvider::class);

// Set your API key
putenv('OPENAI_API_KEY=your-api-key');

// Generate text
$result = AiClient::prompt('Explain quantum computing')
    ->usingProvider('openai')
    ->generateTextResult();

echo $result->toText();
```

## Supported Models

Available models are dynamically discovered from the OpenAI API. This includes GPT models for text generation, DALL-E and GPT Image models for image generation, and TTS models for text-to-speech. See the [OpenAI documentation](https://platform.openai.com/docs/models) for the full list of available models.

## Hosted tool search (experimental, opt-in)

This provider can enable OpenAI-hosted tool search on eligible requests, deferring the
parameter schemas of selected functions until the model searches for them. It is
**off by default**: opt in per request, per function, or with a function-count threshold.
No new prompt-builder method is needed:

```php
// $functions is an ordinary list of SDK FunctionDeclaration objects.
$config = new \WordPress\AiClient\Providers\Models\DTO\ModelConfig();
$config->setCustomOptions(['deferredLoading' => true]);

$result = AiClient::prompt('Find the relevant content')
    ->usingModel(OpenAiProvider::model('gpt-5.4'))
    ->usingModelConfig($config)
    ->usingFunctionDeclarations(...$functions)
    ->generateTextResult();
```

### When to opt in

Search pays off for **large function schemas continued with `previous_response_id`**.
Function count alone does not predict a saving. A live gpt-5.5 run (one weather prompt
per row, input tokens) during review showed:

| Catalog | Flow | Turn 1 | Turn 2 (cached) | Total |
|---|---|---|---|---|
| 12 small functions | eager | 378 | 433 (0) | 811 |
| 12 small functions | search, stateless | 973 | 444 (0) | 1,417 |
| 30 larger functions | eager | 7,735 | 7,790 (5,632) | 15,525 |
| 30 larger functions | search, stateless | 1,899 | 7,802 (0) | 9,701 |
| 30 larger functions | search, `previous_response_id` | 1,898 | 1,967 (0) | 3,865 |

- Small catalogs cost more with search, and the search adds a reasoning step
  (70 output tokens against 26 eager in that run).
- In stateless flows, follow-up turns go eager and miss the prompt cache, so most of
  a large catalog's first-turn saving disappears over two turns.
- With `previous_response_id`, the large catalog used about 75% fewer input tokens.

These are single runs, not a benchmark; measure your own workload before opting in broadly.

Eligible models follow OpenAI's documented "GPT-5.4 and later" range: `gpt-5.4` and
later GPT-5.x base, `-pro`, and `-mini` models (for example `gpt-5.5`), named GPT-6+
variants (for example `gpt-6-astra` or `gpt-6.1-sol`), and their dated snapshots.
Variants without verified support, such as `-nano`, `-codex`, and `-chat-latest`
aliases, retain eager loading. If OpenAI or an alternate endpoint rejects `tool_search`
or `defer_loading` (HTTP 400/422 naming either), the provider retries the request once
with every function eager instead of failing. This experiment
uses **OpenAI-managed conversation state**, not stateless message replay. Requests
with `store: false`, replayed model messages/reasoning, or function results without
a `previous_response_id` keep functions eager. The provider never changes `store`
or manages response IDs on the application's behalf.

Web search is independent and does not count toward the threshold. Explicit
`tool_choice` values other than `auto` keep functions eager so that forced or
restricted tool choice does not accidentally become a discovery call.

### Function annotations and request options

Function annotations can opt individual functions in or keep them eager:

```php
$weather = new \WordPress\AiClient\Tools\DTO\FunctionDeclaration(
    'get_weather',
    'Gets the weather',
    null,
    ['deferredLoading' => true]
);
```

Use existing model configuration for the request-wide default:

```php
$config = new \WordPress\AiClient\Providers\Models\DTO\ModelConfig();
$config->setCustomOptions(['deferredLoading' => true]);
// $config->setCustomOptions(['deferredLoading' => false]); // Disable, including annotations.
// $config->setCustomOption('openai_tool_search_threshold', 20); // Defer when more than 20 functions.

$result = AiClient::prompt('Find the relevant content')
    ->usingModel(OpenAiProvider::model('gpt-5.4'))
    ->usingModelConfig($config)
    ->usingFunctionDeclarations(...$functions)
    ->generateTextResult();
```

Precedence on an eligible model/request:

1. Request `deferredLoading: false` or an explicit threshold `false` disables all
   deferral, including per-function opt-ins.
2. Per-function `deferredLoading: false` keeps that function eager;
   `true` makes it searchable regardless of the threshold.
3. Unannotated functions use request `deferredLoading: true`, if set; otherwise
   they are deferred only when `openai_tool_search_threshold` is set and the
   function count exceeds it. With no threshold set (the default), they stay eager.

The threshold accepts a non-negative integer or `false`. `0` defers any non-empty
inventory unless an individual function opts out. Search is added only if at least
one function is deferred. `deferredLoading` values must be booleans. Unknown annotations
are ignored, not copied into OpenAI tools or parameter schemas. Both policy options
are consumed locally and never sent to OpenAI.

Per-function annotations require `FunctionDeclaration::getAnnotations()`, added in
php-ai-client 1.5.0. Threshold and request-level policy also work on older SDKs
(1.3.1+) without that accessor. No new core message types or model options are required.

### Conversation history and execution

Hosted search runs at OpenAI; applications execute only ordinary returned function
calls, never `tool_search_call`. OpenAI retains search results and namespace data.
The provider validates hosted search output, exposes the response ID as usual, and
sets `$result->getAdditionalData()['tool_search']['continuation']` to
`previous_response_id` when search was used. Discovery items are **not** retained by
`toMessages()` or serialized message history. Client-executed discovery is rejected.

Continue with the existing custom option and **only new input or function results**:

```php
$config->setCustomOption('previous_response_id', $result->getId());

// $functionResponse contains the authorized function's result and its call ID.
$nextResult = AiClient::prompt()
    ->withFunctionResponse($functionResponse)
    ->usingModel(OpenAiProvider::model('gpt-5.4'))
    ->usingModelConfig($config)
    ->usingFunctionDeclarations(...$functions)
    ->generateTextResult();
```

Do not include the previous model response or reasoning in this request: the server
already has it. Keep passing current declarations for name mapping and discovery.
Use the latest response ID on each subsequent turn. A search-only response carries
an empty candidate (no executable function) and the continuation hint; applications
can inspect it and decide whether to continue within their existing turn budget.
An application with a no-storage policy must keep `store: false` and eager loading.

The eager fallback prevents new discovery in stateless requests; it cannot reconstruct
discovery context from an earlier searched response. Once search has been used,
continue that conversation through its response ID, or start a new conversation.

Tool discovery is not authorization. Validate tool names, arguments, permissions,
and approvals against the application's current tool registry before executing them,
especially when replaying history containing previously loaded tools.

### Evidence and limitations

- [OpenAI](https://developers.openai.com/api/docs/guides/tools-tool-search) documents
  hosted search for GPT-5.4 and later compatible Responses models. Deferred flat
  functions still expose their names/descriptions; the main saving is parameter
  schemas, not request-upload size. Namespaces can save more but require meaningful
  grouping metadata, so this provider does not invent them.
- [Vercel AI SDK v7](https://ai-sdk.dev/providers/ai-sdk-providers/openai) exposes
  `openai.tools.toolSearch()` and per-tool `providerOptions.openai.deferLoading`.
  Its documented API is explicit rather than count-triggered.
- [Vercel's Anthropic provider](https://ai-sdk.dev/providers/ai-sdk-providers/anthropic)
  similarly uses provider-defined search and deferred-loading options.

Research checked 2026-09-09; model range rechecked 2026-12-02 (OpenAI lists
`tool_search` for `gpt-5.4-mini` but not `gpt-5.4-nano`). The optional threshold is
a tunable policy, not an OpenAI requirement or a measured performance guarantee. Compare
eager vs deferred behavior on the same tasks at 10, 11, 20, and 50 functions, including
small and large schemas.
Measure task success, wrong/missed tool selections, total input/output tokens, cache
hits, and end-to-end latency across multiple turns. Hosted search can add latency and
extra model work; keep an opt-out and collect evidence before generalizing the policy.
Unit tests verify wire construction and server-continuation plumbing, not real-world
quality or savings. Stateless replay of discovery remains outside this experiment.
This model currently exposes non-streaming generation; streaming support is outside
this change.

## Configuration

The provider uses the `OPENAI_API_KEY` environment variable for authentication. You can set this in your environment or via PHP:

```php
putenv('OPENAI_API_KEY=your-api-key');
```

## Extending OpenAI API profiles

The provider supports alternate OpenAI API dialects without requiring a fork. A custom request authentication implementation can implement `OpenAiApiProfileAwareAuthenticationInterface` and return an `OpenAiApiProfileInterface` instance. The profile can adapt operation support, endpoint URLs, requests, responses, model metadata, and model-cache isolation while the authentication object remains responsible for credentials.

The PHP AI Client currently validates replacement OpenAI authentication against its API-key DTO. Pass profile-aware authentication through `OpenAiApiProfileRequestAuthenticationAdapter` before registering it with `setProviderRequestAuthentication()`. The adapter only satisfies that registry compatibility check; request authentication and profile selection are delegated to the wrapped implementation.

WordPress integrations may also supply or replace a profile with the `ai_provider_for_openai_api_profile` filter. Profile request changes are applied before authentication, and response normalization is applied only after a successful HTTP response. Because a profile can change where authenticated requests are sent, only trusted code should provide one.

When no profile-aware authentication is bound and no filter supplies a profile, request and cache behavior is unchanged. The filter also runs for plain API-key authentication, so a supplied profile can route that API key to its chosen endpoint.

Profiles must support `OpenAiApiOperation::LIST_MODELS`: provider availability and model discovery use the model catalog, including on cache misses. Other operations (text, images, embeddings, and text-to-speech) may be rejected individually before credentials are applied or a request is sent.

Hosted tool search is opt-in for profiles: functions stay eager unless `supportsOperation(OpenAiApiOperation::TOOL_SEARCH)` returns true. Return true only when the profile's endpoint accepts the `tool_search` tool and `defer_loading` functions.

### Maintainers

Maintainers for this repo are [David Stone (@superdav42)](https://github.com/superdav42), [Felix Arntz (@felixarntz)](https://github.com/felixarntz), [Jason Adams (@JasonTheAdams)](https://github.com/JasonTheAdams), [Jeffrey Paul (@jeffpaul)](https://github.com/jeffpaul), and [Lauri Saarni (@saarnilauri)](https://github.com/saarnilauri); all can be reached using the [@WordPress/ai-provider-for-openai-maintainers](https://github.com/orgs/WordPress/teams/ai-provider-for-openai-maintainers) team.
<?php

/**
 * PSR-4 autoloader for the AI Provider for OpenAI package.
 *
 * @since 1.0.0
 *
 * @package WordPress\OpenAiAiProvider
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    return;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'WordPress\\OpenAiAiProvider\\';
    $baseDir = __DIR__ . '/';

    $len = strlen($prefix);

    if (strncmp($class, $prefix, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

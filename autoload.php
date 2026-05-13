<?php

declare(strict_types=1);

/**
 * GeoRanker PHP SDK – PSR-4-style autoloader (no Composer required).
 *
 * Include this file once before using any GeoRanker class:
 *
 *   require_once __DIR__ . '/autoload.php';
 *
 *   use GeoRanker\GeoRankerClient;
 *   use GeoRanker\Serp\SerpRequest;
 *
 *   $client = new GeoRankerClient('your-api-key');
 */

spl_autoload_register(static function (string $class): void {
    // Only handle classes under the GeoRanker namespace.
    $prefix = 'GeoRanker\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file      = __DIR__ . '/src/' . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

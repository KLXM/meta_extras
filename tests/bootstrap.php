<?php

/*
 * The tests need a booted REDAXO installation (media pool, meta fields) – path to its
 * bootstrap in REDAXO_BOOTSTRAP, e.g. in the core's development repository:
 *
 *     REDAXO_BOOTSTRAP=/path/to/redaxo/.tools/bootstrap.php vendor/bin/phpunit -c /path/to/meta_extras/phpunit.dist.xml
 *
 * Without REDAXO_BOOTSTRAP they are skipped.
 */

$bootstrap = getenv('REDAXO_BOOTSTRAP');
if (is_string($bootstrap) && '' !== $bootstrap) {
    require $bootstrap;
    define('KLXM_META_INTEGRATION', true);
} else {
    require dirname(__DIR__) . '/vendor/autoload.php';
    define('KLXM_META_INTEGRATION', false);
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'Klxm\\Meta\\Tests\\';
    if (str_starts_with($class, $prefix)) {
        $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

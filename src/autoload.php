<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * PSR-4 autoloader for the GlpiMarkdownPlus\ namespace.
 *
 *   GlpiMarkdownPlus\Foo\Bar   ->   src/Foo/Bar.php
 *
 * Path B: we keep the project's own namespace instead of adopting
 * GLPI's GlpiPlugin\Memarkdown convention, so we register our own
 * autoloader rather than relying on GLPI's built-in plugin autoloader.
 * ---------------------------------------------------------------------
 */

spl_autoload_register(static function (string $class): void {
    $prefix  = 'GlpiMarkdownPlus\\';
    $baseDir = __DIR__ . '/'; // this file lives in src/, so src/ is the root

    $len = strlen($prefix);
    if (strncmp($class, $prefix, $len) !== 0) {
        return; // not our namespace; let other autoloaders handle it
    }

    $relative = substr($class, $len);
    $file     = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});
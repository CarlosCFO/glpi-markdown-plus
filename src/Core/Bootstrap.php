<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Bootstrap
 * ---------------------------------------------------------------------
 *
 * Central entry point for the plugin internal architecture.
 */

namespace GlpiMarkdownPlus\Core;

use GlpiMarkdownPlus\Hooks\Assets;

class Bootstrap
{
    /**
     * Initialize the plugin services.
     */
    public static function init(): void
    {
        self::registerAssets();
    }

    /**
     * Register frontend assets.
     */
    private static function registerAssets(): void
    {
        Assets::register();
    }
}
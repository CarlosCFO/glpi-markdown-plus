<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Asset Registration Service
 * ---------------------------------------------------------------------
 *
 * Namespace fix (step 1): this file lives in src/Hooks/, so under PSR-4
 * its namespace must be GlpiMarkdownPlus\Hooks — which is exactly what
 * Bootstrap imports via `use GlpiMarkdownPlus\Hooks\Assets;`.
 * Previously it declared `namespace GlpiMarkdownPlus;`, so that call
 * resolved to a class that did not exist.
 */

namespace GlpiMarkdownPlus\Hooks;

class Assets
{
    /**
     * Register CSS and JavaScript assets.
     *
     * GLPI 11+ serves plugin assets from the public/ folder; GLPI 10.x
     * serves them from the plugin root. Hook key stays the slug 'memarkdown'.
     */
    public static function register(): void
    {
        global $PLUGIN_HOOKS;

        if (version_compare(GLPI_VERSION, '11.0.0', '>=')) {

            $PLUGIN_HOOKS['add_css']['memarkdown'] = 'public/css/markdown.css';

            $PLUGIN_HOOKS['add_javascript']['memarkdown'] = [
                'public/js/markdown-converter.js',
                'public/js/markdown-toggle.js',
                'public/js/markdown-init.js',
            ];

        } else {

            $PLUGIN_HOOKS['add_css']['memarkdown'] = 'css/markdown.css';

            $PLUGIN_HOOKS['add_javascript']['memarkdown'] = [
                'js/markdown-converter.js',
                'js/markdown-toggle.js',
                'js/markdown-init.js',
            ];

        }
    }
}
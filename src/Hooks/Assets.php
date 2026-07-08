<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Asset Registration Service
 * ---------------------------------------------------------------------
 */

namespace GlpiMarkdownPlus;

class Assets
{
    /**
     * Register CSS and JavaScript assets.
     */
    public static function register(): void
    {
        global $PLUGIN_HOOKS;

        if (version_compare(GLPI_VERSION, '11.0.0', '>=')) {

            $PLUGIN_HOOKS['add_css']['memarkdown'] = 'public/css/markdown.css';

            $PLUGIN_HOOKS['add_javascript']['memarkdown'] = [
                'public/js/markdown-converter.js',
                'public/js/markdown-toggle.js',
                'public/js/markdown-init.js'
            ];

        } else {

            $PLUGIN_HOOKS['add_css']['memarkdown'] = 'css/markdown.css';

            $PLUGIN_HOOKS['add_javascript']['memarkdown'] = [
                'js/markdown-converter.js',
                'js/markdown-toggle.js',
                'js/markdown-init.js'
            ];

        }
    }
}
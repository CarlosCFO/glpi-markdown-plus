<?php

namespace GlpiMarkdownPlus\Core;

/**
 * Plugin metadata and requirements.
 *
 * Single source of truth for what GLPI shows and checks about the plugin.
 * setup.php's plugin_version_memarkdown() and the check_* callbacks
 * delegate here so identity/version live in exactly one place.
 *
 * Note: the GLPI plugin *slug* stays `memarkdown` (directory, function
 * prefix, hook keys, text domain) for upstream compatibility; the
 * *display name* below is the fork identity.
 */
class PluginInfo
{
    public static function version(): array
    {
        return [
            'name'         => 'GLPI Markdown Plus',
            'version'      => PLUGIN_MEMARKDOWN_VERSION,
            'author'       => 'Carlos Alberto Correa Filho - IPT.br — fork de MeMarkdown (HellrazorX64)',
            'license'      => 'MIT',
            'homepage'     => 'https://github.com/CarlosCFO/glpi-markdown-plus',
            'requirements' => [
                'glpi' => [
                    'min' => PLUGIN_MEMARKDOWN_MIN_GLPI,
                    'max' => PLUGIN_MEMARKDOWN_MAX_GLPI,
                ],
            ],
        ];
    }

    /**
     * Verify GLPI is within the supported version range.
     * Prints GLPI's native incompatibility message on failure.
     */
    public static function checkPrerequisites(): bool
    {
        if (
            version_compare(GLPI_VERSION, PLUGIN_MEMARKDOWN_MIN_GLPI, 'lt')
            || version_compare(GLPI_VERSION, PLUGIN_MEMARKDOWN_MAX_GLPI, 'ge')
        ) {
            if (method_exists('Plugin', 'messageIncompatible')) {
                echo \Plugin::messageIncompatible(
                    'core',
                    PLUGIN_MEMARKDOWN_MIN_GLPI,
                    PLUGIN_MEMARKDOWN_MAX_GLPI
                );
            }
            return false;
        }
        return true;
    }

    /**
     * Configuration check. No configuration required (yet).
     */
    public static function checkConfig(bool $verbose = false): bool
    {
        return true;
    }
}
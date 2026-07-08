<?php

namespace GlpiMarkdownPlus\Core;

/**
 * Plugin metadata and requirements.
 */
class PluginInfo
{
    public static function version(): array
    {
        return [
            'name'           => 'MeMarkdown',
            'version'        => PLUGIN_MEMARKDOWN_VERSION,
            'author'         => 'Carlos Alberto Correa Filho - IPT.br / Original: hellrazorx64',
            'license'        => 'GPL v2+',
            'homepage'       => 'https://github.com/CarlosCFO/glpi-markdown-plus',
            'requirements'   => [
                'glpi' => [
                    'min' => PLUGIN_MEMARKDOWN_MIN_GLPI,
                    'max' => PLUGIN_MEMARKDOWN_MAX_GLPI,
                ]
            ]
        ];
    }

    public static function checkPrerequisites(): bool
    {
        return version_compare(
            GLPI_VERSION,
            PLUGIN_MEMARKDOWN_MIN_GLPI,
            '>='
        );
    }

    public static function checkConfig(bool $verbose = false): bool
    {
        return true;
    }
}
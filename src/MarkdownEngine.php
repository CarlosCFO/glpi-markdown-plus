<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Markdown Engine
 *
 * Centraliza toda a conversão Markdown -> HTML.
 * Nesta Sprint ele ainda não é utilizado pelo setup.php.
 * ---------------------------------------------------------------------
 */

namespace GlpiMarkdownPlus;

require_once __DIR__ . '/../lib/Parsedown.php';

class MarkdownEngine
{
    /**
     * Converte Markdown em HTML.
     */
    public static function render(string $markdown): string
    {
        $parsedown = new \Parsedown();

        // Segurança
        $parsedown->setSafeMode(true);

        // Quebras de linha
        $parsedown->setBreaksEnabled(true);

        return $parsedown->text($markdown);
    }

    /**
     * Ajustes específicos para o GLPI.
     */
    public static function format(string $html): string
    {
        $html = str_replace(
            '<table>',
            '<table class="table table-striped table-hover card-table">',
            $html
        );

        $html = str_replace(
            '<blockquote>',
            '<blockquote class="blockquote">',
            $html
        );

        $html = str_replace(
            '<code>',
            '<code class="language-text">',
            $html
        );

        $html = preg_replace(
            '/<img([^>]*)>/',
            '<img$1 class="img-fluid">',
            $html
        );

        $html = preg_replace(
            '/<a\s+href="(https?:\/\/[^"]*)"([^>]*)>/',
            '<a href="$1" target="_blank" rel="noopener noreferrer"$2>',
            $html
        );

        $html = str_replace(
            '<p></p>',
            '',
            $html
        );

        return $html;
    }

    /**
     * Converte Markdown e aplica ajustes GLPI.
     */
    public static function convert(string $markdown): string
    {
        return self::format(
            self::render($markdown)
        );
    }
}
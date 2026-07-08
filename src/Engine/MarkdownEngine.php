<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Markdown Engine
 * ---------------------------------------------------------------------
 */

namespace GlpiMarkdownPlus\Engine;

use GlpiMarkdownPlus\Contracts\ParserInterface;

class MarkdownEngine
{
    /**
     * Active parser.
     */
    private ParserInterface $parser;

    /**
     * Constructor.
     */
    public function __construct(ParserInterface $parser)
    {
        $this->parser = $parser;
    }

    /**
     * Convert Markdown to HTML.
     */
    public function convert(string $markdown): string
    {
        $html = $this->parser->parse($markdown);

        return $this->format($html);
    }

    /**
     * Apply GLPI-specific HTML formatting.
     */
    private function format(string $html): string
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

        return str_replace('<p></p>', '', $html);
    }
}
<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Parsedown Adapter
 * ---------------------------------------------------------------------
 */

namespace GlpiMarkdownPlus\Engine;

use GlpiMarkdownPlus\Contracts\ParserInterface;

require_once __DIR__ . '/../../lib/Parsedown.php';

class ParsedownAdapter implements ParserInterface
{
    /**
     * Convert Markdown to HTML.
     */
    public function parse(string $markdown): string
    {
        $parsedown = new \Parsedown();

        $parsedown->setSafeMode(true);
        $parsedown->setBreaksEnabled(true);

        return $parsedown->text($markdown);
    }
}
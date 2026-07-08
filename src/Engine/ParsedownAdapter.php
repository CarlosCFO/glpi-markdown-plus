<?php

/**
 * ---------------------------------------------------------------------
 * GLPI Markdown Plus
 *
 * Parsedown Adapter
 * ---------------------------------------------------------------------
 */

namespace GlpiMarkdownPlus;

require_once __DIR__ . '/../lib/Parsedown.php';

class ParsedownAdapter
{
    public static function parse(string $markdown): string
    {
        $parsedown = new \Parsedown();

        $parsedown->setSafeMode(true);
        $parsedown->setBreaksEnabled(true);

        return $parsedown->text($markdown);
    }
}
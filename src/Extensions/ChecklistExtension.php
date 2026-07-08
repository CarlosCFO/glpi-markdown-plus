<?php

namespace GlpiMarkdownPlus\Extensions;

class ChecklistExtension
{
    public static function preprocess(string $markdown): string
    {
        $markdown = preg_replace(
            '/^- \[ \]/m',
            "☐ ",
            $markdown
        );

        $markdown = preg_replace(
            '/^- \[x\]/mi',
            "☑ ",
            $markdown
        );

        return $markdown;
    }
}
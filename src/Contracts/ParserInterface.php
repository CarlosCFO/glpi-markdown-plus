<?php

namespace GlpiMarkdownPlus\Contracts;

/**
 * Every Markdown parser supported by the project
 * must implement this interface.
 */
interface ParserInterface
{
    /**
     * Convert Markdown to HTML.
     */
    public function parse(string $markdown): string;
}
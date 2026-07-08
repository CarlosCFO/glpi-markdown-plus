<?php
/**
 * ---------------------------------------------------------------------
 *
 * GLPI Markdown Plus
 *
 * Fork of "Minimal Effort Markdown" (MeMarkdown).
 *
 * @copyright 2024 HellrazorX64 (original MeMarkdown, MIT)
 * @copyright 2025 Carlos Alberto Correa Filho - IPT.br (GLPI Markdown Plus)
 * @license   MIT
 * @homepage  https://github.com/CarlosCFO/glpi-markdown-plus
 * @upstream  https://github.com/hellrazorx64/memarkdown
 *
 * ---------------------------------------------------------------------
 */

define('PLUGIN_MEMARKDOWN_VERSION', '0.4.0-dev');
define('PLUGIN_MEMARKDOWN_MIN_GLPI', '10.0.0');
define('PLUGIN_MEMARKDOWN_MAX_GLPI', '12.0.0');

// PSR-4 autoloader for the GlpiMarkdownPlus\ namespace (see src/autoload.php).
// Registered at include time, before plugin_init_memarkdown() runs.
require_once __DIR__ . '/src/autoload.php';

/**
 * Init the hooks of the plugins - Needed
 */
function plugin_init_memarkdown()
{
    global $PLUGIN_HOOKS;

    \GlpiMarkdownPlus\Core\Bootstrap::init();

    $PLUGIN_HOOKS['csrf_compliant']['memarkdown'] = true;
    
    // CSS/JS assets are registered via Bootstrap -> Assets::register().

    // Data processing hooks (should work for both versions)
    $PLUGIN_HOOKS['pre_item_add']['memarkdown'] = [
        'KnowbaseItem' => 'plugin_memarkdown_pre_item_add'
    ];
    $PLUGIN_HOOKS['pre_item_update']['memarkdown'] = [
        'KnowbaseItem' => 'plugin_memarkdown_pre_item_update'
    ];
}

/**
 * Get the name and the version of the plugin - Needed
 */
function plugin_version_memarkdown()
{
    return \GlpiMarkdownPlus\Core\PluginInfo::version();
}

/**
 * Optional : check prerequisites before install : may print errors or add to message after redirect
 */
function plugin_memarkdown_check_prerequisites()
{
    return \GlpiMarkdownPlus\Core\PluginInfo::checkPrerequisites();
}

/**
 * Check configuration process for plugin : need to return true if succeeded
 * Can display a message only if failure and $verbose is true
 */
function plugin_memarkdown_check_config($verbose = false)
{
    return \GlpiMarkdownPlus\Core\PluginInfo::checkConfig($verbose);
}

/**
 * Install plugin
 */
function plugin_memarkdown_install()
{
    // No database tables needed for this plugin
    // All functionality is client-side with hooks
    return true;
}

/**
 * Uninstall plugin
 */
function plugin_memarkdown_uninstall()
{
    // No database cleanup needed
    return true;
}

/**
 * Hook called before adding knowledge base item
 */
function plugin_memarkdown_pre_item_add($item)
{
    // In GLPI 11, the hook receives the object, not the input array directly
    if (is_object($item) && method_exists($item, 'input') && property_exists($item, 'input')) {
        $item->input = plugin_memarkdown_convert_content($item->input);
    } else {
        // Fallback for GLPI 10.x where it might still pass the input array
        return plugin_memarkdown_convert_content($item);
    }
    return $item;
}

/**
 * Hook called before updating knowledge base item
 */
function plugin_memarkdown_pre_item_update($item)
{
    // In GLPI 11, the hook receives the object, not the input array directly
    if (is_object($item) && method_exists($item, 'input') && property_exists($item, 'input')) {
        $item->input = plugin_memarkdown_convert_content($item->input);
    } else {
        // Fallback for GLPI 10.x where it might still pass the input array
        return plugin_memarkdown_convert_content($item);
    }
    return $item;
}

/**
 * Convert markdown content to HTML if markdown mode is enabled
 */
function plugin_memarkdown_convert_content($input)
{
    // Ensure we have a valid array input
    if (!is_array($input)) {
        return $input;
    }
    
    // Only process if explicitly in markdown mode AND content needs conversion
    if (isset($input['_markdown_mode']) && $input['_markdown_mode'] == 1) {
        if (isset($input['answer']) && !empty($input['answer'])) {
            // Check if content is already HTML (contains HTML tags)
            if (strpos($input['answer'], '<') === false) {
                // Only convert if it looks like markdown (no HTML tags)
                $input['answer'] = plugin_memarkdown_to_html($input['answer']);
            }
        }
        // Remove the markdown mode flag as it's not a database field
        unset($input['_markdown_mode']);
    }
    return $input;
}

/**
 * Convert markdown content to HTML
 */
function plugin_memarkdown_to_html($markdown_content)
{
    // Include the markdown parser
    require_once __DIR__ . '/lib/Parsedown.php';
    
    $parsedown = new Parsedown();
    $parsedown->setSafeMode(true); // Enable safe mode for security
    $parsedown->setBreaksEnabled(true); // Enable line breaks
    
    $html = $parsedown->text($markdown_content);
    
    // GLPI-specific HTML formatting adjustments
    $html = plugin_memarkdown_format_for_glpi($html);
    
    return $html;
}

/**
 * Format HTML to be compatible with GLPI's requirements
 */
function plugin_memarkdown_format_for_glpi($html)
{
    // GLPI uses specific classes and formatting
    $html = str_replace('<table>', '<table class="table table-striped table-hover card-table">', $html);
    $html = str_replace('<blockquote>', '<blockquote class="blockquote">', $html);
    $html = str_replace('<code>', '<code class="language-text">', $html);
    
    // Ensure images have proper classes
    $html = preg_replace('/<img([^>]*)>/', '<img$1 class="img-fluid">', $html);
    
    // Convert external links to target="_blank"
    $html = preg_replace('/<a\s+href="(https?:\/\/[^"]*)"([^>]*)>/', '<a href="$1" target="_blank" rel="noopener noreferrer"$2>', $html);
    
    // Ensure proper paragraph spacing
    $html = str_replace('<p></p>', '', $html);
    
    return $html;
}

/**
 * ---------------------------------------------------------------------
 *
 * GLPI Markdown Plus - Toggle UI Bootstrap
 *
 * Extracted from setup.php::plugin_memarkdown_inject_toggle_ui() (v0.4
 * decouple, step 2). Waits for the answer textarea + TinyMCE + the
 * initMarkdownToggle() function (from markdown-toggle.js, loaded before
 * this file) to be available, then wires up the toggle UI.
 *
 * @copyright 2024 HellrazorX64 (original MeMarkdown, MIT)
 * @copyright 2025 Carlos Alberto Correa Filho - IPT.br (GLPI Markdown Plus)
 * @license   MIT
 * @homepage  https://github.com/CarlosCFO/glpi-markdown-plus
 * @upstream  https://github.com/hellrazorx64/memarkdown
 *
 * ---------------------------------------------------------------------
 */

(function() {
    window.meMarkdownDebug = {
        pluginInitialized: false,
        attempts: 0,
        maxAttempts: 50,
        debugMode: true
    };

    function debugLog(message) {
        if (window.meMarkdownDebug.debugMode) {
            console.log('MEMarkdown Debug: ' + message);
        }
    }

    function forceInitMeMarkdown() {
        window.meMarkdownDebug.attempts++;
        debugLog('Initialization attempt #' + window.meMarkdownDebug.attempts);

        if (window.meMarkdownDebug.pluginInitialized) {
            debugLog('Already initialized, skipping...');
            return true;
        }

        const detectEditor = () => {
            const selectors = [
                'textarea[name="answer"]',
                'textarea[data-itemtype="answer"]',
                '.rich-text-container textarea',
                '#answer',
                'textarea[id*="answer"]',
                '.form-field textarea[name="answer"]',
                'textarea.form-control[name="answer"]'
            ];

            debugLog('Trying to find textarea with selectors: ' + selectors.join(', '));

            for (const selector of selectors) {
                const textarea = document.querySelector(selector);
                if (textarea) {
                    debugLog('Found textarea with selector: ' + selector);
                    debugLog('Textarea ID: ' + (textarea.id || 'no ID'));
                    debugLog('Textarea name: ' + (textarea.name || 'no name'));
                    return textarea;
                }
            }
            debugLog('No textarea found with any selector');
            return null;
        };

        const answerTextarea = detectEditor();
        if (!answerTextarea) {
            debugLog('No answer textarea found');
            return false;
        }

        if (typeof tinymce === 'undefined') {
            debugLog('TinyMCE not loaded yet');
            return false;
        }

        debugLog('TinyMCE is loaded, editors count: ' + (tinymce.editors ? tinymce.editors.length : 0));

        if (typeof initMarkdownToggle !== 'function') {
            debugLog('initMarkdownToggle function not loaded yet');
            return false;
        }

        debugLog('Attempting to initialize markdown toggle...');

        try {
            const result = initMarkdownToggle();
            if (result) {
                window.meMarkdownDebug.pluginInitialized = true;
                debugLog('Successfully initialized markdown toggle!');
                return true;
            } else {
                debugLog('initMarkdownToggle returned false');
                return false;
            }
        } catch (error) {
            debugLog('Error during initialization: ' + error.message);
            console.error('MEMarkdown Error:', error);
            return false;
        }
    }

    function retryInit() {
        if (window.meMarkdownDebug.pluginInitialized) {
            return;
        }

        if (window.meMarkdownDebug.attempts >= window.meMarkdownDebug.maxAttempts) {
            console.warn('MEMarkdown: Maximum initialization attempts reached. Plugin may not work properly.');
            debugLog('Final debug info:');
            debugLog('- TinyMCE loaded: ' + (typeof tinymce !== 'undefined'));
            debugLog('- initMarkdownToggle function: ' + (typeof initMarkdownToggle === 'function'));
            debugLog('- Answer textarea found: ' + (document.querySelector('textarea[name="answer"]') !== null));
            return;
        }

        if (!forceInitMeMarkdown()) {
            setTimeout(retryInit, 200);
        }
    }

    // Start trying immediately
    setTimeout(() => {
        debugLog('Starting immediate initialization...');
        forceInitMeMarkdown();
    }, 100);

    // DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            debugLog('DOM loaded, attempting initialization...');
            setTimeout(forceInitMeMarkdown, 300);
        });
    } else {
        debugLog('DOM already loaded, attempting initialization...');
        setTimeout(forceInitMeMarkdown, 300);
    }

    // Window load
    window.addEventListener('load', function() {
        debugLog('Window loaded, attempting initialization...');
        setTimeout(forceInitMeMarkdown, 500);
    });

    // Start retry mechanism
    setTimeout(retryInit, 1000);

    // TinyMCE specific events
    if (typeof tinymce !== 'undefined') {
        debugLog('Setting up TinyMCE event listeners...');
        tinymce.on('AddEditor', function(e) {
            debugLog('TinyMCE AddEditor event fired for: ' + (e.editor.id || 'unknown'));
            setTimeout(forceInitMeMarkdown, 500);
        });

        tinymce.on('EditorChange', function(e) {
            debugLog('TinyMCE EditorChange event fired');
            if (!window.meMarkdownDebug.pluginInitialized) {
                setTimeout(forceInitMeMarkdown, 200);
            }
        });
    } else {
        debugLog('TinyMCE not available, setting up detection...');
        // TinyMCE detection loop
        let tinymceCheckCount = 0;
        function checkTinyMCE() {
            tinymceCheckCount++;
            if (typeof tinymce !== 'undefined') {
                debugLog('TinyMCE became available after ' + tinymceCheckCount + ' checks');
                setTimeout(forceInitMeMarkdown, 300);
            } else if (tinymceCheckCount < 30) {
                setTimeout(checkTinyMCE, 500);
            } else {
                debugLog('TinyMCE still not available after 30 checks');
            }
        }
        setTimeout(checkTinyMCE, 1000);
    }

    // Observer for dynamic content
    if (typeof MutationObserver !== 'undefined') {
        debugLog('Setting up MutationObserver...');
        const observer = new MutationObserver((mutations) => {
            if (!window.meMarkdownDebug.pluginInitialized) {
                let shouldCheck = false;
                mutations.forEach((mutation) => {
                    if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                        for (let node of mutation.addedNodes) {
                            if (node.nodeType === 1) { // Element node
                                if (node.querySelector && (
                                    node.querySelector('textarea[name="answer"]') ||
                                    node.querySelector('.tox-tinymce') ||
                                    node.matches && node.matches('textarea[name="answer"]')
                                )) {
                                    shouldCheck = true;
                                    break;
                                }
                            }
                        }
                    }
                });

                if (shouldCheck) {
                    debugLog('Relevant DOM changes detected, attempting initialization...');
                    setTimeout(forceInitMeMarkdown, 200);
                }
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    debugLog('MEMarkdown initialization setup complete');
})();

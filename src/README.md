# GLPI Markdown Plus - Source Code

This directory contains the internal implementation of the plugin.

## Principles

- One responsibility per class.
- No business logic in `setup.php`.
- Backward compatibility with GLPI plugin API.
- Incremental refactoring.
- Every class must be independently testable.

## Planned structure

src/

Bootstrap.php

Assets.php

Hooks.php

Compatibility.php

MarkdownEngine.php

Injector.php

Renderer.php

Formatter.php
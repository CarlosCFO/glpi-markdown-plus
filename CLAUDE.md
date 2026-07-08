\# GLPI Markdown Plus — Contexto do Projeto



Fork de \*\*MeMarkdown\*\* (upstream: HellrazorX64, MIT — https://github.com/hellrazorx64/memarkdown).

Repo: https://github.com/CarlosCFO/glpi-markdown-plus · Licença: \*\*MIT\*\*.



\## Identidade (Lei da Nomenclatura)

\- \*\*Slug GLPI\*\* (pasta, prefixo `plugin\_\*\_memarkdown`, chaves de hook, text domain): `memarkdown` — \*\*NÃO renomear\*\* (compat upstream/instalações existentes).

\- \*\*Nome de exibição\*\*: "GLPI Markdown Plus".

\- \*\*Namespace PHP\*\*: `GlpiMarkdownPlus\\` (Caminho B: autoloader PSR-4 próprio em `src/autoload.php`, mapeando `GlpiMarkdownPlus\\ -> src/`). Não usar o autoloader nativo do GLPI (`GlpiPlugin\\Memarkdown`).

\- Preservar o copyright MIT do upstream em qualquer arquivo derivado.



\## Objetivo atual: v0.4 — decouple do `setup.php`

O `src/` já existe, mas por muito tempo foi código morto: o plugin rodava 100% pelas funções procedurais do `setup.php`. Meta da v0.4: reduzir o `setup.php` a orquestração (<100 linhas), movendo lógica para `src/`, \*\*incrementalmente\*\*.



\### Passos

1\. \[x] \*\*Fundação\*\* — autoloader PSR-4; `plugin\_version`/`check\_\*` delegam a `Core\\PluginInfo`; fix do namespace de `Hooks\\Assets`; registro de assets só em `Assets::register()`; versão `0.4.0-dev`.

2\. \[x] \*\*Extrair o blob de JS\*\* do `setup.php` (`plugin\_memarkdown\_inject\_toggle\_ui`, \~215 linhas) para um asset registrado.

&#x20;  - Feito: `markdown-init.js` (`js/` + `public/js/`) agora é o bootstrapper único, com a lógica ex-blob, chamando `initMarkdownToggle()` de `markdown-toggle.js`. O fallback divergente antigo do `markdown-init.js` foi descartado. `markdown-converter.js` (morto, "Obsidian") foi removido dos dois diretórios e do registro de assets. `setup.php` perdeu os hooks `post\_item\_form`/`post\_show\_item`/`post\_show\_form` + variantes `\_v11` + `inject\_toggle\_ui\*` (490 → 188 linhas).

&#x20;  - \*\*Pendente\*\*: validação manual num GLPI real (ver `docs/manual-test-plan.md`) antes de considerar o passo fechado — nenhuma mudança de comportamento em runtime é dada como certa sem isso (regra de Governança abaixo).

3\. \[ ] \*\*Rotear conversão\*\* por `Engine\\MarkdownEngine` (+ `Engine\\ParsedownAdapter`); deletar `plugin\_memarkdown\_to\_html` e `plugin\_memarkdown\_format\_for\_glpi`.

4\. \[ ] \*\*Mover hooks\*\* (registro + callbacks) para `Hooks\\` (métodos estáticos usados como callables).

5\. \[ ] \*\*Criar `Core\\Installer`\*\*; delegar `install`/`uninstall`.

6\. \[ ] \*\*Decidir `Extensions\\ChecklistExtension`\*\*: plugar no pipeline ou arquivar. Aviso: o regex atual troca `- \[ ]` por um caractere cru, quebrando a semântica de task list do GFM (Epic 3).



\## Governança (Sistema Apollo) — obrigatória

\- Revisar o código de referência \*\*antes\*\* de mexer.

\- \*\*Nenhuma\*\* mudança de comportamento em runtime sem validar num KnowbaseItem \*\*real\*\* no GLPI.

\- Uma mudança \*\*atômica e reversível\*\* por vez; um commit por passo.

\- \*\*Verificar antes de destruir\*\* (ex.: contar substituições num refactor em lote).

\- Compat \*\*GLPI 10 e 11\*\* sempre.

\- Sem código morto; uma responsabilidade por classe.

\- Commits legíveis (Conventional Commits).



\## Estrutura

\- `setup.php` — orquestração (init/version/check/install + registro de hooks; alvo: fino).

\- `src/{Contracts,Core,Engine,Extensions,Hooks,Support,UI}` — arquitetura modular (PSR-4).

\- `lib/Parsedown.php` — parser (namespace global `\\Parsedown`).

\- `css/` + `js/` (GLPI 10) espelhados em `public/css` + `public/js` (GLPI 11).



\## Validação rápida (rodar antes de commitar/pushar)

\- `php -l` em todos os arquivos tocados.

\- Ativar/desativar o plugin sem `Class ... not found` no log do GLPI.

\- Toggle "Markdown Mode" aparece num formulário de KnowbaseItem; CSS/JS carregam.

\- Criar/editar um KB em markdown -> converte para HTML no GLPI.

\- Roteiro detalhado passo a passo: `docs/manual-test-plan.md` (mantido atualizado por passo do decouple v0.4).


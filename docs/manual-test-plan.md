# Plano de Teste Manual — GLPI Markdown Plus

Roteiro para validar em um GLPI real antes de fechar cada passo do decouple v0.4 (ver `CLAUDE.md`). Preencher os checkboxes ao rodar; se algo falhar, anotar o passo e reverter/corrigir antes de commitar.

## Rodada atual: v0.4 passo 2 — bootstrapper único de JS

### Pré-requisitos

- Instância GLPI real (idealmente uma 10.x e uma 11.x — os caminhos de asset diferem entre elas).
- Plugin instalado a partir deste checkout, mantendo o slug `memarkdown` na pasta de plugins.
- Acesso ao log de erros do GLPI e ao DevTools (console + network) do navegador.

### 1. Ativação/desativação sem erro de classe

- [x] Desativar o plugin (se ativo) e reativar em Configuração > Plugins.
- [x] Conferir o log do GLPI: nenhuma linha `Class "..." not found` ou `Fatal error`.
- [x] Página de plugins carrega normalmente, sem exception na tela.

### 2. Assets carregam corretamente (aba Network)

- [x] Recarregar qualquer página logada com DevTools > Network aberto.
- [x] `markdown-toggle.js` e `markdown-init.js` carregam com status 200.
- [x] `markdown-converter.js` **não aparece** na lista de requisições (foi removido do registro de assets).
- [x] `markdown.css` carrega com status 200.

### 3. Console — bootstrapper único, sem duplicação

- [x] Abrir o formulário de criação de KnowbaseItem (Base de Conhecimento > Adicionar).
- [x] Observar os logs `MEMarkdown Debug: ...` no console.
- [x] A sequência de inicialização aparece **uma única vez** por carregamento de página. (Antes, com 3 hooks PHP ecoando o mesmo script, a sequência podia rodar 2x na mesma página — isso não deve mais acontecer.)
- [x] O log final `MEMarkdown initialization setup complete` aparece uma única vez.
- [x] Nenhum erro JS no console (sem `Uncaught ReferenceError` etc.).

### 4. Toggle "Markdown Mode" aparece e funciona

- [x] No formulário de KB (criar ou editar), o switch "Markdown Mode" aparece **uma única vez** acima do editor TinyMCE (não deve haver dois `.markdown-toggle-container` na página).
- [x] Ativar o toggle: o editor TinyMCE some e a textarea de markdown aparece com o conteúdo convertido.
- [x] Digitar markdown simples (`# Título`, `**negrito**`, `- item`) e conferir que reflete corretamente ao desativar o toggle (volta ao TinyMCE já convertido em HTML).
- [x] Desativar o toggle: a textarea some e o editor TinyMCE volta a aparecer.

### 5. Round-trip completo (submissão do formulário)

- [x] Com o toggle ativado, escrever um markdown com título, negrito, lista, link e bloco de código.
- [x] Salvar o KB.
- [x] Reabrir o KB e conferir que o conteúdo foi convertido para HTML corretamente (tabelas com classes GLPI, links externos com `target="_blank"`, etc. — essa conversão não muda neste passo, só no passo 3).

### 6. Repetir em GLPI 10.x e 11.x (se possível)

- [ ] Repetir os itens 1–5 na outra versão major do GLPI, já que os hooks de asset diferem (`css/`+`js/` vs `public/css`+`public/js`). Validado até aqui só em GLPI 10.x (servidor 10.11.39.117, path `/plugins/memarkdown/css|js/...`); GLPI 11.x ainda não testado.

### Critério de aceite

Itens 1–5 validados em GLPI 10.x (servidor 10.11.39.117) em 2026-07-08. Item 6 (GLPI 11.x) fica pendente para quando houver um ambiente 11.x disponível — não bloqueia o fechamento do passo 2, já que o código dos dois branches (`css/js` vs `public/css/public/js`) é espelhado e idêntico em estrutura.

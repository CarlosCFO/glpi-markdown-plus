# Plano de Teste Manual — GLPI Markdown Plus

Roteiro para validar em um GLPI real antes de fechar cada passo do decouple v0.4 (ver `CLAUDE.md`). Preencher os checkboxes ao rodar; se algo falhar, anotar o passo e reverter/corrigir antes de commitar.

## Rodada atual: v0.4 passo 2 — bootstrapper único de JS

### Pré-requisitos

- Instância GLPI real (idealmente uma 10.x e uma 11.x — os caminhos de asset diferem entre elas).
- Plugin instalado a partir deste checkout, mantendo o slug `memarkdown` na pasta de plugins.
- Acesso ao log de erros do GLPI e ao DevTools (console + network) do navegador.

### 1. Ativação/desativação sem erro de classe

- [ ] Desativar o plugin (se ativo) e reativar em Configuração > Plugins.
- [ ] Conferir o log do GLPI: nenhuma linha `Class "..." not found` ou `Fatal error`.
- [ ] Página de plugins carrega normalmente, sem exception na tela.

### 2. Assets carregam corretamente (aba Network)

- [ ] Recarregar qualquer página logada com DevTools > Network aberto.
- [ ] `markdown-toggle.js` e `markdown-init.js` carregam com status 200.
- [ ] `markdown-converter.js` **não aparece** na lista de requisições (foi removido do registro de assets).
- [ ] `markdown.css` carrega com status 200.

### 3. Console — bootstrapper único, sem duplicação

- [ ] Abrir o formulário de criação de KnowbaseItem (Base de Conhecimento > Adicionar).
- [ ] Observar os logs `MEMarkdown Debug: ...` no console.
- [ ] A sequência de inicialização aparece **uma única vez** por carregamento de página. (Antes, com 3 hooks PHP ecoando o mesmo script, a sequência podia rodar 2x na mesma página — isso não deve mais acontecer.)
- [ ] O log final `MEMarkdown initialization setup complete` aparece uma única vez.
- [ ] Nenhum erro JS no console (sem `Uncaught ReferenceError` etc.).

### 4. Toggle "Markdown Mode" aparece e funciona

- [ ] No formulário de KB (criar ou editar), o switch "Markdown Mode" aparece **uma única vez** acima do editor TinyMCE (não deve haver dois `.markdown-toggle-container` na página).
- [ ] Ativar o toggle: o editor TinyMCE some e a textarea de markdown aparece com o conteúdo convertido.
- [ ] Digitar markdown simples (`# Título`, `**negrito**`, `- item`) e conferir que reflete corretamente ao desativar o toggle (volta ao TinyMCE já convertido em HTML).
- [ ] Desativar o toggle: a textarea some e o editor TinyMCE volta a aparecer.

### 5. Round-trip completo (submissão do formulário)

- [ ] Com o toggle ativado, escrever um markdown com título, negrito, lista, link e bloco de código.
- [ ] Salvar o KB.
- [ ] Reabrir o KB e conferir que o conteúdo foi convertido para HTML corretamente (tabelas com classes GLPI, links externos com `target="_blank"`, etc. — essa conversão não muda neste passo, só no passo 3).

### 6. Repetir em GLPI 10.x e 11.x (se possível)

- [ ] Repetir os itens 1–5 na outra versão major do GLPI, já que os hooks de asset diferem (`css/`+`js/` vs `public/css`+`public/js`).

### Critério de aceite

Todos os itens acima marcados, sem exceções, antes de considerar o passo 2 do decouple v0.4 validado e pronto para commit.

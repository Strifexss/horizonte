---
name: fluxo-harness
description: Porta de entrada do harness do Horizonte e trilha Leve dele: conduz um pedido de mudança do intake à entrega, com critério de aceite, implementação, checks, teste em tela obrigatório, revisão, documentação e publicação autorizada, e encaminha feature ou correção com regra para as trilhas Padrão e Completa da skill harness-horizonte. Use no início de qualquer pedido que altere código, UI, regra ou documentação, inclusive pedidos curtos e incrementais, e antes de commit ou push.
---

# Fluxo do harness

Um **pedido** é uma unidade de trabalho que muda o repositório. Esta skill é a porta de entrada do harness e a sua trilha **Leve**: ajuste pontual ou cosmético, sem regra nova, percorre as seis etapas abaixo, em ordem. Pedido pequeno não pula etapas: ele as cumpre rápido. Uma sequência de pedidos pequenos sobre o mesmo componente vira uma mudança grande; trate a soma, não só o último incremento.

Feature ou correção com regra de negócio não fica nesta trilha: segue a trilha **Padrão** da skill `harness-horizonte` (Architect → Spec → Coder → Hardening estático → teste em tela → Entrega → Limpeza, com artefato e gate por fase). Dinheiro, Empresa/isolamento, autenticação, Painel Administrativo, upload ou tela nova grande seguem a trilha **Completa** da mesma skill. Na dúvida entre trilhas, escolha a mais pesada.

**Teste em tela é obrigatório em todas as trilhas, inclusive nesta.** O que muda é a profundidade: na Leve, a ação alterada conferida na tela afetada, em desktop e celular, com console limpo e prints. Só fica sem teste em tela o que comprovadamente não tem superfície visual, com a dispensa registrada na entrega.

Fontes de verdade (não as repita, consulte): `AGENTS.md` (acordos e comandos), `docs/quality.md` (checks e revisão), `.ai/rules/index.md` (regras por caminho), `docs/architecture.md` e a skill `estrutura-padrao` (camadas), `docs/design.md` (interface).

## 1. Intake

- Leia as regras de `.ai/rules/index.md` cujos globs cobrem os caminhos em escopo e rode `grep -rin '<palavra-chave>' .ai/rules`.
- Rotina, CRUD ou tela nova: siga a skill `estrutura-padrao`. UI: `web-design-guidelines` e `shadcn`. React: `vercel-react-best-practices`. Auth, Empresa, admin, dinheiro ou upload: `differential-review` na etapa 4.
- Leia os **últimos 4 commits** (`git log -4 --stat`, e o diff dos que tocam os arquivos em escopo ou os componentes que você vai reaproveitar ou imitar). Correção recente num vizinho costuma ser o bug que o código novo vai repetir.
- Separe **fato observado** (lido no código), **suposição** e **decisão**. Pergunte ao usuário só o que muda o que você faz a seguir.

**Pronto quando:** você sabe quais arquivos e regras estão em jogo e escreveu, para o usuário, o escopo em uma ou duas linhas, incluindo o que fica de fora.

## 2. Critério de aceite

Antes de editar, escreva para o usuário:

- **Critério:** o comportamento observável que prova que o pedido está feito (ex.: "no celular, o salvar com erro abre um modal só com os campos com erro").
- **Prova:** o comando ou verificação que mostra o critério. Parta da prova padrão do tipo de mudança (detalhes dos comandos em `docs/quality.md`) e some o que o critério pedir:

  | Mudança em | Prova padrão |
  |---|---|
  | PHP (`app/`, `routes/`, `database/`, `config/`) | teste Pest filtrado que cobre o comportamento + `composer check` (no container) |
  | Front (`resources/js/`, `resources/css/`) | `npm run check` (no host) + verificação visual |
  | PHP que muda o que uma tela recebe (props do Inertia, rota de página) | as duas linhas acima |
  | Testes, build ou config (`tests/`, `bootstrap/`, `eslint-rules/`, `package.json`, `composer.json`, configs da raiz) | o check do lado afetado: `composer check` e/ou `npm run check` |
  | Só documentação ou skill | releitura do diff + revisão independente |

- **Teste em tela (verificação visual)**: obrigatório em todas as trilhas do harness, inclusive na Leve — é o gate que não deixa erro passar. Vale sempre que a mudança altera o que alguma tela mostra ou como ela reage (inclui hooks, utilitários e props usados por telas) e também quando o backend alterado alimenta uma tela: testa-se a tela consumidora. Prints de desktop (1280 px) e celular (390 px) de, no mínimo, o estado padrão de cada tela afetada e a ação alterada executada, mais cada estado que o critério cita (vazio, preenchido, erro, aberto), com o console do navegador sem erros. Use a ferramenta de browser do cliente contra `http://localhost:8080`, nunca produção; sem ela, o Playwright já disponível no ambiente (não o adicione como dependência). Sem app rodando, renderize a tela ou o componente isolado e diga ao usuário que a verificação não foi no app real. Só fica sem teste em tela o que comprovadamente não tem superfície visual (documentação, configuração sem efeito em tela), com a dispensa registrada na entrega.
- **Lista, autocomplete, combobox ou menu**, quando a mudança afeta o comportamento ou o layout da lista: o critério e a verificação cobrem todos os modos de entrada, não só o que o pedido descreve; o que não for testado é dito ao usuário como não verificado.
  - Dados: mais itens do que cabem na área visível, e itens com campos opcionais preenchidos e vazios (foto, grupo, descrição). Se o `VerificacaoVisualSeeder` não tiver, peça autorização ao usuário para criar na base local e apague depois.
  - Mouse: clicar num item no topo e num item que só aparece depois de rolar; passar o mouse destaca o item, mas não rola nem desloca a lista; a roda do mouse rola a lista, inclusive dentro de modal.
  - Teclado: ↑↓ navegam e rolam até o item, Enter escolhe, Esc fecha a lista (em modal, só a lista: o modal continua aberto), e o foco volta ao campo depois de escolher.
  - Celular (390 px): toque escolhe o item e o dedo rola a lista.
- Correção de bug: reproduza primeiro e planeje o teste de regressão.

**Pronto quando:** critério e prova estão escritos na conversa.

## 3. Implementação

- Menor mudança completa; reuse componentes, padrões e dependências existentes. Dependência nova pede aprovação.
- Teste a mudança junto com ela (regra do `AGENTS.md`). Código sem infraestrutura de teste automatizado (hoje, o front) tem a verificação visual como prova principal; diga isso ao usuário.
- Corrija a formatação só dos arquivos que você alterou (`vendor/bin/pint --dirty --format agent` no container; `npx prettier --write <arquivos>` no host) e confira `git status` antes de seguir: formatador rodado em pasta inteira toca arquivos de terceiros. Formatar é correção; a prova é o check da etapa 4.

**Pronto quando:** o critério da etapa 2 está implementado e `git status` lista só arquivos do pedido.

## 4. Checks e revisão

- Rode a prova da etapa 2 e os checks de `docs/quality.md` que cobrem os arquivos alterados.
- **Check bloqueado pelo ambiente** (dependência ausente, serviço fora): tente destravar uma vez; se não der, diga ao usuário qual check não rodou, por quê e o que ele precisa rodar. Um check que não rodou não conta como aprovado.
- Mudança não trivial (componente compartilhado, vários arquivos, regra de negócio): revisão independente e somente leitura do diff exato e dos chamadores, por subagente. Resolva ou justifique por escrito cada achado relevante. Cada incremento não trivial recebe a sua revisão.

**Pronto quando:** cada item da prova padrão passou, ou falhou por bloqueio do ambiente depois de uma tentativa de destravar e foi relatado como descrito acima; os prints do teste em tela foram enviados ao usuário (ou a dispensa sem superfície visual está registrada); os achados da revisão estão resolvidos ou justificados; e você mostrou a evidência.

## 5. Documentação

- Atualize o documento responsável junto com a mudança: comando ou gate em `docs/quality.md` e `AGENTS.md`; padrão de interface em `docs/design.md`; decisão em `docs/adr/`.
- Lição que vai se repetir vira regra em `.ai/rules` (com glob), via `record-rule` quando o Laravel Boost estiver conectado.
- Trabalho que continua em outra sessão ganha handoff curto em `.scratch/<feature>/`: objetivo, estado verificado, checks, pendências, próximo passo.

**Pronto quando:** todo comando, padrão ou regra novos têm um documento que os registra.

## 6. Entrega e publicação

- Commit no branch `feature` (`.ai/rules/git-workflow.md`). Se o ambiente impuser outro branch, a regra continua sendo `feature`: avise o usuário no intake e só leve o trabalho para `feature` quando ele pedir.
- **Publicar** (push, merge ou push para `master`, migration em banco real, ação destrutiva ou com custo) exige pedido explícito do usuário para a entrega em curso. Um "atualize as branches" de uma entrega anterior não vale para a próxima: pergunte. `master` só recebe o trabalho quando o usuário pedir para consolidar.
- Resposta final: o que mudou, a prova e o resultado, o que não foi verificado, e o que o usuário precisa rodar ou testar.

**Pronto quando:** o commit existe, nada foi publicado sem pedido explícito, e o usuário sabe exatamente o que foi e o que não foi verificado.

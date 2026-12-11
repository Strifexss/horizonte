---
name: harness-horizonte
description: Orquestra uma demanda do Horizonte pelas fases Architect, Spec, Coder, Hardening estático, Hardening, Entrega e Limpeza, em três trilhas proporcionais (Leve, Padrão e Completa), com artefato e gate por fase e teste em tela obrigatório em todas as trilhas. Use em feature, correção com regra, tela nova ou mudança em dinheiro, Empresa, autenticação, admin ou upload.
---

# Harness do Horizonte

Uma demanda percorre fases em série, um agente por vez, e cada fase só abre quando o artefato de fechamento da anterior existe e está válido. A fase seguinte lê o artefato, não a conversa que o gerou: é isso que permite retomar em outra sessão ou com outro agente sem perder o fio.

Fontes de verdade (consulte, não repita): `AGENTS.md` (acordos e comandos), `PRODUCT.md` e `CONTEXT.md` (produto e vocabulário), `docs/adr/` (decisões), `docs/architecture.md` e a skill `estrutura-padrao` (camadas), `docs/design.md` (interface), `docs/quality.md` (checks e revisão), `.ai/rules/index.md` (regras por caminho).

## Trilhas

A trilha é escolhida na abertura e registrada no contrato. Na dúvida entre duas, escolha a mais pesada: rebaixar no meio exige decisão registrada do usuário.

| Trilha | Quando | Fases |
|---|---|---|
| **Leve** | Ajuste pontual ou cosmético, sem regra nova | Fluxo da skill `fluxo-harness`: intake, critério, implementação, checks, teste em tela, entrega |
| **Padrão** | Feature ou correção com regra de negócio | Architect enxuto, Spec, Coder, Hardening estático, teste em tela, Entrega, Limpeza |
| **Completa** | Dinheiro, Empresa/isolamento, autenticação, Painel Administrativo, upload ou tela nova grande | Todas as fases, com roteiro completo de tela e revisão independente |

Pedido pequeno não pula a trilha: ele a cumpre rápido. Uma sequência de pedidos pequenos sobre o mesmo componente vira uma mudança grande; trate a soma, não só o último incremento, e promova a trilha se a soma pedir.

## Artefatos

Os artefatos da demanda moram em `.scratch/<issue>-<demanda>/`, onde `<issue>` é o número da issue do GitHub (ou `sem-issue` quando não houver) e `<demanda>` é o nome em kebab-case. Se a pasta já existir, atualize os arquivos dela; não crie outra.

- `architect.md` — contrato da demanda.
- `<demanda>.feature` — cenários em Gherkin; é o único artefato que fica depois da Limpeza, junto com a spec em `.scratch/`.
- `red.txt`, `green.txt`, `estatico.txt`, `hardened.txt` — fechamento de cada fase, com comando rodado e resumo do resultado.
- `ui.txt` e `backend.txt` — fechamento das etapas internas do Coder.
- `prep-<fase>.md` — leitura preparada para a fase seguinte (arquivos, regras, lacunas). Não substitui o artefato da fase.
- `rollback.txt` — reprovação em hardening, com o motivo. Enquanto ele existir, Entrega e Limpeza ficam fechadas.

Artefato de trabalho não é documentação do produto: quem documenta é a Entrega, nos arquivos responsáveis (`PRODUCT.md`, `CONTEXT.md`, `docs/adr/`, `docs/design.md`, `docs/quality.md`).

## Gates

| Fase | Arquivo da fase | Abre com | Fecha com |
|---|---|---|---|
| Architect | [fase-architect.md](fase-architect.md) | pedido ou issue, com as perguntas de abertura respondidas | `architect.md` com todos os itens obrigatórios, ou rejeição registrada |
| Spec | [fase-spec.md](fase-spec.md) | `architect.md` válido | `<demanda>.feature` e `red.txt` com Red válido, ou parada |
| Coder | [fase-coder.md](fase-coder.md) | `red.txt` válido | `green.txt` com a suíte do Spec verde, ou devolução |
| Hardening estático | [fase-hardening-estatico.md](fase-hardening-estatico.md) | `green.txt` | `estatico.txt`, ou `rollback.txt` |
| Hardening | [fase-hardening.md](fase-hardening.md) | `estatico.txt` | `hardened.txt` com teste em tela evidenciado, ou `rollback.txt` |
| Entrega | [fase-entrega.md](fase-entrega.md) | `hardened.txt` sem `rollback.txt` | documentos atualizados e resumo registrado |
| Limpeza | [fase-limpeza.md](fase-limpeza.md) | entrega aprovada pelo usuário | artefatos de trabalho apagados e commit no branch `feature` |

Rejeição, parada, devolução ou `rollback.txt`: informe o motivo, grave onde a fase manda e pare. A fase seguinte permanece fechada até o motivo ser resolvido na fase dona dele.

Na trilha Leve não há artefatos de fase; valem os gates da skill `fluxo-harness`, incluindo o teste em tela.

## Continuidade

Entre fases, continuar é implícito. Artefato da fase atual válido: grave o `prep-<fase>.md` da seguinte e abra a fase sem perguntar "posso seguir?". Não peça confirmação de etapa concluída nem de costura de teste.

Pare só nos gates humanos:

- perguntas de abertura (grill, protótipo e URL, tela de referência);
- dúvida de regra de negócio que muda o que será construído;
- divergência entre protótipo, referência e padrão do projeto sem regra que decida;
- aprovação da entrega e qualquer publicação (push, merge, migration em banco real, custo ou ação destrutiva exigem pedido explícito).

## Leis

### Teste em tela obrigatório em todas as trilhas

Nenhuma trilha fecha sem teste em tela. Teste automatizado prova a regra isolada; só a tela aberta prova que o usuário consegue completar o fluxo, que o dado gravado aparece onde deve e que nada quebrou no caminho. O que muda por trilha é a profundidade:

- **Leve:** abrir a tela afetada no navegador local (`http://localhost:8080`), em desktop (1280 px) e celular (390 px), executar a ação alterada, conferir o console sem erros e entregar prints.
- **Padrão:** o roteiro inteiro do critério de aceite na tela, incluindo os estados vazio, erro e sucesso que o critério citar.
- **Completa:** o roteiro inteiro, mais cada handoff conferido na tela destino já hidratada, persistência conferida em listagem e no banco local, e leitura de modal/picker com linhas reais.

Mudança de backend que alimenta uma tela testa a tela consumidora. Só fica sem teste em tela o que comprovadamente não tem superfície visual (documentação, configuração sem efeito em tela), e a dispensa é registrada na entrega com o motivo — nunca silenciosa. Sem o app rodando, renderize a tela isolada e registre que a verificação não foi no app real; isso não conta como teste em tela cumprido na trilha Completa.

### Anti-stub: persistência e leitura reais

Se o contrato promete gravar, grava de verdade: Repository de produção com Eloquent ou query builder, e a evidência aparece na listagem ou no banco local. Lista vazia fixa, identificador inventado e "próximo incremento" não fecham fase. O mesmo vale para leitura de modal, picker ou autocomplete: abre com linhas reais vindas da consulta, ou com a prova de que a consulta retornou zero — abrir vazio sem prova reprova.

### Handoff só fecha no destino

Estado produzido numa tela para ser consumido em outra (query, storage, flash, rascunho, prévia que vira formulário, etapa de wizard) entra no contrato com origem, destino, meio e campos esperados no destino, vira cenário `@tela` no Spec e só fecha no Hardening com a tela destino aberta e os campos conferidos. Mensagem de sucesso na origem, sozinha, não fecha handoff.

### Isolamento por Empresa

Todo dado próprio pertence a uma Empresa (ADR 0001) e toda consulta nova filtra pela Empresa ativa. Nenhuma fase aprova código que possa vazar dado entre Empresas; o Spec cobre o vazamento com teste e o Hardening estático confere o diff. Padrões do sistema (categorias e formas de pagamento padrão) continuam globais e somente leitura.

### Regra das 2 tentativas do Coder

Falha da suíte do Spec volta para a etapa dona do problema, com ajuste pontual. Segunda falha consecutiva no mesmo escopo: reverta os arquivos de produção do ciclo e faça uma tentativa limpa, só com o pacote da fase e o log da falha. Se a tentativa limpa falhar, pare e devolva ao Spec ou ao Architect, dizendo qual dos dois e por quê. Insistir além disso é como erro de contrato vira remendo.

### Rollback e devolução

Hardening que reprova grava `rollback.txt` com o motivo e para, sem segunda tentativa silenciosa e sem restaurar cópia antiga por cima. Devolução do Coder ao Spec ou ao Architect também para o fluxo. Quem corrige é a fase dona do problema; a fase seguinte só reabre com o artefato refeito e válido.

## Passo

1. Confirme a issue, a demanda, a trilha e o gate mais avançado já gravado na pasta da demanda.
2. Execute a fase atual até o artefato de fechamento, na ordem que o arquivo da fase define, lendo só o pacote dela e o arquivo de agente correspondente em `.agents/harness/`.
3. Confira o gate: o artefato existe e atende à tabela acima.
4. Grave o `prep-<fase>.md` da fase seguinte e abra a fase, ou pare no motivo registrado.

Concluído quando a Entrega estiver aprovada, a Limpeza tiver apagado os artefatos de trabalho e o commit existir no branch `feature` — sem publicação que o usuário não tenha pedido.

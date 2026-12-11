# Fase Architect

**Entrada:** pedido ou issue, com as perguntas de abertura respondidas.
**Agente:** `.agents/harness/architect.md`, lido por inteiro antes de gravar o contrato.

## Ordem

1. Faça as perguntas de abertura que ainda não foram respondidas: usar grill nesta demanda? Tem protótipo visual, e em qual URL local ele abre? Existe tela de referência de código para imitar o padrão?
2. Leia as regras de `.ai/rules/index.md` que cobrem os caminhos em escopo, os últimos commits que tocam os arquivos envolvidos e o código que será reaproveitado ou imitado.
3. Separe fato observado, suposição e decisão. Dúvida de regra de negócio que muda o desenho vira pergunta objetiva; não assuma a resposta.
4. Classifique a demanda (nova, estender ou ajuste pontual), escolha a trilha e grave o contrato em `.scratch/<issue>-<demanda>/architect.md`.

## Fecha com

`architect.md` com todos os itens obrigatórios do agente, incluindo handoffs declarados (ou `Handoffs: nenhum`) e a prova, com o teste em tela da trilha.

## Para ou devolve quando

- Pergunta de abertura sem resposta: pare, sem gravar contrato.
- Protótipo citado sem URL local utilizável: registre a pendência e aguarde; o Architect não fecha assim.
- A demanda fere uma trava de rejeição do agente: registre a rejeição e pare. A fase seguinte fica fechada.

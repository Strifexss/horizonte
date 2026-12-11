# Architect — Desconto na venda e no item com rateio (issue #29, fatia da #25)

## 1. Demanda e trilha

Issue #29: desconto dado na venda (rateado entre os produtos) ou isolado no item, com inputs de percentual e de valor; o percentual é convertido para valor antes de guardar — persiste só valor. Trilha **Completa** (mexe em dinheiro). Classificação: estender (venda existente).

Abertura: sem grill (regras ditadas pelo Matheus na conversa de 2026-12-11), sem protótipo, referência de código: o próprio `VendaModal`/`VendaItensEditor` atuais.

## 2. Escopo e fora do escopo

Entra:
- Campo de desconto por item (isolado) e campo de desconto da venda, cada um com alternância % / R$.
- Rateio do desconto da venda entre os itens, proporcional ao subtotal de cada item já líquido do desconto isolado, em centavos, soma do rateio exata.
- Persistência em valor: `venda.desconto`, `venda_item.desconto`, `venda_item.desconto_rateado`.
- Total da venda = soma dos líquidos; pagamentos fecham com o total líquido; receitas nascem dos pagamentos (já refletem o desconto); cancelamento exclui as receitas (fluxo atual).
- Reabrir/editar venda aberta com os descontos carregados; venda fechada/cancelada mostra descontos na leitura.
- Ranking de produtos do dashboard passa a somar receita líquida do item.

Fora: troco e parcelamento (seguem na #25); limite de desconto por Cargo; desconto em venda já fechada (edição continua só em venda aberta, regra atual).

## 3. Handoffs

Origem: modal Nova Venda (etapa de itens/pagamento) → destino: listagem de vendas e modal de leitura da venda fechada → meio: persistência + `VendaResource` → campos esperados no destino: total líquido, desconto da venda e, por item, desconto isolado e rateado. Segundo destino: Extrato (receitas geradas somam o total líquido).

## 4. Camadas

- Migration nova: colunas `desconto` em `venda` e `desconto`/`desconto_rateado` em `venda_item` (decimal 15,2, default 0).
- `StoreVendaRequest`: valida `desconto` (venda) e `itens.*.desconto` como numeric ≥ 0.
- `VendaDTO`: `desconto` float; itens ganham `desconto` float.
- `VendasService`: regra inteira em centavos — tetos, rateio proporcional com resto para fechar a soma, total líquido, fechamento. Controller não muda de papel.
- `VendaRepository`: grava itens com os novos campos (via `substituirItens`, que já recebe o array do Service); ranking soma líquido.
- `Venda`/`VendaItem`: fillable + casts decimal:2.
- `VendaResource`: expõe `desconto` da venda e `desconto`/`desconto_rateado` do item.
- Front: `types.ts` (rascunho ganha `desconto`; `Venda`/`VendaItem` ganham os campos), novo `VendaDescontoCampo.tsx` (alternância %/R$, conversão %→valor na digitação), `VendaItensEditor` (campo por linha + líquido da linha), `VendaModal` (campo da venda, totais líquidos, payload), `VendaResumo` (subtotal, descontos, total), `itensDaVenda.ts` (linha nova nasce com desconto 0; juntar produto repetido soma descontos).

## 5. Dados e Empresa

Nenhuma tabela nova; colunas nas tabelas da venda, que já pertencem à Empresa (ADR 0001, `PertenceAEmpresa`). Nenhuma consulta nova sem filtro: o rateio opera sobre os itens da própria venda, já validados como da Empresa no FormRequest/Service atuais.

## 6. Prova

Critério de aceite: vender com desconto no item e na venda grava valores convertidos, rateia exato em centavos, total/pagamentos/receitas refletem o líquido, tetos rejeitam excesso, reabrir mostra o que foi gravado.

Spec (Pest, `tests/Feature/VendaDescontoTest.php`): desconto isolado; desconto da venda com rateio proporcional e resto de centavo; % convertido antes de enviar é responsabilidade da tela — o backend recebe valor (o cenário de % é `@tela`); acumulação item+venda; tetos (item e venda); total zero fecha sem receita nem conta; edição de venda aberta recalcula rateio sem duplicar; receita do Extrato soma o líquido; ranking líquido.

Teste em tela (Completa): app local em http://127.0.0.1:8080, desktop 1280 e celular 390 — nova venda com 2 produtos, desconto % num item, desconto R$ na venda, conferir total, fechar com pagamento, conferir listagem, modal de leitura e Extrato; console limpo; prints em `~/workspace/horizonte-desconto/prints/`.

## 7. Riscos e decisões

- Decisão do Matheus: persiste só valor; % converte antes de guardar. A conversão acontece na tela ao digitar; o payload já leva valor.
- Premissas registradas: rateio proporcional ao subtotal líquido do desconto isolado; resto de arredondamento alocado item a item (maior resto primeiro) para a soma fechar exata; descontos acumulam; sem limite por Cargo nesta fatia.
- Guardar `desconto` e `desconto_rateado` separados no item é o que permite reabrir/editar sem contar o desconto da venda duas vezes.
- `valor_total` do item continua subtotal bruto (snapshot); líquido = `valor_total − desconto − desconto_rateado`.
- Total zero (desconto de 100%): venda fecha sem pagamentos, sem receita e sem exigir conta.
- Produto repetido na mesma venda já é juntado numa linha pelo Service; os descontos isolados das linhas juntadas somam.

## 8. Referências

Issue #29 (fatia da #25); `AGENTS.md`; `docs/quality.md`; regras `.ai/rules/modais.md` e `mobile.md` (alvo de toque 44px no celular); código atual de vendas (`VendasService` já trabalha em centavos).

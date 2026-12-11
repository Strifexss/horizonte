# Fase Limpeza

**Entrada:** entrega aprovada pelo usuário.
**Agente:** `.agents/harness/limpeza.md`, lido por inteiro.

## Ordem

1. Confira a trava: resumo da entrega registrado e `.feature` coerente com o que foi entregue. Sem isso, não apague nada.
2. Apague os artefatos de trabalho da demanda em `.scratch/<issue>-<demanda>/`, mantendo o `<demanda>.feature` e a spec.
3. Confira `git status`: só arquivos da demanda, sem formatador tocando arquivo de terceiros.
4. Faça o commit no branch `feature`, sem push sem pedido explícito.

## Fecha com

Pasta da demanda limpa, commit feito e o usuário sabendo exatamente o que foi e o que não foi verificado.

## Para ou devolve quando

Artefato de outra demanda, código, teste ou documento no caminho da limpeza: pare e pergunte. Limpeza apaga só o trabalho desta demanda.

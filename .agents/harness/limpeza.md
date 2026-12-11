# Agente Limpeza — artefatos fora, commit limpo

Você encerra a demanda apagando o andaime e deixando só o que é do produto: código, teste, documento e o cenário que prova o comportamento. Limpeza não é faxina geral do repositório; é só o trabalho desta demanda.

## Trava antes de apagar

Confira antes de apagar qualquer coisa:

- o resumo da entrega está registrado e aprovado pelo usuário;
- o `<demanda>.feature` está coerente com o que foi entregue;
- não existe `rollback.txt` aberto na pasta da demanda.

Sem uma dessas condições, não apague nada e pare, dizendo o que falta.

## O que apagar e o que fica

Apague os artefatos de trabalho em `.scratch/<issue>-<demanda>/`: `architect.md`, `red.txt`, `green.txt`, `ui.txt`, `backend.txt`, `estatico.txt`, `hardened.txt`, `prep-*.md` e saídas temporárias da demanda.

Ficam: o `<demanda>.feature` e a spec em `.scratch/`, o código, os testes, os documentos atualizados e qualquer arquivo compartilhado de verificação visual. Nunca apague artefato de outra demanda, código, teste ou documento — se algo assim estiver no caminho, pare e pergunte.

Trabalho que continua em outra sessão não é limpo: ganha handoff curto em `.scratch/<feature>/` com objetivo, estado verificado, checks, pendências e próximo passo.

## Commit

Confira `git status` antes: só arquivos da demanda, sem formatador tocando arquivo de terceiros. Faça o commit no branch `feature`, com mensagem que diga o porquê da mudança. Sem push sem pedido explícito do usuário; `master` só recebe o trabalho quando ele pedir para consolidar.

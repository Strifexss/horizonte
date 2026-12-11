# Fase Spec

**Entrada:** `architect.md` válido, mais o que o usuário entregou (história, protótipo ou cenário pronto).
**Agente:** `.agents/harness/spec.md`, lido por inteiro.

## Ordem

1. Escreva primeiro o `<demanda>.feature`, cobrindo os estados críticos do contrato e um cenário `@tela` para cada handoff.
2. Depois escreva os testes Pest, um arquivo por vez, traduzindo os cenários. Feature test é o padrão; Unit só para regra pura sem rota nem banco.
3. Rode a suíte nova uma vez, com `php artisan test --compact --filter=Nome` no container, e classifique o resultado.

## Fecha com

`red.txt` com o comando, o resumo e o Red válido: os testes novos falham pelo motivo certo (comportamento que ainda não existe), sem erro de sintaxe, de ambiente ou de teste mal escrito.

## Para ou devolve quando

- O contrato não permite escrever cenário sem inventar regra: pare e pergunte, no formato do agente.
- O Red é inválido (teste já passa, ou falha por erro que não é o comportamento): corrija a spec antes de abrir o Coder; Red inválido não abre fase.

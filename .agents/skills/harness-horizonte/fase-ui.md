# Fase UI

Etapa interna do Coder, antes do Backend.

**Entrada:** `architect.md`, `<demanda>.feature` e `red.txt`.
**Agente:** `.agents/harness/ui.md`, lido por inteiro.

## Ordem

1. Monte a tela seguindo `docs/design.md` e o `front.md` da skill `estrutura-padrao`, reaproveitando componentes e padrões existentes.
2. Cubra os estados que o contrato cita: padrão, vazio, carregando, erro e sucesso, em desktop e celular.
3. Lista, autocomplete, combobox ou menu: confira mouse, teclado e toque, com mais itens do que cabem na área visível.

## Fecha com

`ui.txt` listando os arquivos de front alterados e os estados conferidos. A prova visual completa é do Hardening; aqui a tela precisa existir e reagir.

## Para ou devolve quando

- O contrato não diz o que a tela mostra num estado citado: devolva ao Architect em vez de inventar comportamento.
- A tela exige dado que o contrato não previu: registre no `ui.txt` como pendência para o Backend; se mudar o contrato, devolva.

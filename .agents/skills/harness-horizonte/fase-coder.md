# Fase Coder

**Entrada:** pacote fechado — `architect.md`, `<demanda>.feature` e `red.txt`. Sem a conversa que gerou o contrato.
**Agente:** `.agents/harness/coder.md`, lido por inteiro. UI e Backend têm arquivo próprio e abrem um por vez, nesta ordem.

## Ordem

1. Leia a trilha e o escopo no contrato. Demanda só de backend pula a etapa de UI, registrando a dispensa no `backend.txt`.
2. Execute [fase-ui.md](fase-ui.md) até existir `ui.txt`, quando houver tela.
3. Execute [fase-backend.md](fase-backend.md) até existir `backend.txt`.
4. Rode a suíte do Spec uma vez e classifique o resultado.

## Fecha com

`green.txt` com o comando e o resumo da suíte do Spec 100% verde, sem enfraquecer teste, validação ou autorização para passar.

## Para ou devolve quando

- Primeira falha: o log volta à etapa dona (marcação e estado para a UI; validação, payload e persistência para o Backend), com ajuste pontual.
- Segunda falha consecutiva no mesmo escopo: reverta os arquivos de produção do ciclo e faça a tentativa limpa, só com o pacote e o log.
- Falha da tentativa limpa: pare e devolva ao Spec ou ao Architect, dizendo qual e por quê.

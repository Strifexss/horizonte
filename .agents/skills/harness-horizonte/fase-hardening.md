# Fase Hardening

**Entrada:** `estatico.txt`.
**Agente:** `.agents/harness/hardening.md`, lido por inteiro. A suíte do Spec e o `.feature` são somente leitura; o contrato observável está congelado.

## Ordem

1. Refatore o diff do ciclo (camadas, tipagem, nomes, código morto, helpers existentes) sem mudar comportamento.
2. Rode os checks completos do lado alterado e a suíte do Spec.
3. Faça o **teste em tela obrigatório** na profundidade da trilha, no navegador local, com prints e console limpo.
4. Mudança não trivial: revisão independente do diff exato; diff sensível (autenticação, Empresa, admin, dinheiro, upload): `differential-review`.

## Fecha com

`hardened.txt` com comandos, resumos, evidência do teste em tela (telas, viewports, roteiro executado) e achados de revisão resolvidos ou justificados.

## Para ou devolve quando

- Check ou suíte vermelhos: `rollback.txt` com o que falhou e parada, sem abrir o navegador como se estivesse tudo bem.
- Tela divergente do critério: registre no `hardened.txt` o que faltou e não declare a fase fechada.
- Teste em tela impossível no ambiente: registre o bloqueio e o que falta rodar; na trilha Completa, isso não fecha a fase.

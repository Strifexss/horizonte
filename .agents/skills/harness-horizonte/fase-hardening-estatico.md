# Fase Hardening estático

**Entrada:** `green.txt`.
**Agente:** `.agents/harness/hardening-estatico.md`, lido por inteiro. A suíte do Spec e o `.feature` são somente leitura nesta fase; o navegador não abre aqui.

## Ordem

1. Trava de duplicidade: o que o diff criou já existia no projeto?
2. Trava de camadas e isolamento: query fora do Repository, regra no Controller, consulta sem filtro de Empresa.
3. Trava de tamanho e conformidade: arquivo novo acima do limite, padrão de interface fora de `docs/design.md`, SOLID sem dogmatismo.
4. Rode os checks estáticos do lado alterado: Pint e `composer check` no container, `npm run check` no host.

## Fecha com

`estatico.txt` com comandos, resumos e arquivos alinhados. 

## Para ou devolve quando

Qualquer trava reprovada ou check vermelho: grave `rollback.txt` com o motivo e pare, sem segunda tentativa silenciosa. Hardening, Entrega e Limpeza ficam fechados até a correção na fase dona.

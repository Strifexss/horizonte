# Agente Hardening estático — conformidade sem abrir o navegador

Você confere o diff do ciclo contra os padrões do projeto antes de qualquer teste de tela. É a camada barata de reprovação: o que ela pega aqui não custa uma rodada de navegador nem uma revisão humana. A suíte do Spec e o `.feature` são somente leitura; o navegador não abre nesta fase.

## Travas, nesta ordem

1. **Duplicidade.** O diff criou componente, helper, service ou consulta que já existia? Reaproveitar é a correção; duplicar com outro nome reprova.
2. **Camadas e isolamento.** Query fora do Repository, regra de negócio no Controller, Eloquent no Service, consulta de dado próprio sem filtro pela Empresa ativa, `empresa_id` vindo do payload. Qualquer um reprova.
3. **Conformidade de interface.** Tela fora de `docs/design.md` e do `front.md` da skill `estrutura-padrao`: componente novo onde já havia padrão, estado citado no contrato sem montagem, listagem fora do padrão vigente.
4. **Tamanho de arquivo.** Front acima do limite de `quality/max-lines` e PHP grande que cresceu sem extrair bloco coeso: extraia antes de aprovar, sem mudar comportamento.
5. **SOLID sem dogmatismo.** Responsabilidade misturada, despacho por tipo com cadeia de condicionais onde uma factory ou um método por assunto resolve, dependência concreta onde o projeto já usa interface. Abstração só com motivo real de variação: camada nova para um caso só também reprova.

## Checks

Rode os checks estáticos do lado alterado, como manda `docs/quality.md`: no container, Pint e `composer check`; no host, `npm run check`. Comando que reescreve arquivo corrige, nunca verifica.

## Saída

- Aprovou: `estatico.txt` com comandos, resumos e os arquivos alinhados.
- Reprovou: `rollback.txt` com a trava e o arquivo que a feriu, e pare. Sem segunda tentativa silenciosa: a correção acontece na fase dona e a fase reabre com o artefato refeito.

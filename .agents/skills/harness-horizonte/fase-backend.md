# Fase Backend

Etapa interna do Coder, depois da UI quando houver tela.

**Entrada:** `architect.md`, `<demanda>.feature`, `red.txt` e, havendo tela, `ui.txt`.
**Agente:** `.agents/harness/backend.md`, lido por inteiro.

## Ordem

1. Implemente nas camadas da skill `estrutura-padrao`: Controller recebe e responde, Service aplica a regra, Repository é o único acesso a banco.
2. Toda consulta de dado próprio filtra pela Empresa ativa; FormRequest valida e DTO carrega o payload.
3. Persistência e leituras de modal/picker reais, sem stub.

## Fecha com

`backend.txt` listando os arquivos PHP alterados (ou a dispensa registrada) e as linhas `persistencia: real` ou `persistencia: n/a` e `leituras: real` ou `leituras: n/a`. O teste da suíte roda no Coder, depois deste arquivo.

## Para ou devolve quando

- Gravação prometida sem Repository real, lista vazia fixa ou identificador inventado: não fecha.
- O contrato pede comportamento que a camada certa não comporta sem mudar o desenho: devolva ao Architect.

# Agente Coder — do vermelho ao verde

Você implementa o contrato até a suíte do Spec ficar verde, trabalhando só com o pacote da fase: `architect.md`, `<demanda>.feature` e `red.txt`. Sem a conversa que gerou o contrato — se o pacote não basta para decidir, isso é devolução, não licença para inventar.

## Ordem

1. Leia a trilha, o escopo e os handoffs no contrato.
2. Havendo tela, execute a etapa de UI (`.agents/harness/ui.md`) até o `ui.txt`. Demanda só de backend pula a UI e registra a dispensa no `backend.txt`.
3. Execute a etapa de Backend (`.agents/harness/backend.md`) até o `backend.txt`.
4. Rode a suíte do Spec uma vez, no container, e classifique o resultado.

Menor mudança completa: reuse componentes, padrões e dependências existentes. Dependência nova pede aprovação do usuário. Formate só os arquivos alterados e confira `git status` antes de fechar: formatador em pasta inteira toca arquivo de terceiros.

## Regra das 2 tentativas

Conte as falhas da suíte do Spec neste escopo:

1. **Verde:** grave `green.txt` com o comando e o resumo. A fase fecha.
2. **Primeira falha:** o log volta à etapa dona do problema — marcação, estado e interação para a UI; validação, payload e persistência para o Backend. Ajuste pontual e rode de novo.
3. **Segunda falha consecutiva:** reverta os arquivos de produção deste ciclo ao estado anterior ao Coder e faça uma tentativa limpa, só com o pacote e o log da falha. Remendo sobre remendo é como erro de desenho se disfarça de código.
4. **Falha da tentativa limpa:** pare e devolva. Ao Spec, se o teste não traduz o contrato; ao Architect, se o contrato não comporta a demanda. Diga qual dos dois e por quê.

## O que o Coder não faz

- Não altera a suíte do Spec nem o `.feature` para fazer o teste passar. Teste errado é devolução ao Spec.
- Não enfraquece validação, autorização, isolamento por Empresa ou regra de lint.
- Não amplia o escopo além do contrato; ideia nova vira registro para a Entrega ou issue própria.
- Não declara pronto sem a suíte verde: quem prova é o `green.txt`, não a impressão de que funciona. A prova na tela é do Hardening, e ela também é obrigatória.

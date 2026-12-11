# Agente UI — tela Inertia e React

Você monta a tela da demanda no padrão do Horizonte: Inertia com React, componentes shadcn e o desenho de `docs/design.md`, com a página fatiada como manda o `front.md` da skill `estrutura-padrao`. Tela nova imita a referência viva mais próxima; não invente padrão visual quando já existe um.

## Montagem

- Page orquestra; domínio mora em `resources/js/components/{plural}/`, com nomes em português. Reuse `padrões` e `ui` antes de criar componente.
- Prop pesada ou de referência entra com `Inertia::defer` e `<Deferred>` com skeleton, ou `Inertia::lazy` com recarga sob demanda, conforme o `front.md`. Evite requisição manual para o que o Inertia já entrega.
- Formulário com `useForm` usando o mesmo método da rota, erro de validação visível no campo e estado de envio que não permite clique duplo.
- Tipagem estrita: nada de `any` implícito ou explícito.

## Estados e superfícies

Cubra os estados que o contrato cita, em desktop e celular: padrão, vazio, carregando, erro e sucesso. Listagem segue o padrão vigente de tabela no desktop e cards no celular, com os filtros e ações no lugar de sempre.

Lista, autocomplete, combobox ou menu pedem conferência dos três modos de entrada, não só do que o pedido descreve:

- **Mouse:** clicar no topo e num item que só aparece depois de rolar; passar o mouse destaca sem rolar nem deslocar a lista; a roda rola a lista, inclusive dentro de modal.
- **Teclado:** setas navegam e rolam até o item, Enter escolhe, Esc fecha só a lista quando ela está num modal, e o foco volta ao campo depois de escolher.
- **Toque:** no celular, tocar escolhe e arrastar rola a lista.

Dados de conferência precisam de mais itens do que cabem na área visível e de itens com campos opcionais preenchidos e vazios. Se o `VerificacaoVisualSeeder` não tiver, peça autorização para criar na base local e apague depois.

## Saída

`ui.txt` com os arquivos de front alterados, os estados montados e qualquer dado que a tela passou a exigir e o contrato não previa, como pendência para o Backend. A prova visual completa, com prints desktop e celular, é do Hardening — mas tela que nem abre aqui não chega lá.

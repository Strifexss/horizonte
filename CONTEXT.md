# Horizonte

Gestão financeira corporativa: contas, parcelas, categorias, produtos, fornecedores, grupos e funcionários, sempre pertencentes a uma Empresa (ver `docs/adr/0001-dados-pertencem-a-empresa.md`).

## Language

### Acesso

**Usuário**:
Pessoa com login no sistema, dona dos próprios dados financeiros.
_Avoid_: conta (conta é outra coisa no domínio); Cliente é quem compra da Empresa

**Administrador**:
Conta com senha cujo e-mail está na lista de e-mails autorizados do ambiente; não é um papel gravado no banco. A conta Google de mesmo e-mail não é Administrador.
_Avoid_: Admin role, superusuário

**Painel Administrativo**:
Área restrita ao Administrador, servida num caminho secreto definido pelo ambiente, que finge não existir (404) para qualquer outra pessoa.
_Avoid_: Backoffice, admin

**Entrar como**:
Ação do Administrador de trocar a própria sessão pela sessão de um Usuário, sem caminho de volta além de sair e entrar de novo.
_Avoid_: Impersonar, logar como

### Empresa e assinatura

**Empresa**:
Negócio dono dos dados próprios (contas, lançamentos, produtos...). Toda conta de Usuário trabalha dentro de uma Empresa. Dispensar novidade continua sendo escolha de cada Usuário.
_Avoid_: Tenant, organização, loja

**Cargo**:
Papel do Usuário na Empresa: admin master, gerente ou atendente.
_Avoid_: Perfil, role

**Módulo**:
Ramo escolhido no onboarding (Varejo, Restaurante) que só define quais funcionalidades nascem ligadas; não limita nada depois.
_Avoid_: Vertical, segmento

**Plano**:
Conjunto de regras (liga/desliga ou cota) com ciclo de 1 mês, editável pelo Administrador.
_Avoid_: Pacote, tier

**Funcionalidade disponível**:
Funcionalidade ligada na Empresa e permitida pelo Plano; sem as duas, some da interface.
_Avoid_: Feature flag

**Trial**:
49 dias com o Plano mais completo concedidos a uma Empresa nova.
_Avoid_: Teste grátis, período de avaliação

**Status da assinatura**:
Calculado, nesta ordem: bloqueada (pelo Administrador), em trial, ativa, expirada. Bloqueada ou expirada impede usar o sistema e leva à página de pagamento.
_Avoid_: Situação, estado do plano

> Contas com senha e contas Google são independentes, mesmo com o mesmo e-mail.

### Dinheiro

**Competência**:
Data que situa a parcela no mês do saldo.
_Avoid_: Vencimento, data de pagamento

**Saldo do mês**:
Líquido de um mês: valor das parcelas de receita menos valor das parcelas de despesa daquele mês, pagas ou não.
_Avoid_: Saldo acumulado, saldo de caixa

**Forma de pagamento**:
Meio pelo qual um lançamento é pago ou recebido (Espécie, Pix, cartão...). Todo lançamento tem uma.
_Avoid_: Meio de pagamento, método

**Forma de pagamento padrão**:
Forma de pagamento do sistema, igual para todas as Empresas e somente leitura para elas.
_Avoid_: Forma de pagamento global

**Forma de pagamento própria**:
Forma de pagamento cadastrada por uma Empresa, visível só para ela.
_Avoid_: Forma customizada

**Baixa automática**:
Propriedade da Forma de pagamento que faz a receita de uma Venda nascer paga; sem ela, a receita nasce em aberto.
_Avoid_: Pagamento automático

> "Padrão" muda de sentido: em Categoria e Forma de pagamento é "do sistema, para todos"; em Conta é "a conta preferida da Empresa".

### Vendas

**Venda**:
Conjunto de itens vendidos pela Empresa com os pagamentos recebidos por eles. Nasce **aberta**, fica **fechada** quando a soma dos pagamentos iguala o total e pode ser **cancelada** a qualquer momento.
_Avoid_: Pedido, caixa

**Cliente**:
Pessoa ou negócio que compra da Empresa; nunca tem login. Toda Venda tem um Cliente: sem escolha, fica o **CONSUMIDOR**, cliente padrão do sistema que não pode ser alterado nem excluído. Cliente com vendas não pode ser excluído, só inativado.
_Avoid_: Comprador, usuário

**Item da venda**:
Produto, quantidade e valor unitário gravados na Venda; não mudam se o produto mudar depois.
_Avoid_: Linha, produto da venda

**Desconto**:
Redução do valor da Venda, dada num Item da venda ou na Venda inteira — neste caso é rateada entre os itens, proporcional ao subtotal de cada um já líquido do desconto do item. Digitado em percentual ou valor, só o valor fica gravado. O total da Venda é sempre o líquido.
_Avoid_: Abatimento, promoção

**Pagamento da venda**:
Parte do total da Venda recebida por uma Forma de pagamento. No fechamento, cada um vira uma receita.
_Avoid_: Parcela (parcela é do financeiro)

**Cancelar venda**:
Marcar a Venda como cancelada e excluir as receitas que ela gerou.
_Avoid_: Excluir venda, estornar

### Novidades

**Novidade**:
Aviso do Administrador sobre o que mudou no sistema (Novo, Melhoria ou Correção). Nasce **rascunho** e só os Usuários a veem depois de **publicada**; a data de publicação é a da primeira publicação.
_Avoid_: Release note, changelog, aviso

**Pop-up automático**:
Propriedade da Novidade publicada que a faz abrir sozinha para cada Usuário até ele dispensá-la.
_Avoid_: Modal obrigatório

**Dispensar novidade**:
Ação do Usuário de marcar "Não mostrar novamente": a Novidade para de abrir sozinha para ele, mas continua no histórico de novidades.
_Avoid_: Marcar como lida, excluir novidade

**Relançar novidade**:
Ação do administrador sobre uma Novidade publicada: apaga a dispensa de todos os Usuários e move a data de publicação para agora, então o Pop-up automático volta a abrir para todos. O administrador também pode marcar ou desmarcar a dispensa de um Usuário específico.
_Avoid_: Republicar, duplicar novidade

### Menu Board

**Menu Board**:
Cardápio que a Empresa monta para mostrar na TV do balcão: um tema, os produtos exibidos e, entre eles, os Destaques. A Empresa pode ter vários, mas só um fica **ativo na TV** por vez.
_Avoid_: Cardápio digital, vitrine, board da TV

**Destaque**:
Produto exibido no Menu Board que aparece em card grande, separado dos demais.
_Avoid_: Promoção, favorito

**TV**:
Tela pareada a uma Empresa que mostra o Menu Board ativo dela. Continua conectada até alguém da Empresa desconectá-la.
_Avoid_: Dispositivo, monitor, player

**PIN de pareamento**:
Código de 4 dígitos gerado no ERP que a TV digita para se conectar à Empresa. Vale 10 minutos e só pode ser usado uma vez; gerar outro invalida o anterior.
_Avoid_: Senha da TV, código de acesso

**Sync**:
Ação manual na TV de buscar de novo o Menu Board ativo; a TV não se atualiza sozinha.
_Avoid_: Atualização automática, refresh

### Início

**Início**:
Tela de entrada depois do login: atalhos do que fazer (Nova venda em destaque), resumo de hoje ou do mês e os últimos lançamentos. O Dashboard é onde se analisa; o Início é onde se faz.
_Avoid_: Home, página inicial, dashboard

**Primeiros passos**:
Lista no Início do que a Empresa ainda não fez: cadastrar produto, lançar despesa, fazer a primeira venda e, quando pode usar o Menu Board, conectar a TV. Cada passo conta como feito pelos dados que a Empresa já tem, nada é gravado; a lista some quando todos estão feitos.
_Avoid_: Onboarding, checklist, tutorial

### Dashboard

**Período de referência**:
Ano e mês escolhidos no topo do Dashboard; cada bloco usa a parte que precisa (o ano inteiro ou o mês inteiro, sempre pela competência).
_Avoid_: Filtro global, período do dashboard

**Semana da receita**:
Semana de segunda a domingo, escolhida dentro do card de receitas por dia da semana, entre as semanas que cruzam o mês do Período de referência.
_Avoid_: Semana do filtro, semana global

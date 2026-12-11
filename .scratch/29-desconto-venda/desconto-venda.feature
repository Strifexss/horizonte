# language: pt
Funcionalidade: Desconto na venda e no item com rateio
  O operador dá desconto isolado num item ou desconto na venda inteira.
  O desconto da venda é rateado entre os produtos e só o valor é guardado:
  o percentual digitado é convertido para valor antes de persistir.

  Cenário: Desconto isolado no item reduz o total e a receita
    Dado um produto de R$ 45,90 na venda
    Quando o operador dá R$ 5,90 de desconto no item e fecha com Pix de R$ 40,00
    Então a venda fecha com total de R$ 40,00
    E o item guarda desconto de R$ 5,90 e subtotal bruto de R$ 45,90
    E a receita gerada no Extrato é de R$ 40,00

  Cenário: Desconto da venda é rateado proporcionalmente entre os itens
    Dado uma venda com itens de R$ 100,00 e R$ 50,00
    Quando o operador dá R$ 15,00 de desconto na venda
    Então o rateio grava R$ 10,00 no primeiro item e R$ 5,00 no segundo
    E o total da venda é R$ 135,00

  Cenário: Rateio fecha exato em centavos mesmo com resto de arredondamento
    Dado uma venda com três itens de R$ 10,00
    Quando o operador dá R$ 1,00 de desconto na venda
    Então a soma do rateio gravado é exatamente R$ 1,00
    E nenhum item fica com líquido negativo

  Cenário: Desconto do item e desconto da venda acumulam
    Dado uma venda com itens de R$ 100,00 e R$ 100,00
    Quando o operador dá R$ 20,00 de desconto no primeiro item e R$ 16,00 na venda
    Então o rateio usa os subtotais líquidos de R$ 80,00 e R$ 100,00
    E o total da venda é R$ 164,00

  Cenário: Desconto maior que o item é rejeitado
    Dado um item de R$ 45,90
    Quando o operador tenta R$ 50,00 de desconto no item
    Então a venda não é gravada e a tela mostra o erro no desconto

  Cenário: Desconto da venda maior que o subtotal líquido é rejeitado
    Dado uma venda de R$ 45,90
    Quando o operador tenta R$ 50,00 de desconto na venda
    Então a venda não é gravada e a tela mostra o erro no desconto

  Cenário: Desconto de 100% fecha a venda sem pagamento, receita ou conta
    Dado uma venda de R$ 45,90 sem conta cadastrada
    Quando o operador dá R$ 45,90 de desconto na venda e salva sem pagamentos
    Então a venda fecha com total zero
    E nenhuma receita é gerada

  Cenário: Editar venda aberta recalcula o rateio sem duplicar desconto
    Dado uma venda aberta com desconto na venda já rateado
    Quando o operador altera o desconto da venda e salva de novo
    Então o rateio gravado corresponde só ao novo desconto
    E o total reflete o novo valor uma única vez

  Cenário: Ranking de produtos soma a receita líquida
    Dado uma venda fechada com desconto no item
    Quando o dashboard monta o ranking do período
    Então a receita do produto é o líquido, sem o desconto

  @tela
  Cenário: Percentual digitado vira valor guardado e aparece na leitura
    Dado o modal de Nova Venda com dois produtos
    Quando o operador digita 10% de desconto num item e R$ 5,00 de desconto na venda
    Então o total exibido já é o líquido
    E ao fechar e reabrir a venda, os descontos aparecem em valor
    E o Extrato mostra a receita pelo total líquido

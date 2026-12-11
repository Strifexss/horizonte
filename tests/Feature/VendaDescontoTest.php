<?php

use App\Models\Conta;
use App\Models\Financeiro;
use App\Models\FormaPagamento;
use App\Models\Produto;
use App\Models\User;
use App\Models\Venda;
use App\Repositories\Interfaces\VendaRepositoryInterface;

function formaDescontoId(string $nome): int
{
    return (int) FormaPagamento::query()->where('nome', $nome)->whereNull('usuario_id')->value('id');
}

function produtoDesconto(User $user, string $nome, float $preco): Produto
{
    return Produto::query()->create([
        'nome' => $nome,
        'preco_compra' => $preco / 2,
        'preco_venda' => $preco,
        'usuario_id' => $user->id,
    ]);
}

it('desconto isolado no item reduz total e receita, guardando o subtotal bruto', function (): void {
    $user = User::factory()->create();
    Conta::query()->create(['nome' => 'Caixa', 'usuario_id' => $user->id, 'padrao' => 1]);
    $cafe = produtoDesconto($user, 'Café Premium', 45.90);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'itens' => [['produto_id' => $cafe->id, 'quantidade' => 1, 'valor_unitario' => 45.90, 'desconto' => 5.90]],
            'pagamentos' => [['forma_pagamento_id' => formaDescontoId('Pix'), 'valor' => 40.00]],
        ])
        ->assertSessionHas('success');

    $venda = Venda::query()->with('itens')->sole();
    $item = $venda->itens->sole();

    expect($venda->status)->toBe(Venda::STATUS_FECHADA)
        ->and((float) $venda->total)->toBe(40.00)
        ->and((float) $venda->desconto)->toBe(0.0)
        ->and((float) $item->valor_total)->toBe(45.90)
        ->and((float) $item->desconto)->toBe(5.90)
        ->and((float) $item->desconto_rateado)->toBe(0.0)
        ->and((float) Financeiro::query()->sole()->parcelas->sole()->valor)->toBe(40.00);
});

it('desconto da venda e rateado proporcionalmente entre os itens', function (): void {
    $user = User::factory()->create();
    $a = produtoDesconto($user, 'Produto A', 100);
    $b = produtoDesconto($user, 'Produto B', 50);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'desconto' => 15.00,
            'itens' => [
                ['produto_id' => $a->id, 'quantidade' => 1, 'valor_unitario' => 100],
                ['produto_id' => $b->id, 'quantidade' => 1, 'valor_unitario' => 50],
            ],
            'pagamentos' => [],
        ])
        ->assertSessionHas('success');

    $venda = Venda::query()->with('itens')->sole();
    $rateios = $venda->itens->sortBy('produto_id')->map(fn ($item): float => (float) $item->desconto_rateado)->values();

    expect((float) $venda->desconto)->toBe(15.00)
        ->and((float) $venda->total)->toBe(135.00)
        ->and($rateios->all())->toBe([10.00, 5.00]);
});

it('rateio fecha exato em centavos mesmo com resto de arredondamento', function (): void {
    $user = User::factory()->create();
    $itens = collect(['A', 'B', 'C'])->map(fn (string $nome): array => [
        'produto_id' => produtoDesconto($user, "Produto {$nome}", 10)->id,
        'quantidade' => 1,
        'valor_unitario' => 10,
    ])->all();

    $this->actingAs($user)
        ->post(route('vendas.store'), ['desconto' => 1.00, 'itens' => $itens, 'pagamentos' => []])
        ->assertSessionHas('success');

    $venda = Venda::query()->with('itens')->sole();
    $somaRateio = $venda->itens->sum(fn ($item): int => (int) round((float) $item->desconto_rateado * 100));

    expect($somaRateio)->toBe(100)
        ->and((float) $venda->total)->toBe(29.00)
        ->and($venda->itens->every(fn ($item): bool => (float) $item->valor_total - (float) $item->desconto_rateado >= 0))->toBeTrue();
});

it('desconto do item e da venda acumulam, rateio sobre o subtotal liquido', function (): void {
    $user = User::factory()->create();
    $a = produtoDesconto($user, 'Produto A', 100);
    $b = produtoDesconto($user, 'Produto B', 100);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'desconto' => 16.00,
            'itens' => [
                ['produto_id' => $a->id, 'quantidade' => 1, 'valor_unitario' => 100, 'desconto' => 20.00],
                ['produto_id' => $b->id, 'quantidade' => 1, 'valor_unitario' => 100],
            ],
            'pagamentos' => [],
        ])
        ->assertSessionHas('success');

    $venda = Venda::query()->with('itens')->sole();
    $rateios = $venda->itens->sortBy('produto_id')->map(fn ($item): float => (float) $item->desconto_rateado)->values();

    // Líquidos antes do rateio: 80 e 100 (soma 180). Rateio de 16: 16*80/180=7.11, 16*100/180=8.89.
    expect((float) $venda->total)->toBe(164.00)
        ->and($rateios->all())->toBe([7.11, 8.89]);
});

it('rejeita desconto do item maior que o subtotal do item', function (): void {
    $user = User::factory()->create();
    $cafe = produtoDesconto($user, 'Café Premium', 45.90);

    $this->actingAs($user)
        ->from(route('vendas'))
        ->post(route('vendas.store'), [
            'itens' => [['produto_id' => $cafe->id, 'quantidade' => 1, 'valor_unitario' => 45.90, 'desconto' => 50.00]],
            'pagamentos' => [],
        ])
        ->assertSessionHasErrors('desconto');

    expect(Venda::query()->count())->toBe(0);
});

it('rejeita desconto da venda maior que o subtotal liquido', function (): void {
    $user = User::factory()->create();
    $cafe = produtoDesconto($user, 'Café Premium', 45.90);

    $this->actingAs($user)
        ->from(route('vendas'))
        ->post(route('vendas.store'), [
            'desconto' => 50.00,
            'itens' => [['produto_id' => $cafe->id, 'quantidade' => 1, 'valor_unitario' => 45.90]],
            'pagamentos' => [],
        ])
        ->assertSessionHasErrors('desconto');

    expect(Venda::query()->count())->toBe(0);
});

it('desconto de 100 por cento fecha a venda sem pagamento, receita ou conta', function (): void {
    $user = User::factory()->create();
    $cafe = produtoDesconto($user, 'Café Premium', 45.90);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'desconto' => 45.90,
            'itens' => [['produto_id' => $cafe->id, 'quantidade' => 1, 'valor_unitario' => 45.90]],
            'pagamentos' => [],
        ])
        ->assertSessionHas('success');

    $venda = Venda::query()->sole();

    expect($venda->status)->toBe(Venda::STATUS_FECHADA)
        ->and((float) $venda->total)->toBe(0.0)
        ->and(Financeiro::query()->count())->toBe(0);
});

it('editar venda aberta recalcula o rateio sem duplicar o desconto', function (): void {
    $user = User::factory()->create();
    $a = produtoDesconto($user, 'Produto A', 100);
    $b = produtoDesconto($user, 'Produto B', 100);
    $payload = fn (float $desconto): array => [
        'desconto' => $desconto,
        'itens' => [
            ['produto_id' => $a->id, 'quantidade' => 1, 'valor_unitario' => 100],
            ['produto_id' => $b->id, 'quantidade' => 1, 'valor_unitario' => 100],
        ],
        'pagamentos' => [],
    ];

    $this->actingAs($user)->post(route('vendas.store'), $payload(20.00))->assertSessionHas('success');
    $venda = Venda::query()->sole();
    expect((float) $venda->total)->toBe(180.00);

    $this->actingAs($user)->put(route('vendas.update', $venda->id), $payload(10.00))->assertSessionHas('success');

    $venda->refresh()->load('itens');
    $somaRateio = $venda->itens->sum(fn ($item): int => (int) round((float) $item->desconto_rateado * 100));

    expect((float) $venda->desconto)->toBe(10.00)
        ->and((float) $venda->total)->toBe(190.00)
        ->and($somaRateio)->toBe(1000);
});

it('ranking de produtos soma a receita liquida do desconto', function (): void {
    $user = User::factory()->create();
    Conta::query()->create(['nome' => 'Caixa', 'usuario_id' => $user->id, 'padrao' => 1]);
    $cafe = produtoDesconto($user, 'Café Premium', 45.90);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'desconto' => 5.90,
            'itens' => [['produto_id' => $cafe->id, 'quantidade' => 1, 'valor_unitario' => 45.90]],
            'pagamentos' => [['forma_pagamento_id' => formaDescontoId('Pix'), 'valor' => 40.00]],
        ])
        ->assertSessionHas('success');

    $empresaId = (int) Venda::query()->sole()->empresa_id;
    $ranking = app(VendaRepositoryInterface::class)
        ->vendasPorProdutoNoPeriodo($empresaId, now()->subDay()->toDateString(), now()->addDay()->toDateString());

    expect((float) $ranking->sole()->receita)->toBe(40.00);
});

it('aceita desconto nulo no payload como zero', function (): void {
    $user = User::factory()->create();
    $cafe = produtoDesconto($user, 'Café Premium', 45.90);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'desconto' => null,
            'itens' => [['produto_id' => $cafe->id, 'quantidade' => 1, 'valor_unitario' => 45.90, 'desconto' => null]],
            'pagamentos' => [],
        ])
        ->assertSessionHas('success');

    expect((float) Venda::query()->sole()->total)->toBe(45.90);
});

it('rateia desconto de valor grande sem estourar inteiro', function (): void {
    $user = User::factory()->create();
    $imovel = produtoDesconto($user, 'Item Caro', 40000000);

    $this->actingAs($user)
        ->post(route('vendas.store'), [
            'desconto' => 40000000,
            'itens' => [['produto_id' => $imovel->id, 'quantidade' => 1, 'valor_unitario' => 40000000]],
            'pagamentos' => [],
        ])
        ->assertSessionHas('success');

    $venda = Venda::query()->with('itens')->sole();

    expect($venda->status)->toBe(Venda::STATUS_FECHADA)
        ->and((float) $venda->total)->toBe(0.0)
        ->and((float) $venda->itens->sole()->desconto_rateado)->toBe(40000000.0);
});

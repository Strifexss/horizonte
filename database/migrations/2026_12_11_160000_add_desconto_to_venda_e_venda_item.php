<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Desconto da venda (rateado entre os itens) e desconto isolado do item.
     * Só valor é guardado: o percentual digitado na tela é convertido antes.
     * `desconto_rateado` é a fatia do desconto da venda que caiu no item;
     * guardar os dois separados permite reabrir a venda sem duplicar desconto.
     */
    public function up(): void
    {
        Schema::table('venda', function (Blueprint $table) {
            $table->decimal('desconto', 15, 2)->default(0)->after('total');
        });

        Schema::table('venda_item', function (Blueprint $table) {
            $table->decimal('desconto', 15, 2)->default(0)->after('valor_total');
            $table->decimal('desconto_rateado', 15, 2)->default(0)->after('desconto');
        });
    }

    public function down(): void
    {
        Schema::table('venda', function (Blueprint $table) {
            $table->dropColumn('desconto');
        });

        Schema::table('venda_item', function (Blueprint $table) {
            $table->dropColumn(['desconto', 'desconto_rateado']);
        });
    }
};

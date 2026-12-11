import { formatCurrency, formatQuantidade } from '@/components/vendas/types';

export type VendaResumoLinha = {
    chave: string | number;
    nome: string;
    quantidade: number;
    valorTotal: number;
    desconto?: number;
};

type Props = {
    linhas: VendaResumoLinha[];
    total: number;
    /** Desconto da venda (rateado entre os itens), em valor. */
    descontoVenda?: number;
};

export default function VendaResumo({ linhas, total, descontoVenda = 0 }: Props) {
    const subtotal = linhas.reduce((soma, linha) => soma + linha.valorTotal, 0);
    const descontoItens = linhas.reduce((soma, linha) => soma + (linha.desconto ?? 0), 0);
    return (
        <div className="flex flex-col gap-3">
            {linhas.length > 0 ? (
                <div className="rounded-lg bg-slate-50 p-3 text-sm dark:bg-slate-800/60">
                    <ul className="flex flex-col gap-2">
                        {linhas.map((linha) => (
                            <li key={linha.chave} className="flex min-w-0 items-center justify-between gap-2">
                                <span className="truncate text-slate-600 dark:text-slate-300">
                                    {linha.nome} × {formatQuantidade(linha.quantidade)}
                                </span>
                                <span className="shrink-0 font-semibold text-green-600">
                                    {formatCurrency(linha.valorTotal - (linha.desconto ?? 0))}
                                </span>
                            </li>
                        ))}
                    </ul>
                    <div className="mt-3 flex flex-col gap-1 border-t border-slate-200 pt-3 dark:border-slate-700">
                        <div className="flex items-center justify-between">
                            <span>Subtotal</span>
                            <span>{formatCurrency(subtotal)}</span>
                        </div>
                        {descontoItens > 0 ? (
                            <div className="flex items-center justify-between text-red-600">
                                <span>Desconto nos itens</span>
                                <span>−{formatCurrency(descontoItens)}</span>
                            </div>
                        ) : null}
                        {descontoVenda > 0 ? (
                            <div className="flex items-center justify-between text-red-600">
                                <span>Desconto da venda</span>
                                <span>−{formatCurrency(descontoVenda)}</span>
                            </div>
                        ) : null}
                    </div>
                </div>
            ) : null}

            <div className="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3 dark:bg-slate-800/60">
                <span className="text-xs font-bold tracking-wide text-slate-600 uppercase dark:text-slate-300">Total da venda</span>
                <span className="text-2xl font-bold text-slate-900 dark:text-slate-50">{formatCurrency(total)}</span>
            </div>
        </div>
    );
}

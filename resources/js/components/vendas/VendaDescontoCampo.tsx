import { Input } from '@/components/ui/input';
import MoneyInput from '@/components/ui/money-input';
import { useState } from 'react';

type Props = {
    /** Rótulo acessível, ex.: "Desconto de X-Burger" ou "Desconto da venda". */
    label: string;
    /** Base sobre a qual o percentual incide, em centavos. */
    baseCentavos: number;
    /** Desconto sempre em valor (reais); o percentual é convertido na digitação. */
    valor: number | null;
    onChange: (valor: number | null) => void;
    disabled?: boolean;
    className?: string;
};

const PERCENTUAL_DIGITADO = /^\d*([.,]\d{0,2})?$/;

function percentualDoValor(valor: number | null, baseCentavos: number): string {
    if (!valor || baseCentavos <= 0) {
        return '';
    }

    return ((valor * 10000) / baseCentavos).toFixed(2).replace('.', ',');
}

/**
 * Campo de desconto com alternância R$ / %. O estado guardado é sempre o valor:
 * ao digitar percentual, converte para valor sobre a base e entrega o valor.
 */
export default function VendaDescontoCampo({ label, baseCentavos, valor, onChange, disabled = false, className = '' }: Props) {
    const [modo, setModo] = useState<'valor' | 'percentual'>('valor');
    const [textoPercentual, setTextoPercentual] = useState('');
    const [editandoPercentual, setEditandoPercentual] = useState(false);

    function trocarModo(novoModo: 'valor' | 'percentual'): void {
        setModo(novoModo);
        setEditandoPercentual(false);
    }

    function digitarPercentual(texto: string): void {
        if (!PERCENTUAL_DIGITADO.test(texto)) {
            return;
        }

        setTextoPercentual(texto);
        const percentual = Number(texto.replace(',', '.'));

        if (!texto || !Number.isFinite(percentual)) {
            onChange(null);
            return;
        }

        onChange(Math.round((baseCentavos * percentual) / 100) / 100);
    }

    const botaoModo = (alvo: 'valor' | 'percentual', rotulo: string) => (
        <button
            type="button"
            aria-label={`${label} em ${alvo === 'valor' ? 'valor' : 'percentual'}`}
            aria-pressed={modo === alvo}
            disabled={disabled}
            onClick={() => trocarModo(alvo)}
            className={`inline-flex h-10 min-w-9 items-center justify-center px-2 text-sm font-semibold max-md:h-11 max-md:min-w-11 ${
                modo === alvo ? 'bg-blue-600 text-white' : 'bg-muted/50 hover:bg-muted'
            } disabled:opacity-40`}
        >
            {rotulo}
        </button>
    );

    return (
        <div className={`flex min-w-0 items-stretch gap-2 ${className}`}>
            <div className="border-input flex shrink-0 overflow-hidden rounded-md border">
                {botaoModo('valor', 'R$')}
                {botaoModo('percentual', '%')}
            </div>
            {modo === 'valor' ? (
                <MoneyInput
                    aria-label={label}
                    className="h-10 min-w-0 flex-1 max-md:h-11"
                    showSymbol
                    value={valor}
                    onValueChange={onChange}
                    placeholder="Desconto"
                    disabled={disabled}
                />
            ) : (
                <Input
                    aria-label={`${label} em percentual`}
                    inputMode="decimal"
                    className="h-10 min-w-0 flex-1 max-md:h-11"
                    value={editandoPercentual ? textoPercentual : percentualDoValor(valor, baseCentavos)}
                    placeholder="0,00 %"
                    disabled={disabled}
                    onFocus={() => {
                        setTextoPercentual(percentualDoValor(valor, baseCentavos));
                        setEditandoPercentual(true);
                    }}
                    onBlur={() => setEditandoPercentual(false)}
                    onChange={(e) => digitarPercentual(e.target.value)}
                />
            )}
        </div>
    );
}

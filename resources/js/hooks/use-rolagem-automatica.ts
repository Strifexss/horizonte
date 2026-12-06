import { useEffect, useRef } from 'react';

/** Pausa em cada ponta (topo e fim) antes de inverter o sentido. */
const PAUSA_MS = 3000;
/** Velocidade em frações da altura visível por segundo (lenta, para dar tempo de ler). */
const VELOCIDADE_POR_SEGUNDO = 0.05;

/**
 * Rola o elemento devagar para baixo e para cima, em ciclo, quando o conteúdo passa da altura visível.
 * Se tudo cabe, não faz nada. O elemento deve ter `overflow-hidden` (rolagem só por código, sem barra).
 */
export function useRolagemAutomatica<T extends HTMLElement>() {
    const ref = useRef<T>(null);

    useEffect(() => {
        const elemento = ref.current;

        if (!elemento) {
            return;
        }

        let quadro = 0;
        let anterior: number | null = null;
        let posicao = 0;
        let sentido: 1 | -1 = 1;
        let pausadoAte = performance.now() + PAUSA_MS;

        function passo(agora: number): void {
            const el = ref.current;

            if (!el) {
                return;
            }

            const maximo = el.scrollHeight - el.clientHeight;
            const decorrido = anterior === null ? 0 : agora - anterior;
            anterior = agora;

            if (maximo <= 1) {
                posicao = 0;
                sentido = 1;
                el.scrollTop = 0;
            } else if (agora >= pausadoAte) {
                posicao += sentido * el.clientHeight * VELOCIDADE_POR_SEGUNDO * (decorrido / 1000);

                if (posicao >= maximo || posicao <= 0) {
                    posicao = Math.min(Math.max(posicao, 0), maximo);
                    sentido = sentido === 1 ? -1 : 1;
                    pausadoAte = agora + PAUSA_MS;
                }

                el.scrollTop = posicao;
            }

            quadro = requestAnimationFrame(passo);
        }

        elemento.scrollTop = 0;
        quadro = requestAnimationFrame(passo);

        return () => cancelAnimationFrame(quadro);
    }, []);

    return ref;
}

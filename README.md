# Médias dos benchmarks

10 rodadas por cenário, 90 execuções verificadas e 90,000 operações medidas. Cada execução usa 1000 registros, 1000 operações, 8 threads e atraso assíncrono de 1.0 s. A primeira rodada foi preservada e entrou nas médias.

| Modo | Leitura: média ± DP (ops/s) | Escrita: média ± DP (ops/s) | Misto: média ± DP (ops/s) | Erros totais |
| --- | --- | --- | --- | --- |
| strong | 39,17 ± 6,69 | 2,18 ± 0,12 | 4,09 ± 0,22 | 206 |
| eventual | 233,72 ± 40,48 | 4,39 ± 0,39 | 8,83 ± 0,40 | 1249 |
| ryw | 211,12 ± 50,74 | 4,26 ± 0,29 | 8,54 ± 0,82 | 1057 |

## Detalhamento por cenário

| Carga | Modo | N | Média (ops/s) | DP (ops/s) | Tempo médio (s) | Leitura média (ms) | Média p95 leitura (ms) | Escrita média (ms) | Média p95 escrita (ms) | Erros totais | Erros (%) | Convergência média (s) |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| leitura | strong | 10 | 39,17 | 6,69 | 26,18 | 207,21 | 278,37 | — | — | 14 | 0,14 | 0,01 |
| leitura | eventual | 10 | 233,72 | 40,48 | 4,42 | 37,48 | 65,02 | — | — | 1117 | 11,17 | 0,01 |
| leitura | ryw | 10 | 211,12 | 50,74 | 5,04 | 37,76 | 62,27 | — | — | 1023 | 10,23 | 0,02 |
| escrita | strong | 10 | 2,18 | 0,12 | 459,86 | — | — | 3649,92 | 4385,59 | 177 | 1,77 | 0,09 |
| escrita | eventual | 10 | 4,39 | 0,39 | 229,51 | — | — | 1795,25 | 2387,35 | 128 | 1,28 | 95,20 |
| escrita | ryw | 10 | 4,26 | 0,29 | 235,94 | — | — | 1879,02 | 2517,81 | 23 | 0,23 | 90,12 |
| misto | strong | 10 | 4,09 | 0,22 | 245,03 | 1759,62 | 2838,94 | 2142,66 | 3238,50 | 15 | 0,15 | 0,04 |
| misto | eventual | 10 | 8,83 | 0,40 | 113,42 | 135,51 | 361,96 | 1610,45 | 2352,13 | 4 | 0,04 | 60,70 |
| misto | ryw | 10 | 8,54 | 0,82 | 118,28 | 114,11 | 370,51 | 1734,50 | 2448,38 | 11 | 0,11 | 55,81 |

## Como interpretar

- Cada média é aritmética, com o mesmo peso para cada rodada. DP é o desvio-padrão amostral (divisor N − 1).
- As latências são médias das métricas de operações bem-sucedidas de cada rodada. A média dos p95 não é o p95 combinado de todas as operações.
- O throughput do YCSB inclui tentativas que falharam. Erros são somados, sem excluir rodadas com falhas; o JSON também fornece a média de erros por rodada.
- A espera pela convergência é medida após o YCSB e não entra no throughput. Todas as réplicas convergiram em todas as execuções incluídas.
- A base inicial é idêntica para todos os casos; processos são recriados, sem aquecimento dedicado, e a ordem dos modos alterna entre rodadas. Carga mista: 50% de probabilidade para cada operação, com contagens efetivas aleatórias.
- Medições locais feitas em sessões diferentes; as datas estão registradas em results.json. A variação do computador pode influenciar os resultados; as médias não demonstram as garantias de consistência.
- medias.json inclui média, desvio-padrão, mínimo, máximo e N de cada métrica. Também inclui operações totais divididas pelo tempo total (pooled_ops_sec), que difere da média aritmética de ops/s.

[Resultados individuais](comparacao.md) · [Médias em JSON](medias.json)

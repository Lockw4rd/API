# API


Documentação API para Teste de Caixa Preta | Engenharia de Software II

A seguir, é descrita toda a documentação da API para teste de caixa preta. A API, feita na
linguagem PHP, possui 4 métodos acessados via HTTP GET, todos retornando JSON.
Base URL:
api.php?action=<metodo>

1. Método: Somar dois números
Endpoint:
GET api.php?action=sum&a=<numero>&b=<numero>
Descrição: Soma dois números e retorna o resultado.
Parâmetros:
Nome Tipo Obrigatório Descrição
a numérico sim Primeiro número
b numérico sim Segundo número
Exemplo de chamada:
GET api.php?action=sum&a=10&b=5
Resposta:
{
"operation": "sum",
"a": 10,
"b": 5,
"result": 15
}

2. Método: Verificar se número é par
Endpoint:
GET api.php?action=is_even&n=<numero>
Descrição: Retorna true se o número for par, false caso contrário.
Parâmetros:

Nome Tipo Obrigatório
n numérico sim
Exemplo de chamada:
GET api.php?action=is_even&n=8
Resposta:
{
"operation": "is_even",
"n": 8,
"is_even": true
}

3. Método: Criar lista de 1 até N
Endpoint:
GET api.php?action=create_list&n=<numero>
Descrição: Gera uma lista contendo números de 1 até N.
Parâmetros:
Nome Tipo Obrigatório Regras
n inteiro sim n ≥ 1
Exemplo de chamada:
GET api.php?action=create_list&n=5
Resposta:
{
"operation": "create_list",
"n": 5,
"list": [1, 2, 3, 4, 5]
}

4. Método: Reverter uma string
Endpoint:
GET api.php?action=reverse&text=<string>

Descrição: Retorna a string original e seu reverso.
Parâmetros:
Nome Tipo Obrigatório
text string sim
Exemplo de chamada:
GET api.php?action=reverse&text=ABC123
Resposta:
{
"operation": "reverse",
"input": "ABC123",
"reversed": "321CBA"
}

Essa API pode ser ideal para caixa preta porque todas as funções têm entradas bem
definidas e saídas previsíveis. O testador pode validar comportamento sem saber a
implementação, permitindo criar casos de teste positivos e negativos, como:
- Parâmetros faltando;
- Tipos errados;
- Valores limite (ex.: n=0);
- Strings vazias;
- Números muito grandes.

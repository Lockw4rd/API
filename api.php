<?php
header("Content-Type: application/json; charset=UTF-8");

// Função de resposta padrão
function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

// Captura da ação
$action = $_GET['action'] ?? null;

if (!$action) {
    respond(["error" => "Nenhuma ação especificada. Use ?action=<nome>"], 400);
}

// Métodos da API
switch ($action) {

    // 1️⃣ Somar dois números
    case "sum":
        $a = $_GET['a'] ?? null;
        $b = $_GET['b'] ?? null;

        if (!is_numeric($a) || !is_numeric($b)) {
            respond(["error" => "Parâmetros 'a' e 'b' devem ser numéricos."], 400);
        }

        respond([
            "operation" => "sum",
            "a" => (float) $a,
            "b" => (float) $b,
            "result" => (float) $a + (float) $b
        ]);
        break;

    // 2️⃣ Verificar se um número é par
    case "is_even":
        $n = $_GET['n'] ?? null;

        if (!is_numeric($n)) {
            respond(["error" => "Parâmetro 'n' deve ser numérico."], 400);
        }

        respond([
            "operation" => "is_even",
            "n" => (int) $n,
            "is_even" => ((int)$n % 2 === 0)
        ]);
        break;

    // 3️⃣ Criar uma lista de 1 até N
    case "create_list":
        $n = $_GET['n'] ?? null;

        if (!is_numeric($n) || $n < 1) {
            respond(["error" => "Parâmetro 'n' deve ser um número inteiro >= 1."], 400);
        }

        $list = range(1, (int)$n);

        respond([
            "operation" => "create_list",
            "n" => (int) $n,
            "list" => $list
        ]);
        break;

    // 4️⃣ Reverter uma string
    case "reverse":
        $text = $_GET['text'] ?? null;

        if ($text === null) {
            respond(["error" => "Parâmetro 'text' é obrigatório."], 400);
        }

        respond([
            "operation" => "reverse",
            "input" => $text,
            "reversed" => strrev($text)
        ]);
        break;

    default:
        respond(["error" => "Ação desconhecida: $action"], 404);
}

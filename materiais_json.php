<?php
// materiais_json.php - materiais e seus elementos, em JSON, para a Biblioteca
require_once __DIR__ . '/conexao.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $materiais = [];
    $res = $conexao->query(
        "SELECT id, nome, categoria, descricao, origem, reciclavel FROM materias ORDER BY nome"
    );
    while ($l = $res->fetch_assoc()) {
        $materiais[(int) $l['id']] = [
            'id'         => (int) $l['id'],
            'nome'       => $l['nome'],
            'categoria'  => (string) $l['categoria'],
            'descricao'  => (string) $l['descricao'],
            'origem'     => (string) $l['origem'],
            'reciclavel' => (int) $l['reciclavel'],
            'elementos'  => [],
        ];
    }

    $res = $conexao->query(
        "SELECT c.material_id, e.simbolo, e.nome, c.concentracao, c.unidade
         FROM composicoes c
         JOIN elementos e ON e.id = c.elemento_id
         ORDER BY c.concentracao DESC"
    );
    while ($l = $res->fetch_assoc()) {
        $mid = (int) $l['material_id'];
        if (isset($materiais[$mid])) {
            $materiais[$mid]['elementos'][] = [
                'simbolo'      => $l['simbolo'],
                'nome'         => $l['nome'],
                'concentracao' => (float) $l['concentracao'],
                'unidade'      => (string) $l['unidade'],
            ];
        }
    }

    echo json_encode(array_values($materiais), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo '[]';
}
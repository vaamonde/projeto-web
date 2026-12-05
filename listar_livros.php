<?php
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexao = new mysqli("localhost", "biblioteca_social", "biblioteca_social", "biblioteca_social");
    $conexao->set_charset("utf8mb4");

    // A coluna se chama "quatidade_disponivel" (sem o "n") no banco de dados
    $sql = "SELECT titulo, autor, categoria, quatidade_disponivel
              FROM livros
             ORDER BY titulo";
    $resultado = $conexao->query($sql);

    $livros = [];
    while ($linha = $resultado->fetch_assoc()) {
        $livros[] = [
            "titulo"     => $linha["titulo"],
            "autor"      => $linha["autor"],
            "categoria"  => $linha["categoria"] ?? "",
            "disponivel" => $linha["quatidade_disponivel"] > 0
        ];
    }

    echo json_encode($livros, JSON_UNESCAPED_UNICODE);
    $conexao->close();
} catch (mysqli_sql_exception $erro) {
    error_log($erro->getMessage());
    http_response_code(500);
    echo json_encode(["erro" => "Falha ao consultar o banco de dados"]);
}

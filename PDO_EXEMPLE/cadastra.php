<?php
    require_once "conexao.php";

    $filmes = [
        "titulo" => $_POST['titulo'],
        "diretor" => $_POST['diretor'],
        "duracao_minutos" => $_POST['duracao_minutos'],
        "ano_lancamento" => $_POST['ano_lancamento']
    ];

    $categorias = [
        "Nome categoria" => $_POST['nome_categoria'],
        "Faixa etaria" => $_POST['faixa_etaria']
    ];

    foreach ($filmes as $campo => &$valor) {
        $valor = trim($valor);

        if ($valor == "" || !isset($valor)) {
            die("O campo $campo está vázio!");
        };
    };
    unset($valor);

    foreach ($categorias as $campo => &$valor) {
        $valor = trim($valor);

        if ($valor == "" || !isset($valor)) {
            die("O campo $campo está vázio!");
        };
    };
    unset($valor);

    $stmt = $pdo->prepare(
        "INSERT INTO filmes(titulo , diretor , duracao_minutos , ano_lancamento) VALUES(? , ? , ? , ?)"
    );

    $stmt->execute([$filmes['titulo'], $filmes['diretor'], $filmes['duracao_minutos'], $filmes['ano_lancamento']]);

    $stmt2 = $pdo->prepare(
        "INSERT INTO categorias(nome_categoria , faixa_etaria) VALUES(? , ?)"
    );

    $stmt2->execute([$categorias['Nome categoria'], $categorias['Faixa etaria']]);

    if ($stmt->rowCount() == 0 && $stmt2->rowCount()) {
        echo "Nenhuma colonuna afetada em Filmes ou em Categoria.";
    } else {
        echo "Colunas Criadas ou afetadas em filmes: " . $stmt->rowCount() . "\nColunas Criadas ou afetadas em categoria: " . $stmt2->rowCount();
    };
    
    header("Location: lista.php");

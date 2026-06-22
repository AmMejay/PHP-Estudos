<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . "/../models/Pessoa.php";

$request = $_SERVER['REQUEST_METHOD'];
$pessoa = new Pessoa;

if ($request === "GET") {
    $lista = $pessoa->listarPessoas();
    echo json_encode($lista);
}

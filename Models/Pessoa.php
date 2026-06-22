<?php
require_once __DIR__ . "/../conexao.php";

class Pessoa
{
    public function listarPessoas()
    {
        global $conn;
        $sql = "SELECT * FROM pessoas";
        $resultado = $conn->query($sql);
        $dados = [];
        if ($resultado) {
            while ($row = $resultado->fetch_assoc()) {
                $dados[] = $row;
            }
        }
        return $dados;
    }
    // public function listarPessoa($id)
    // {
    //     global $conn;
    //     $sql = "SELECT * FROM pessoas WHERE id = $id";
    //     $resultos = mysqli_query($conn , $sql);
    //     $dados[] = $resultos;
    // }
}

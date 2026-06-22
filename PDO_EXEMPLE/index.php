<?php
    require_once "conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Filmes</title>

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body{
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    background: linear-gradient(
        135deg,
        #0f172a,
        #111827,
        #1e293b
    );

    padding: 30px;
}

.container{
    width: 100%;
    max-width: 700px;

    background: rgba(20, 25, 35, 0.95);

    border-radius: 18px;

    padding: 35px;

    box-shadow:
        0 0 10px rgba(255,255,255,0.08),
        0 0 30px rgba(255,255,255,0.04);

    transition: transform .3s ease,
                box-shadow .3s ease;
}

.container:hover{
    transform: translateY(-3px);

    box-shadow:
        0 0 15px rgba(255,255,255,0.12),
        0 0 40px rgba(255,255,255,0.06);
}

h1{
    color: white;
    margin-bottom: 20px;
    font-size: 1.6rem;
}

.section{
    margin-bottom: 30px;
}

.form-group{
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

label{
    color: #d1d5db;
    margin-bottom: 6px;
    font-size: .95rem;
}

input{
    background: #111827;
    border: 1px solid #374151;

    color: white;

    padding: 12px;
    border-radius: 10px;

    transition:
        border-color .3s,
        box-shadow .3s,
        transform .2s;
}

input:focus{
    outline: none;

    border-color: #60a5fa;

    box-shadow: 0 0 10px rgba(96,165,250,.4);

    transform: scale(1.01);
}

button{
    width: 100%;

    padding: 14px;

    border: none;
    border-radius: 10px;

    background: #2563eb;
    color: white;

    font-size: 1rem;
    font-weight: bold;

    cursor: pointer;

    transition:
        background .3s,
        transform .2s;
}

button:hover{
    background: #1d4ed8;
    transform: translateY(-2px);
}

button:active{
    transform: scale(.98);
}

hr{
    border: none;
    height: 1px;
    background: #374151;
    margin: 25px 0;
}

</style>

</head>
<body>

<div class="container">

    <form action="cadastra.php" method="POST">

        <div class="section">
            <h1>🎬 Cadastro - Filme</h1>

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" name="titulo" id="titulo">
            </div>

            <div class="form-group">
                <label for="diretor">Diretor</label>
                <input type="text" name="diretor" id="diretor">
            </div>

            <div class="form-group">
                <label for="duracao_minutos">Duração (min)</label>
                <input type="text" name="duracao_minutos" id="duracao_minutos">
            </div>

            <div class="form-group">
                <label for="ano_lancamento">Ano de lançamento</label>
                <input type="date" name="ano_lancamento" id="ano_lancamento">
            </div>
        </div>

        <hr>

        <div class="section">
            <h1>🏷️ Cadastro - Categoria</h1>

            <div class="form-group">
                <label for="nome_categoria">Categoria</label>
                <input type="text" name="nome_categoria" id="nome_categoria">
            </div>

            <div class="form-group">
                <label for="faixa_etaria">Faixa Etária</label>
                <input type="text" name="faixa_etaria" id="faixa_etaria">
            </div>
        </div>

        <button type="submit">
            Salvar Cadastro
        </button>

    </form>

</div>

</body>
</html>
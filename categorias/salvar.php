<?php
require __DIR__ . "/../src/conexao-bd.php";
require __DIR__ . "/../src/Modelo/Categoria.php";
require __DIR__ . "/../src/Repositorio/CategoriaRepositorio.php";

$categoriaRepositorio = new CategoriaRepositorio($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = !empty($_POST['id']) ? $_POST['id'] : null;
    $categoria = new Categoria(
        $id,
        $_POST['categoria'],
    );

    if ($categoria->getId()) {
        $categoriaRepositorio->atualizar($categoria);
    } else {
        $categoriaRepositorio->salvar($categoria);
    }

    header("Location: listar.php");
    exit();
}

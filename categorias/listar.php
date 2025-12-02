<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header("Location: login.php");
  exit;
}
$usuarioLogado = $_SESSION['usuario'] ?? null;
if (!$usuarioLogado) {
  header('Location: login.php');
  exit;
}
require __DIR__ . "/../src/conexao-bd.php";
require __DIR__ . "/../src/Modelo/Categoria.php";
require __DIR__ . "/../src/Repositorio/CategoriaRepositorio.php";

$categoriaRepositorio = new CategoriaRepositorio($pdo);
$categorias = $categoriaRepositorio->buscarTodos();
?>
<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="stylesheet" href="../css/reset.css">
  <link rel="stylesheet" href="../css/form.css">
  <link rel="stylesheet" href="../css/dashboard.css">
  <link rel="stylesheet" href="../css/index.css">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap"
    rel="stylesheet">
  <title>Hanahaki - Categorias</title>
</head>

<body class="pagina-listar">
  <header class="container-admin">
    <div class="topo-direita">
      <span>Bem-vindo, <?php echo htmlspecialchars($usuarioLogado); ?></span>
      <form action="../logout.php" method="post" style="display:inline;">
        <button type="submit" class="botao-sair">Sair</button>
      </form>
    </div>
    <nav class="menu-adm">
      <a href="../dashboard.php">Dashboard</a>
      <a href="../categorias/listar.php">Categorias</a>
      <a href="../produtos/listar.php">Produtos</a>
      <a href="../usuarios/listar.php">Usuários</a>
    </nav>

  </header>
  <main>
  <h2 class="titulo-lista">Lista - Categorias</h2>
  <section class="container-table">

  <div class="tabela-lilas">

    <table class="tabela-listagem">
      <thead>
        <tr>
          <th>Categoria</th>
          <th>Editar</th>
          <th>Excluir</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($categorias as $categoria): ?>
          <tr>
            <td><?= htmlspecialchars($categoria->getCategoria()) ?></td>
            <td><a class="botao-editar" href="form.php?id=<?= $categoria->getId() ?>">Editar</a></td>

            <td>
              <form action="excluir.php" method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?= $categoria->getId() ?>">
                <input type="submit" class="botao-excluir" value="Excluir">
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="acoes-rodape">
      <a class="botao-cadastrar" href="form.php">Cadastrar categoria</a>

      <form action="gerador-pdf.php" method="post" style="display:inline;">
        <input type="submit" value="Baixar Relatório">
      </form>
    </div>

  </div>

</section>

</main>

</body>

</html>
<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
$usuarioLogado = $_SESSION['usuario'] ?? null;
if (!$usuarioLogado) {
    header('Location: login.php');
    exit;
}

function pode(string $perm): bool
{
    return in_array($perm, $_SESSION['permissoes'] ?? [], true);
}
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Hanahaki</title>

    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/header.css"> 
    <link rel="stylesheet" href="css/dashboard.css?v=2"> 
</head>

<body class="pagina-dashboard">

<header class="container-admin">

    <div class="logo">
        Floricultura <br><strong>HANAHAKI</strong>
    </div>

    <nav>
        <a href="index.php">Início</a>
        <a href="produtos/listar.php">Produtos</a>
    </nav>

    <div class="topo-direita">
        <span>Bem-vindo, <?php echo htmlspecialchars($usuarioLogado); ?></span>
        <form action="logout.php" method="post" style="display:inline;">
            <button type="submit" class="botao-sair">Sair</button>
        </form>
    </div>

</header>


<main class="dashboard">
    <section class="cards-container">

        <?php if (pode('categorias.listar')): ?>
            <a class="card card-categorias" href="categorias/listar.php">
                <h2>Categorias</h2>
                <p>Listar e gerenciar categorias.</p>
            </a>
        <?php endif; ?>

        <?php if (pode('produtos.listar')): ?>
            <a class="card card-produtos" href="produtos/listar.php">
                <h2>Produtos</h2>
                <p>Listar e gerenciar produtos.</p>
            </a>
        <?php endif; ?>

        <?php if (pode('usuarios.listar')): ?>
            <a class="card card-usuarios" href="usuarios/listar.php">
                <h2>Usuários</h2>
                <p>Gerenciar e cadastrar usuários.</p>
            </a>
        <?php endif; ?>

    </section>
</main>

</body>
</html>

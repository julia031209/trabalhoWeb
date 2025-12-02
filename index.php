<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Floricultura HANAHAKI</title>
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/index.css?v=1">


</head>

<body>

  <header class="container-admin">
    <div class="logo">
      Floricultura <br><strong>HANAHAKI</strong>
    </div>
   
    </div>
        <nav>
            <a href="index.php">Início</a>
            <a href="produtos/listar.php">Produtos</a>
            <a href="dashboard.php" class="login-button">Fazer login</a>
        </nav>

        <?php if (!empty($_SESSION['usuario'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <form action="logout.php" method="post" style="display: inline;">
                <button type="submit" class="login-button">Sair</button>
            </form>
        <?php endif; ?>
        </nav>
  </header>

  <main>
    <h2>ARRANJOS FLORAIS</h2>
    <p>Disponíveis para a compra</p>

    <div class="produtos">
      <div class="secao-produto">
        <img src="img/suspiroRoxo.png" alt="Suspiros de Roxo">
        <div class="informacoes">
          <h3>Suspiros de Roxo</h3>
          <p>Flores</p>
          <p>R$250,99</p>
        </div>
      </div>

      <div class="secao-produto">
        <img src="img/mar.png" alt="Mar">
        <div class="informacoes">
          <h3>Mar</h3>
          <p>Hortênsias e rosas brancas</p>
          <p>R$200,99</p>
        </div>
      </div>

      <div class="secao-produto">
        <img src="img/uva.png" alt="Uva">
        <div class="informacoes">
          <h3>Uva</h3>
          <p>flores roxas</p>
          <p>R$250,99</p>
        </div>      
      </div>

      <div class="secao-produto">
        <img src="img/frutasvermelhas.png" alt="Frutas Vermelhas">
        <div class="informacoes">
          <h3>Frutas Vermelhas</h3>
          <p>flores vermelhas</p>
          <p>R$249,99</p>
        </div>
      </div>
    </div>
  </main>

</body>
</html>

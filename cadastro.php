<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastre-se</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<header>
  <div class="header-top">
    <div class="logo">
      <h1>Game<span>Verse</span></h1>
    </div>

    <div class="barra-pesquisa">
      <input type="text" placeholder="Buscar produtos...">
      <button><i class="fas fa-search"></i></button>
    </div>

    <div class="btn">
      <?php
        if (!isset($_SESSION['usuario_id'])) {
          // Usuário NÃO está logado
          echo '<a href="login.php"><button class="login-btn">Login</button></a>';
        } else {
          // Usuário ESTÁ logado
          $nome = htmlspecialchars($_SESSION['usuario_nome']); // segurança
          echo '<a href="logout.php" class="login-btn">'.$nome.'</a>';
        }
      ?>

      <div class="cart">
        <i class="fas fa-shopping-cart"></i>
      </div>
    </div>
  </div>

  <nav>
    <ul class="nav-links">
      <li><a href="index.php">Início</a></li>
      <li><a href="#">Jogos</a></li>
      <li><a href="#">Consoles</a></li>
      <li><a href="#">Acessórios</a></li>
      <li><a href="contato.php">Contato</a></li>
    </ul>
  </nav>
</header>


  <section class="cadastro-section">
    <div class="cadastro-container">
      <h2>Crie sua conta</h2>
      <form action="processa_cadastro_usuario.php" method="POST">

        <div class="input-group">
          <label for="nome">Nome Completo</label>
          <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>
        </div>

        <div class="input-group">
          <label for="endereco">Endereço</label>
          <input type="text" id="endereco" name="endereco" placeholder="Digite seu endereço" required>
        </div>

        <div class="input-group">
          <label for="cpf">CPF</label>
          <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" required>
        </div>

        <div class="input-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>
        </div>

        <div class="input-group">
          <label for="senha">Senha</label>
          <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>
        </div>

        <button type="submit" class="cadastro-submit">Cadastrar</button>
      </form>
    </div>
  </section>

  <footer>
    <div class="footer-container">
      <div class="columns">
        <div class="column">
          <h4>Institucional</h4>
          <a href="sobre.php">Sobre Nós</a>
          <a href="contato.php">Trocas e Devoluções</a>
        </div>
        <div class="column">
          <h4>Atendimento</h4>
          <a href="contato.php">Fale Conosco</a>
          <a href="#">Dúvidas Frequentes</a>
          <a href="#">Acompanhar Pedido</a>
        </div>
      </div>

      <div class="contact">
        <p>© 2025 GameVerse. CNPJ: 00.000.000/0000-00 | Todos os direitos reservados.</p>
      </div>
    </div>
  </footer>

</body>
</html>
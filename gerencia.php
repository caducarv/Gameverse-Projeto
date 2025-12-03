<?php
require 'auth.php';
require 'config.php';

// Buscar todos os produtos
$result = $conn->query("SELECT * FROM produtos");
if ($result->num_rows > 0) {
    // Armazena todos os produtos em um array
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    $products = []; // Nenhum produto encontrado
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GameVerse inicio</title>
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
      <?php
        if (isset($_SESSION['usuario_admin']) == 1) {
          // Usuário NÃO está logado
          echo '<li><a href="gerencia.php">gerencia</a></li>';
        }
      ?>
    </ul>
  </nav>
</header>


  <section class="product-section">
     <a href="create_produto.php">adicionar produto</a>
    <table>
        <tr>
            <th>Nome</th>
            <th>Preço</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= htmlspecialchars($product['nome']) ?></td>
                <td>R$ <?= number_format($product['preco'], 2, ',', '.') ?></td>
                <td class="actions">
                    <a href="update_produto.php?id=<?= $product['id'] ?>" class="edit-btn">Editar</a>
                    <a href="delete_produto.php?id=<?= $product['id'] ?>" class="delete-btn" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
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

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
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif;background-color: #ddd">
        <tr style="text-align: left;">
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Nome</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd;">Preço</th>
            <th style="padding: 12px; border-bottom: 2px solid #ddd;"></th>
        </tr>

        <?php foreach ($products as $product): ?>
            <tr style="transition: background 0.3s;">
                <td style="padding: 12px;"><?= htmlspecialchars($product['nome']) ?></td>
                <td style="padding: 12px;">R$ <?= number_format($product['preco'], 2, ',', '.') ?></td>
                <td style="padding: 12px; text-align: center;">
                    <a href="comprar_produto.php?id=<?= $product['id'] ?>"
                      style="background:#6a009b; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px;">
                        Comprar
                    </a>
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

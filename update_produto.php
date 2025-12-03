<?php
require 'auth.php';
require 'config.php';

if (!isset($_GET['id'])) {
    header("Location: gerencia.php");
    exit;
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];

    // Atualizar produto com mysqli
    $stmt = $conn->prepare("UPDATE produtos SET nome=?, categoria=?, preco=? WHERE id=?");
    $stmt->bind_param("ssdi", $nome, $categoria, $preco, $id); // s=string, d=decimal, i=integer
    $stmt->execute();
    $stmt->close();

    header("Location: gerencia.php");
    exit;
}

// Buscar produto com mysqli
$stmt = $conn->prepare("SELECT * FROM produtos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $product = $result->fetch_assoc()) {
    // $product agora contém os dados do produto
} else {
    echo "Produto não encontrado.";
    exit;
}

$stmt->close();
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
    <div class="form-container">
        <h2>Editar Produto</h2>
        <form method="POST">
            <input type="text" name="nome" value="<?= htmlspecialchars($product['nome']) ?>" required>
            <textarea name="categoria"><?= htmlspecialchars($product['categoria']) ?></textarea>
            <input type="number" step="0.01" name="preco" value="<?= $product['preco'] ?>" required>
            <button type="submit">Salvar</button>
        </form>
        <a href="index.php" class="back-link">← Voltar</a>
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

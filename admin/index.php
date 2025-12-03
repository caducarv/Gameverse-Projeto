<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Base Operacional</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />  
  <link rel="stylesheet" href="css/style.css">

</head>

<body>
  <div class="app">

    <aside class="sidebar">
      <div class="brand">
        <div class="logo">🎮</div>
        <div>
          <h1>Base Operacional</h1>
          <div class="text-xs text-gray-500">Painel de Gestão</div>
        </div>
      </div>

      <nav class="nav" aria-label="Navegação Principal">
        <div class="nav-item active" data-item="inicio">
          <i class="fas fa-home"></i>
          <div class="title">Início</div>
        </div>
        <div class="nav-item" data-item="vendas">
          <i class="fas fa-receipt"></i>
          <div class="title">Vendas</div>
        </div>
        <div class="nav-item" data-item="produtos">
          <i class="fas fa-box-open"></i>
          <div class="title">Produtos</div>
        </div>
        <div class="nav-item" data-item="estatisticas">
          <i class="fas fa-chart-bar"></i>
          <div class="title">Estatísticas</div>
        </div>
      </nav>

      <div class="sidebar-footer">
        <div class="logout-btn" onclick="handleLogout()">
          <i class="fas fa-sign-out-alt"></i>
          <div class="title">Sair</div>
        </div>
      </div>
    </aside>


    <main class="main">
      <div class="container">
        <div id="dashboard-content"></div>
      </div>

      <!-- Modal de Vendas -->
      <div id="modalVenda" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50"></div>

      <!-- Modal de Produtos -->
      <div id="modalProduto" class="modal">
        <div class="modal-content">
          <h3 id="modal-titulo">Adicionar Produto</h3>
          <input type="text" id="nome" placeholder="Nome do produto">
          <input type="text" id="preco" placeholder="Preço">
          <input type="text" id="imagem" placeholder="URL da imagem (opcional)">
          <button class="btn" onclick="salvarProduto()">Salvar</button>
          <button class="btn" style="background:#d9534f" onclick="fecharModalProduto()">Cancelar</button>
        </div>
      </div>
    </main>
  </div>

  <script src="js/index.js"></script>
</body>

</html>
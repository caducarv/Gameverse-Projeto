<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>GameForge Console — Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

  <main class="d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-sm login-card" style="width:960px; max-width:95%;">
      <div class="row g-0">

        <!-- Lado azul -->
        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center login-side"
             style="background:#0d6efd; color:white;">
          <div class="p-4 text-center">
            <i class="bi bi-controller display-4"></i>
          </div>
        </div>

        <!-- Formulário -->
        <div class="col-md-6">
          <div class="card-body p-5">
            <h4 class="card-title mb-1">Acesse sua conta</h4>
            <p class="text-muted mb-4">Faça login para gerenciar a loja.</p>

            <form action="processa_login.php" method="POST" class="mb-3">

              <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input 
                  type="email"
                  class="form-control"
                  name="email"
                  required
                >
              </div>

              <div class="mb-3">
                <label class="form-label">Senha</label>
                <input 
                  type="password"
                  class="form-control"
                  name="senha"
                  required
                >
              </div>

              <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>

            <div class="text-center mt-2">
              <a href="cadastro.php" class="small">Criar admin</a>
            </div>

          </div>
        </div>

      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

const contents = {
    inicio: `
        <h2>Central do Jogador</h2>
        <p class="lead">Bem-vindo(a)! Confira o status de suas compras e acesse seu conteúdo digital.</p>

        <div class="card p-4">
          <div class="status-box bg-blue-50 border border-blue-200">
            <div class="flex items-center gap-4">
              <i class="fas fa-truck text-3xl text-blue-600"></i>
              <div>
                <h3 class="font-semibold text-lg text-blue-800">Status do Pedido Mais Recente</h3>
                <p class="text-sm text-blue-700">
                  Sua encomenda <strong>#12345</strong> (Ex: <em>CyberPunk 2077</em>) foi <strong>ENVIADA</strong>!
                </p>
              </div>
            </div>
            <a href="https://rastreamento.correios.com.br/app/index.php" target="_blank"
              class="px-4 py-2 rounded-lg font-semibold text-white bg-blue-600 hover:bg-blue-700 transition duration-150 text-sm">
              Rastrear Entrega
            </a>
          </div>
        </div>

        <div class="card">
          <h3 class="text-xl font-semibold mb-4">Acesso Rápido</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div
              class="text-center bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer hover:shadow-md transition duration-200"
              onclick="console.log('Trocar Recompensas')">
              <i class="fas fa-trophy text-3xl text-yellow-500 mb-2"></i>
              <div class="font-semibold text-gray-800">Verificar Pontos Fidelidade</div>
              <p class="text-xs text-gray-500 mt-1">Acumule [X] pontos e troque por descontos exclusivos.</p>
            </div>

            <div
              class="text-center bg-gray-50 border border-gray-200 rounded-xl p-4 cursor-pointer hover:shadow-md transition duration-200"
              onclick="console.log('Editar Perfil')">
              <i class="fas fa-user-cog text-3xl text-gray-500 mb-2"></i>
              <div class="font-semibold text-gray-800">Alterar Dados de Login e Senha</div>
              <p class="text-xs text-gray-500 mt-1">Mantenha sua conta segura e atualize seus dados.</p>
            </div>
          </div>
        </div>

        <div class="card p-4">
          <h3 class="text-xl font-semibold mb-2">Comunidade e Eventos (Acesso Exclusivo)</h3>
          <p class="text-sm text-gray-600 mb-4">
            Participe de sorteios, torneios e tenha acesso antecipado a pré-vendas através do nosso Discord oficial!
          </p>
          <a href="https://discord.gg/invite_fake" target="_blank"
            class="px-4 py-2 rounded-lg font-semibold text-white bg-purple-600 hover:bg-purple-700 transition duration-150 text-sm">
            Acessar Discord
          </a>
        </div>
      `,

    vendas: `
        <h2>Vendas e Pedidos (Administração)</h2>
        <p class="lead">Gerencie todos os pedidos, faturas e retornos da sua loja.</p>

        <div class="card p-4">
          <h3 class="text-xl font-semibold mb-4">Gerenciamento de Vendas</h3>

          <!--Barra de busca -->
          <div class="relative busca-ped">
            <input
              id="buscaPedido"
              type="text"
              placeholder="Buscar pedido..."
              onkeyup="filtrarPedidos()" 
              class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />           
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 w-5 h-5 text-gray-400"></i>
          </div>

          <div class="overflow-x-auto shadow-lg rounded-2xl border border-gray-200 bg-white">
            <table class="min-w-full text-sm text-left text-gray-600" id="tabelaPedidos">
              <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                  <th class="px-6 py-3 text-gray-900">Pedido</th>
                  <th class="px-6 py-3 text-gray-900">Cliente</th>
                  <th class="px-6 py-3 text-gray-900">Data</th>
                  <th class="px-6 py-3 text-gray-900">Valor</th>
                  <th class="px-6 py-3 text-gray-900">Status</th>
                  <th class="px-6 py-3 text-gray-900"></th>
                </tr>
              </thead>
              <tbody>
                <!-- Exemplo: Pedido Pago -->
                <tr class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">#1023</td>
                  <td class="px-6 py-4">Lucas Souza</td>
                  <td class="px-6 py-4">12/10/2025</td>
                  <td class="px-6 py-4">R$ 3.588,87</td>
                  <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Concluído</span>
                  </td>
                  <td class="px-6 py-4">
                    <button onclick="abrirModalVenda('#1023')" class="text-blue-600 hover:underline">Detalhes</button>
                  </td>
                </tr>

                <!-- Exemplo: Em Andamento -->
                <tr class="border-b hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">#1024</td>
                  <td class="px-6 py-4">João Lima</td>
                  <td class="px-6 py-4">13/10/2025</td>
                  <td class="px-6 py-4">R$ 1800,00</td>
                  <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">Em andamento</span>
                  </td>
                  <td class="px-6 py-4">
                    <button onclick="abrirModalVenda('#1023')" class="text-blue-600 hover:underline">Detalhes</button>
                  </td>
                </tr>

                <!-- Exemplo: Cancelado -->
                <tr class="hover:bg-gray-50">
                  <td class="px-6 py-4 font-medium text-gray-900">#1025</td>
                  <td class="px-6 py-4">Ana Oliveira</td>
                  <td class="px-6 py-4">14/10/2025</td>
                  <td class="px-6 py-4">R$ 300,00</td>
                  <td class="px-6 py-4">
                    <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Cancelado</span>
                  </td>
                  <td class="px-6 py-4">
                    <button onclick="abrirModalVenda('#1023')" class="text-blue-600 hover:underline">Detalhes</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      `,

    produtos: `
        <h2>Catálogo de Produtos (Administração)</h2>
        <p class="lead">Gerencie seus produtos, edite preços e adicione novos itens à loja oficial.</p>
        <button class="add-btn" onclick="abrirModalProduto()">+ Adicionar Produto</button>
        
        <div id="cards-container" class="card-grid"></div>
      `,

    estatisticas: `
        <h2>Meu Histórico de Jogador</h2>
        <p class="lead">Veja seus gastos, jogos adquiridos e seus gêneros favoritos.</p>

        <div class="metric-grid">
          <div class="metric-card border-l-4 border-blue-500">
            <div class="metric-label">Total Gasto na Loja</div>
            <div class="metric-value">R$ 1.250,00</div>
            <span class="text-sm text-blue-600 font-medium">Desde que entrou para a comunidade!</span>
          </div>
          <div class="metric-card border-l-4 border-green-500">
            <div class="metric-label">Jogos Adquiridos</div>
            <div class="metric-value">25</div>
            <span class="text-sm text-green-500 font-medium">Pronto para a próxima aventura!</span>
          </div>
          <div class="metric-card border-l-4 border-yellow-500">
            <div class="metric-label">Última Compra</div>
            <div class="metric-value">4 dias atrás</div>
            <span class="text-sm text-yellow-600 font-medium">Não perca o próximo lançamento!</span>
          </div>
          <div class="metric-card border-l-4 border-purple-500">
            <div class="metric-label">Pontos de Fidelidade</div>
            <div class="metric-value">4.500</div>
            <span class="text-sm text-purple-600 font-medium">Troque por descontos!</span>
          </div>
        </div>

        <div class="chart-container">
          <h3 class="text-xl font-semibold mb-4 text-center">Seus Gêneros Favoritos</h3>
          <div class="chart-wrapper">
            <canvas id="topProductsChart" height="320"></canvas>
          </div>
        </div>

        <div class="card bg-blue-50 border border-blue-200">
          <h3 class="text-xl font-semibold text-blue-800 mb-2">Recomendações Personalizadas</h3>
          <p class="text-sm text-blue-700">
            Baseado no seu histórico de RPGs e Ação, confira a pré-venda de <strong>Phantom Nexus</strong>!
          </p>
          <button
            class="mt-3 px-4 py-2 rounded-lg font-semibold text-white bg-blue-600 hover:bg-blue-700 transition duration-150 text-sm">
            Ver Pré-venda
          </button>
        </div>
      `
};

// Funções Gerais
function renderContent(pageId) {
    const contentDiv = document.getElementById('dashboard-content');
    if (contents[pageId]) {
        contentDiv.innerHTML = contents[pageId];
        if (pageId === 'estatisticas') setTimeout(initializeCharts, 0);
        if (pageId === 'produtos') setTimeout(renderizarCards, 0);
    }
}

function initializeCharts() {
    const ctx = document.getElementById('topProductsChart');
    if (ctx && window.Chart) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Ação', 'RPG', 'Estratégia', 'Esporte', 'Indie'],
                datasets: [{
                    label: 'Seus Jogos por Gênero',
                    data: [12, 8, 3, 1, 1],
                    backgroundColor: [
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(251, 191, 36)',
                        'rgb(236, 72, 153)',
                        'rgb(99, 102, 241)'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
}

function handleLogout() {
    const main = document.getElementById('dashboard-content');
    main.innerHTML = `
        <div class="container text-center py-20">
          <h2 class="text-red-500">Sessão Encerrada</h2>
          <p class="lead">Você saiu da Base Operacional. Recarregue a tela para reabrir o aplicativo.</p>
        </div>
      `;
    document.querySelectorAll('.nav-item').forEach(nav => nav.style.pointerEvents = 'none');
    console.log('Usuário deslogado com sucesso.');
}

document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
        const id = item.getAttribute('data-item');
        document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
        item.classList.add('active');
        renderContent(id);
    });
});

window.onload = () => renderContent('inicio');

// Aba Vendas
function abrirModalVenda(pedido) {
  html = `    
    <div class="bg-white rounded-2xl shadow-xl w-[50rem] p-6 border-l-4 border-green-500 metric-card">
      <h3 id="pedidoTitulo" class="text-lg font-semibold text-gray-800 mb-2"></h3>
      <p class="text-sm text-gray-900 mb-4 font-semibold">Detalhes do pedido:</p>

      <table class="w-full text-sm text-left text-gray-600 mb-4">
        <thead>
          <tr class="text-gray-700 border-b text-xs uppercase">
            <th class="py-2 text-gray-900">Produto</th>
            <th class="py-2 text-gray-900">Qtd</th>
            <th class="py-2 text-gray-900 text-right">Preço</th>
          </tr>
        </thead>
        <tbody id="itensPedido">
          <tr>
            <td class="py-1">Console PlayStation 5 Slim</td>
            <td class="py-1">1</td>
            <td class="py-1 text-right">R$ 3.588,87</td>
          </tr>
        </tbody>
      </table>

      <div class="flex justify-between items-center border-t pt-3">
        <span class="text-gray-700 font-medium">Total:</span>
        <span id="totalPedido" class="font-semibold text-gray-900">R$ 3.588,87</span>
      </div>

      <div class="mt-6 text-right">
        <button onclick="fecharModalVenda()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg">
          Fechar
        </button>
      </div>
    </div>`;

  const contentModal = document.getElementById('modalVenda');
  contentModal.innerHTML = html;
  modalVenda.classList.remove("hidden");
  modalVenda.classList.add("flex");

}

function fecharModalVenda(){
  const modal = document.getElementById("modalVenda");
  modal.classList.add("hidden");
  modal.classList.remove("flex");
}

//Função de buscar pedidos
function filtrarPedidos() {
  const input = document.getElementById("buscaPedido");
  const filtro = input.value.toLowerCase();
  const linhas = document.querySelectorAll("#tabelaPedidos tbody tr");

  linhas.forEach(linha => {
    const numeroPedido = linha.querySelector("td").textContent.toLowerCase();
    linha.style.display = numeroPedido.includes(filtro) ? "" : "none";
  });
}
// Fim Aba Vendas


// Aba Produtos
const modalProduto = document.getElementById("modalProduto");
let produtos = JSON.parse(localStorage.getItem("produtos")) || [
  { nome: "PlayStation 5", preco: "4.999,00", imagem: "https://mirandacomputacao.jetassets.com.br/produto/multifotos/48879-3_48879.jpg" },
  { nome: "Monitor Gamer LG UltraGear", preco: "1.849,99", imagem: "https://www.lg.com/content/dam/channel/wcms/br/images/produtos/it/34gp63a-b/1-1600-34gp63a-b.jpg/jcr:content/renditions/thum-1600x1062.jpeg?w=800" },
  { nome: "Notebook ASUS Vivobook", preco: "3.099,00", imagem: "https://lojasimperio-s3.s3.amazonaws.com/lojasimp/assets/products-images/fa893aaa-3066-4148-a0d7-824f2f1348bb.webp" }
];
let editIndex = null;

function renderizarCards() {
  const container = document.getElementById("cards-container");
  container.innerHTML = "";
  produtos.forEach((p, i) => {
    const card = document.createElement("div");
    card.className = "card-produto";
    card.innerHTML = `
      <img src="${p.imagem}" alt="${p.nome}">
      <h3>${p.nome}</h3>
      <p>R$ ${p.preco}</p>
      <div class="acoes">
        <button class="btn" onclick="editarProduto(${i})">Editar</button>
        <button class="btn" style="background:#d9534f" onclick="excluirProduto(${i})">Excluir</button>
      </div>
    `;
    container.appendChild(card);
  });
}

function abrirModalProduto() {
  modalProduto.style.display = "flex";
  document.getElementById("modal-titulo").textContent = "Adicionar Produto";
  document.getElementById("nome").value = "";
  document.getElementById("preco").value = "";
  document.getElementById("imagem").value = "";
  editIndex = null;
}

function fecharModalProduto() { 
  modalProduto.style.display = "none"; 
}

function salvarProduto() {
  const nome = document.getElementById("nome").value;
  const preco = document.getElementById("preco").value;
  const imagem = document.getElementById("imagem").value || 
    "https://mirandacomputacao.jetassets.com.br/produto/multifotos/48879-3_48879.jpg";
  
  if (editIndex === null) produtos.push({ nome, preco, imagem });
  else produtos[editIndex] = { nome, preco, imagem };

  localStorage.setItem("produtos", JSON.stringify(produtos));
  renderizarCards();
  fecharModalProduto();
}

function editarProduto(index) {
  const p = produtos[index];
  abrirModalProduto();
  document.getElementById("modal-titulo").textContent = "Editar Produto";
  document.getElementById("nome").value = p.nome;
  document.getElementById("preco").value = p.preco;
  document.getElementById("imagem").value = p.imagem;
  editIndex = index;
}

function excluirProduto(index) {
  if (confirm("Tem certeza que deseja excluir este produto?")) {
    produtos.splice(index, 1);
    localStorage.setItem("produtos", JSON.stringify(produtos));
    renderizarCards();
  }
}
// Fim Aba Produtos

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        th {
            cursor: pointer;
        }

        .modal-body canvas {
            max-width: 100%;
        }
    </style>
</head>

<body class="p-4">

    <div class="container">
        <h1 class="mb-4">Painel Administrativo</h1>

        <div class="d-flex justify-content-between mb-3">
            <input type="text" id="searchInput" class="form-control w-50" placeholder="Pesquisar...">
            <div>
                <button class="btn btn-primary me-2" id="exportBtn">Exportar CSV</button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#dashboardModal">Ver Dashboard</button>
            </div>
        </div>

        <table class="table table-bordered table-hover" id="inscritosTable">
            <thead class="table-dark">
                <tr>
                    <th data-column="id">ID</th>
                    <th data-column="nome">Nome</th>
                    <th data-column="cpf">CPF</th>
                    <th data-column="email">Email</th>
                    <th data-column="categoria">Categoria</th>
                    <th data-column="telefone">Telefone</th>
                    <th data-column="estado">Estado</th>
                    <th data-column="como_soube">Como soube</th>
                    <th data-column="receber_notificacao">Notificação</th>
                    <th data-column="criado_em">Criado em</th>
                    <th data-column="situacao">Status</th>
                </tr>
            </thead>
            <tbody>
                <!-- Dados carregados via AJAX -->
            </tbody>
        </table>

        <!-- Paginação -->
        <nav>
            <ul class="pagination" id="pagination"></ul>
        </nav>
    </div>

    <!-- Modal Dashboard -->
    <div class="modal fade" id="dashboardModal" tabindex="-1" aria-labelledby="dashboardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dashboardModalLabel">Dashboard - Percentual por Estado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <canvas id="estadoChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <a href="/controller/controller_get_inscricao.php"></a>
    <script>
        let inscritos = [];
        let currentPage = 1;
        const rowsPerPage = 10;

        // Função para buscar dados do backend
        async function fetchInscritos() {
            try {
                const res = await fetch('../controller/controller_get_inscricao.php');
                if (!res.ok) {
                    throw new Error(`Erro HTTP: ${res.status}`);
                }
                const json = await res.json();

                if (json.success) {
                    inscritos = json.data; // <- aqui pegamos o array correto
                    renderTable(inscritos);
                    renderPagination(inscritos.length);
                } else {
                    throw new Error(json.message || 'Erro ao buscar inscritos');
                }
            } catch (error) {
                const container = document.querySelector('.container');
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger';
                alert.textContent = 'Não foi possível carregar os dados dos inscritos. Tente novamente mais tarde.';
                container.insertBefore(alert, container.firstChild);
            }
        }

        function renderTable(data) {
            const tableBody = document.querySelector('#inscritosTable tbody');
            tableBody.innerHTML = '';

            console.log('Renderizando tabela com dados:', data);

            // Paginação
            const start = (currentPage - 1) * rowsPerPage;
            const paginatedItems = data.slice(start, start + rowsPerPage);
            

            paginatedItems.forEach(item => {
                const tr = document.createElement('tr');

                const statusButton = item.situacao_cadastro == 1 ?
                    `<button class="btn btn-success btn-sm">Ativar</button>` :
                    `<button class="btn btn-secondary btn-sm">Desativar</button>`;
                    console.log(item.situacao_cadastro);
                    console.log("teste",statusButton); 

                tr.innerHTML = `
        <td>${item.id}</td>
        <td>${item.nome}</td>
        <td>${item.cpf}</td>
        <td>${item.email}</td>
        <td>${item.categoria}</td>
        <td>${item.telefone}</td>
        <td>${item.estado}</td>
        <td>${item.como_soube}</td>
        <td>${item.receber_notificacao ? 'Sim' : 'Não'}</td>
        <td>${item.criado_em}</td>
        <td>${statusButton}</td>
    `;

                // Adiciona evento de clique **aqui**, depois que o botão existe
                tr.querySelector('button').addEventListener('click', async () => {
                    const newStatus = item.situacao_cadastro != 1 ? 1 : 0;

                    try {
                        const res = await fetch('../controller/controller_update_inscricao.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: `id=${item.id}&situacao_cadastro=${newStatus}`
                        });
                        const json = await res.json();
                        if (json.success) {
                            item.situacao_cadastro = newStatus; // Atualiza localmente
                            renderTable(inscritos); // Re-renderiza a tabela
                        } else {
                            alert(json.message);
                        }
                    } catch (error) {
                        console.error('Erro ao atualizar situação:', error);
                    }
                });

                tableBody.appendChild(tr);
            });
        }

        // Renderiza paginação
        function renderPagination(totalItems) {
            const pages = Math.ceil(totalItems / rowsPerPage);
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            for (let i = 1; i <= pages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${i===currentPage?'active':''}`;
                li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                li.addEventListener('click', (e) => {
                    e.preventDefault();
                    currentPage = i;
                    renderTable(inscritos);
                    renderPagination(inscritos.length);
                });
                pagination.appendChild(li);
            }
        }

        // Pesquisa
        document.getElementById('searchInput').addEventListener('input', function() {
            const search = this.value.toLowerCase();
            const filtered = inscritos.filter(i =>
                Object.values(i).some(val => String(val).toLowerCase().includes(search))
            );
            currentPage = 1;
            renderTable(filtered);
            renderPagination(filtered.length);
        });

        // Ordenação
        document.querySelectorAll('#inscritosTable th').forEach(th => {
            th.addEventListener('click', () => {
                const col = th.getAttribute('data-column');
                inscritos.sort((a, b) => a[col] > b[col] ? 1 : -1);
                renderTable(inscritos);
            });
        });

        // Exportar CSV
        document.getElementById('exportBtn').addEventListener('click', () => {
            if (inscritos.length === 0) return;
            const headers = Object.keys(inscritos[0]).join(',');
            const rows = inscritos.map(i => Object.values(i).join(',')).join('\n');
            const csv = headers + '\n' + rows;

            const blob = new Blob([csv], {
                type: 'text/csv'
            });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'inscritos.csv';
            link.click();
        });

        // Dashboard (Chart.js)
        document.getElementById('dashboardModal').addEventListener('shown.bs.modal', () => {
            const estados = [...new Set(inscritos.map(i => i.estado))];
            const counts = estados.map(e => inscritos.filter(i => i.estado === e).length);

            const ctx = document.getElementById('estadoChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: estados,
                    datasets: [{
                        data: counts,
                        backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8', '#fd7e14', '#6610f2']
                    }]
                },
                options: {
                    responsive: true
                }
            });
        });

        // Inicializa
        fetchInscritos();
    </script>

</body>

</html>
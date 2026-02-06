<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM | Gestor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-new-request:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    
    <header>
        <nav class="navbar navbar-expand-lg bg-white shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <h1 class="h4 mb-0">
                        <span class="text-danger fw-bold border border-2 border-danger rounded px-2 me-1">SGM</span> 
                        <span class="text-dark">| Gestão Administrativa</span>
                    </h1>
                </a>
                <div class="ms-auto">
                     <a href="#" class="btn btn-sm btn-outline-danger">Chamados</a>
                     <a href="#" class="btn btn-sm btn-outline-danger">Locais</a>
                     <a href="api/logout.php" class="btn btn-sm btn-outline-danger">Sair</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold text-secondary mb-0">Minhas Solicitações</h2>
            </div>
            <a href="#" class="btn btn-danger btn-new-request d-flex align-items-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-plus-lg me-1" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
                </svg>
                Nova Solicitação
            </a>
        </div>
        
        <hr class="mb-4">

        <div class="card border-0 shadow-sm rounded overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-uppercase small fw-bold text-muted">
                            <th scope="col" class="py-3 ps-4">ID</th>
                            <th scope="col" class="py-3">Solicitante</th>
                            <th scope="col" class="py-3">Local</th>
                            <th scope="col" class="py-3">Descrição</th>
                            <th scope="col" class="py-3">Datas</th>
                            <th scope="col" class="py-3 text-center">Status</th>
                            <th scope="col" class="py-3 text-end pe-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 fw-bold text-dark">#1</td>
                            <td class="fw-medium text-dark">Maria Solicitante</td>
                            <td>Bloco Administrativo - Recepção</td>
                            <td class="text-truncate" style="max-width: 200px;">Vazando água na lâmpada....</td>
                            <td>04/02/2026</td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-warning text-dark px-3">Em Execução</span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary fw-semibold px-3">Gerenciar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white py-3 ps-4 border-top-0">
                <div class="d-flex align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center small fw-medium">
                        <div class="rounded-circle bg-dark me-2" style="width: 10px; height: 10px;"></div>
                        <span>Todos</span>
                    </div>
                    <div class="d-flex align-items-center small fw-medium text-primary">
                        <div class="rounded-circle bg-primary me-2" style="width: 10px; height: 10px;"></div>
                        <span>Abertos</span>
                    </div>
                    <div class="d-flex align-items-center small fw-medium text-warning">
                        <div class="rounded-circle bg-warning me-2" style="width: 10px; height: 10px;"></div>
                        <span>Em execução</span>
                    </div>
                    <div class="d-flex align-items-center small fw-medium text-success">
                        <div class="rounded-circle bg-success me-2" style="width: 10px; height: 10px;"></div>
                        <span>Concluídos</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
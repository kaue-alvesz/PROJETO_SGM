<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM | Gestor</title>



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-new-request {
            transition: all 0.3s ease;
        }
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
                    <a href="#" class="btn btn-sm btn-outline-danger">Sair</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">



    <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h5 fw-bold text-secondary mb-0">Minhas Solicitações</h2>
            </div>
           <a href="api/logout.php"class="btn btn-danger btn-new-request d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-plus-lg me-1" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
                </svg>
               
               
                Nova Solicitação
            </a>
        </div>
        <hr class="mt-n2 mb-4">

        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    
                
                
                <tr>
                        <th scope="col" class="py-3 ps-4">ID</th>
                        <th scope="col" class="py-3">Local</th>
                        <th scope="col" class="py-3">Descrição</th>
                        <th scope="col" class="py-3">Datas</th>
                        <th scope="col" class="py-3">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-bold">#1024</td>
                        <td>Bloco Administrativo - Recepção</td>
                        <td>Vazando água na lâmpada....</td>
                        <td>04/02/2026</td>
                        <td>
                            <span class="badge rounded-pill text-bg-warning">Em Andamento</span>
                        </td>
                    </tr>
                    
                    
                    <tr>
                        <td class="ps-4 fw-bold">#1025</td>
                        <td>Refeitório</td>
                        <td>Ar condicionado não gela</td>
                        <td>05/02/2026</td>
                        <td>
                            <span class="badge rounded-pill text-bg-secondary">Aguardando</span>
                        </td>
                   
                   
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
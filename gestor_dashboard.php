<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGM | Gestor</title>




    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <a href="api/logout.php" class="btn btn-sm btn-outline-danger">Sair</a>
                </div>
            </div>
        </nav>
    </header>
  



    <main class="container my-5 p-4 bg-transparent">
        <div class="row g-4 d-flex justify-content-center mb-4">
            <!-- Card 1 -->
            <div class="col-12 col-md-4">
                <div class="card text-bg-primary h-100 shadow-sm border-0">
                    <div class="card-header fw-bold text-center border-bottom border-white border-opacity-25">NOVAS SOLICITAÇÕES</div>
                    <div class="card-body d-flex align-items-center justify-content-center py-4">
                        <h2 class="card-title mb-0 display-4">0</h2>
                    </div>
                </div>
            </div>




            <div class="col-12 col-md-4">
                <div class="card text-bg-warning h-100 shadow-sm text-white border-0">
                    <div class="card-header fw-bold text-center border-bottom border-white border-opacity-25">EM ANDAMENTO</div>
                    <div class="card-body d-flex align-items-center justify-content-center py-4">
                        <h2 class="card-title mb-0 display-4">0</h2>
                    </div>
                </div>
            </div>





            <div class="col-12 col-md-4">
                <div class="card text-bg-danger h-100 shadow-sm border-0">
                    <div class="card-header fw-bold text-center border-bottom border-white border-opacity-25">CRÍTICOS / URGENTES</div>
                    <div class="card-body d-flex align-items-center justify-content-center py-4">
                        <h2 class="card-title mb-0 display-4">0</h2>
                    </div>
                </div>
            </div>
        </div>

      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-5">
            <button type="button" class="btn btn-primary btn-lg px-5 shadow-sm"><i class="bi bi-list-task"></i>Gerenciar Todos os Chamados</button>
            <button type="button" class="btn btn-outline-secondary btn-lg px-5 shadow-sm"><i class="bi bi-geo-alt"></i>Configurar Ambientes</button>
        </div>
    </main>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
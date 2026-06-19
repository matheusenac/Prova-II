<?php
    session_start();
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.html');
        exit;
    }
    if (!empty($_GET['id'])) {
        include("conexao.php");    
        $id_filme = $_GET['id'];
        $sql = "SELECT * FROM filmes WHERE id_filme = :id";   
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id_filme, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $filme = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cineHome - Pagina principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="static/alugar.css">
</head>
<body>
    <header class="main-header">
        <div class="logo">
            cineHome
        </div>
        <div class="nav-actions">
            <p class="session"><?php echo htmlspecialchars($_SESSION['usuario']); ?></p>|
            <a href="logout.php" class="btn-login">SAIR</a>
        </div>
    </header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page">Catalogo de filmes</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#">Meus filmes alugados</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container my-5">
        <form action="aluguel.php" method="POST">
            <a href="painel.php" class="btn btn-sm btn-outline-secondary mb-4">← Voltar para o Catálogo</a>
    
            <div class="row g-5 align-items-center">
                
                <div class="col-12 col-md-5 col-lg-4">
                    <img src="../Prova II/static/<?php echo $filme['caminho_imagem']; ?>" class="poster-detalhe" alt="<?php echo $filme['caminho_imagem']; ?>">
                </div>
    
                <div class="col-12 col-md-7 col-lg-8">
                    <span class="badge bg-secondary mb-2"><?php echo $filme['categoria']; ?></span>
                    
                    <h1 class="fw-bold text-dark display-5 mb-3"><?php echo $filme['titulo']; ?></h1>
                    
    
    
                    <hr class="my-4">
    
                    <div class="d-flex align-items-center gap-4">
                        <div>
                            <small class="text-muted d-block text-uppercase fw-semibold">Preço de Aluguel</small>
                            <span class="fw-bold text-dark display-6">R$<?php echo $filme['preco_locacao'];?></span>
                        </div>
                        <div>
                            <small class="text-muted d-block text-uppercase fw-semibold">Data de entrega</small>
                            <input id="data-agenda" type="date" name="date" class="form-control fw-bold text-dark display-6">
                        </div>
                        <button type="submit" class="btn btn-rent-big px-5 py-3 rounded-pill shadow-sm" name="aluguel">Alugar</button>
                    </div>
                </div>
            </div>
            <input type="hidden" name="id" value="<?php echo $filme['id_filme'] ?>">
        </form>
    </main>
    <script>
        // Pega a data atual
        const hoje = new Date();
        // Calcula 3 dias a partir de hoje
        const maxDate = new Date();
        maxDate.setDate(hoje.getDate() + 2)
        // Formata as datas para o padrão ISO (YYYY-MM-DD)
        const formatoHoje = hoje.toISOString().split('T')[0];
        const formatoMax = maxDate.toISOString().split('T')[0];
        // Aplica os limites ao input
        const inputData = document.getElementById('data-agenda');
        inputData.min = formatoHoje;
        inputData.max = formatoMax;
    </script>
</body>
</html>
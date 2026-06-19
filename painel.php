<?php 
    session_start();
    if (!isset($_SESSION['usuario'])) {
        header('Location: index.html');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cineHome - Pagina principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="static/painel.css">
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
        <div class="row g-4">
            <?php
                include("conexao.php");
                $sql = "SELECT * FROM filmes";
                $filmes = $pdo->query($sql);
                foreach ($filmes as $filme): 
            ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card movie-card h-100">
                        
                        <img src="../Prova II/static/<?php echo $filme['caminho_imagem']; ?>" class="movie-poster" alt="<?php echo $filme['caminho_imagem']; ?>">
                        
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="card-title fw-bold text-dark text-truncate mb-1" title="<?php echo $filme['titulo']; ?>">
                                    <?php echo $filme['titulo']; ?>
                                </h6>
                            </div>
                            
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="fw-bold text-dark fs-5"><?php echo 'R$'.$filme['preco_locacao']; ?></span>
                                <a <a href="alugar.php?id=<?php echo $filme['id_filme']; ?>" class="btn-alugar">Alugar</a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
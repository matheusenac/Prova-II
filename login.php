<?php
require 'conexao.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM clientes WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario'] = $usuario['nome'];
            $_SESSION['id_usuario'] = $usuario['id_cliente'];
            header('Location: painel.php');
            exit;
        } else {
            echo "<div class='alert alert-danger text-center mt-4'>Senha ou usuário incorreto</div>";
        }
    } else {
        echo "<div class='alert alert-danger text-center mt-4'>Senha ou usuário incorreto</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cineHome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="static/login.css">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center flex-grow-1">
    <div class="row w-100 justify-content-center">
      <div class="col-10 col-sm-8 col-md-6 col-lg-4">
        
        <div class="card login-card p-4 shadow-lg">
          
        <div class="logo">
            cineHome
        </div>

          <form method="POST">
            <div class="mb-3">
              <label for="email" class="form-label small fw-semibold text-secondary">E-mail ou Usuário</label>
              <input type="email" class="form-control form-control-lg" id="email" placeholder="seu@email.com" name="email" required >
            </div>

            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label small fw-semibold text-secondary mb-0">Senha</label>
              </div>
              <input type="password" class="form-control form-control-lg" id="password" placeholder="Sua senha" name="senha" required>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 btn-lg mb-3">ENTRAR</button>
          </form>
        </div> </div>
    </div>
  </div>
</body>
</html>
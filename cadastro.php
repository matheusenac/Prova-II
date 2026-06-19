<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $telefone = $_POST['telefone'];
    
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO clientes (nome, email, senha, telefone, data_cadastro) VALUES (:nome, :email, :senha, :telefone, now())";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha_hash);
    $stmt->bindParam(':telefone', $telefone);
    
    if ($stmt->execute()) {
        echo "<div class='alert alert-success text-center mt-4'>Usuário cadastrado com sucesso! <a href='login.php'>Ir para o login</a></div>";
    } else {
        echo "<div class='alert alert-danger text-center mt-4'>Erro ao cadastrar!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cineHome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="static/cadastro.css">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center flex-grow-1 my-5">
    <div class="row w-100 justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-5">
        
        <div class="card register-card p-4 shadow-sm">
          
            <div class="logo">
                cineHome
            </div>
            <form method="POST">
                <div class="mb-3">
                <label for="nome" class="form-label small fw-semibold text-secondary">Nome Completo *</label>
                <input type="text" class="form-control form-control-lg" id="nome" maxlength="100" placeholder="Digite seu nome completo" name="nome" required>
                </div>

                <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">E-mail *</label>
                <input type="email" class="form-control form-control-lg" id="email" maxlength="100" placeholder="seu@email.com" name="email" required>
                </div>

                <div class="mb-3">
                <label for="senha" class="form-label small fw-semibold text-secondary">Senha *</label>
                <input type="password" class="form-control form-control-lg" id="senha" maxlength="255" placeholder="Crie uma senha segura" name="senha" required>
                </div>

                <div class="mb-4">
                <label for="telefone" class="form-label small fw-semibold text-secondary">Telefone <span class="text-muted fw-normal">(Opcional)</span></label>
                <input type="tel" class="form-control form-control-lg" id="telefone" maxlength="20" placeholder="(00) 00000-0000" name="telefone">
                </div>

                <button type="submit" class="btn btn-primary-custom w-100 btn-lg mb-3">CADASTRAR</button>
            </form>
        </div> 
    </div>
    </div>
</div>
</body>
</html>
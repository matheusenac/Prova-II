<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.html');
    exit;
}

require('conexao.php');


if (isset($_POST['aluguel'])) {
    
    $id_cliente = $_SESSION['id_usuario'];
    $id_filme   = $_POST['id'];
    $data_devolicao = $_POST['date'];

    $sql = "INSERT INTO locacoes (id_cliente, id_filme, data_locacao, data_devolucao) 
            VALUES (:id_cliente, :id_filme, NOW(), :data_devolucao)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
    $stmt->bindParam(':id_filme', $id_filme, PDO::PARAM_INT);
    $stmt->bindParam(':data_devolucao', $data_devolicao, PDO::PARAM_STR);
    if ($stmt->execute()) {
        echo "<div style='color: green; font-weight: bold; padding: 10px;'>Locação gravada com sucesso no banco de dados!</div>";
    } else {
        echo "<div style='color: red; font-weight: bold; padding: 10px;'>Erro desconhecido ao salvar a locação.</div>";
    }header('Location: painel.php');
}
?>
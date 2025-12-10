<?php
$servername = "localhost";
$username = "root"; 
$password = "";
$dbname = "o.s";

// Conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['id']);
    $observacoes = trim($_POST['observacoes']);
    $status = trim($_POST['status']);
    $valor = trim($_POST['valor']);
    $motivo_desistencia = "";

    // Se desistiu da venda, captura o motivo
    if ($status === "Desistiu da venda") {
        $motivo_desistencia = trim($_POST['motivo_desistencia']);
    }

    // Atualização completa
    $sql = "
        UPDATE servicos 
        SET observacoes = ?, status = ?, valor = ?, motivo_desistencia = ?
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $observacoes, $status, $valor, $motivo_desistencia, $id);
    $stmt->execute();

    if ($stmt->affected_rows >= 0) {
        echo "Atualização salva com sucesso!";
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

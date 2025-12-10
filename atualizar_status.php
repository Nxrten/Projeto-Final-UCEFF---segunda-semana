<?php
$servername = "localhost";
$username = "root";   // padrão XAMPP
$password = "";       // sem senha
$dbname = "o.s";

// Conecta ao banco
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['id']);
    $status = trim($_POST['status']);

    // Motivo da desistência só é enviado se o status for "Desistiu da venda"
    $motivo_desistencia = "";
    if (isset($_POST['motivo_desistencia']) && $status === "Desistiu da venda") {
        $motivo_desistencia = trim($_POST['motivo_desistencia']);
    }

    // Atualiza status + motivo (se houver)
    $sql = "UPDATE servicos 
            SET status = ?, motivo_desistencia = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $motivo_desistencia, $id);

    if ($stmt->execute()) {
        echo "OK";
    } else {
        echo "Erro: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

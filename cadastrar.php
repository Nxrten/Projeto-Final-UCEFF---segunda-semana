<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "o.s";

// Conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica erro
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// -------------------------------
// Dados do formulário
// -------------------------------
$nome            = $_POST['nome'] ?? '';
$endereco        = $_POST['endereco'] ?? '';
$cidade          = $_POST['cidade'] ?? '';
$cep             = $_POST['cep'] ?? '';
$telefone        = $_POST['telefone'] ?? '';
$cpf_cnpj        = $_POST['cpf_cnpj'] ?? '';

$modelo_cortina  = $_POST['modelo_cortina'] ?? '';
$tamanho         = $_POST['tamanho'] ?? '';
$valor_bruto     = $_POST['valor'] ?? '0';
$informacoes     = $_POST['informacoes'] ?? '';
$data_abertura   = $_POST['data_abertura'] ?? '';
$status          = $_POST['status'] ?? '';

// -------------------------------
// Convertendo valor para número
// -------------------------------
// Remove "R$", pontos e troca vírgula por ponto
$valor = str_replace(['R$', '.', ','], ['', '', '.'], $valor_bruto);

// Garantir número válido
$valor = floatval($valor);

// -------------------------------
// Inserir Cliente
// -------------------------------
$sql_cliente = "
    INSERT INTO Clientes (nome, endereco, cidade, cep, telefone, cpf_cnpj)
    VALUES ('$nome', '$endereco', '$cidade', '$cep', '$telefone', '$cpf_cnpj')
";

$conn->query($sql_cliente);
$cliente_id = $conn->insert_id;

// -------------------------------
// Inserir Serviço
// -------------------------------
$sql_servico = "
    INSERT INTO Servicos (cliente_id, modelo_cortina, tamanho, valor, informacoes, data_abertura, status)
    VALUES ($cliente_id, '$modelo_cortina', '$tamanho', '$valor', '$informacoes', '$data_abertura', '$status')
";

$conn->query($sql_servico);

// Fecha a conexão
$conn->close();

// Redireciona
header("Location: lista_servicos.php");
exit();
?>

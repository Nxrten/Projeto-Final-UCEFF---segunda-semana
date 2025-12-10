<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "o.s";

// Conexão com o banco
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Consulta atualizada dos serviços
$sql = "
    SELECT 
        Servicos.id,
        Clientes.nome,
        Clientes.endereco,
        Clientes.bairro,
        Clientes.cidade,
        Clientes.cep,
        Clientes.telefone,
        Servicos.modelo_cortina,
        Servicos.tamanho,
        Servicos.valor,
        Servicos.informacoes,
        Servicos.data_abertura,
        Servicos.status
    FROM Servicos
    JOIN Clientes ON Servicos.cliente_id = Clientes.id
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Instalações de Cortinas</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body { background-color: #f9f9f9; padding: 20px; }
        h1 { color: #333; }

        /* Cores dos novos status */
        .status-visita select { background-color:#007bff; color:white; }
        .status-orcamento select { background-color:#ffc107; }
        .status-aceito select { background-color:#28a745; color:white; }
        .status-instalacao select { background-color:#17a2b8; color:white; }
        .status-finalizada select { background-color:#6f42c1; color:white; }
        .status-desistiu select { background-color:#dc3545; color:white; }
    </style>
</head>
<body>
<div class="container">

    <h1>Lista de Instalações de Cortinas</h1>

    <table class="table table-bordered table-striped mt-3">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Modelo</th>
                <th>Medidas</th>
                <th>Valor</th>
                <th>Data</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        <?php 
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                // Define cor por status
                switch ($row['status']) {
                    case 'Visita agendada': $class = "status-visita"; break;
                    case 'Orçamento': $class = "status-orcamento"; break;
                    case 'Orçamento aceito': $class = "status-aceito"; break;
                    case 'Instalação': $class = "status-instalacao"; break;
                    case 'Venda finalizada': $class = "status-finalizada"; break;
                    case 'Desistiu da venda': $class = "status-desistiu"; break;
                    default: $class = "";
                }

                $valor_formatado = "R$ " . number_format(floatval(str_replace(",", ".", $row['valor'])), 2, ',', '.');

                echo "
                <tr class='$class' ondblclick='openModal(
                    {$row['id']},
                    \"{$row['nome']}\",
                    \"{$row['endereco']}\",
                    \"{$row['bairro']}\",
                    \"{$row['cidade']}\",
                    \"{$row['cep']}\",
                    \"{$row['telefone']}\",
                    \"{$row['modelo_cortina']}\",
                    \"{$row['tamanho']}\",
                    \"{$row['valor']}\",
                    \"{$row['informacoes']}\",
                    \"{$row['data_abertura']}\"
                )'>
                    <td>{$row['id']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['modelo_cortina']}</td>
                    <td>{$row['tamanho']}</td>
                    <td>$valor_formatado</td>
                    <td>{$row['data_abertura']}</td>

                    <td>
                        <select onchange='updateStatus({$row['id']}, this.value)' class='form-control'>
                            <option value='Visita agendada' " . ($row['status'] == "Visita agendada" ? "selected" : "") . ">Visita agendada</option>
                            <option value='Orçamento' " . ($row['status'] == "Orçamento" ? "selected" : "") . ">Orçamento</option>
                            <option value='Orçamento aceito' " . ($row['status'] == "Orçamento aceito" ? "selected" : "") . ">Orçamento aceito</option>
                            <option value='Instalação' " . ($row['status'] == "Instalação" ? "selected" : "") . ">Instalação</option>
                            <option value='Venda finalizada' " . ($row['status'] == "Venda finalizada" ? "selected" : "") . ">Venda finalizada</option>
                            <option value='Desistiu da venda' " . ($row['status'] == "Desistiu da venda" ? "selected" : "") . ">Desistiu da venda</option>
                        </select>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Nenhuma instalação encontrada.</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-primary">Nova Instalação</a>
</div>

<!-- Modal -->
<div class="modal fade" id="detalhesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title">Detalhes da Instalação</h5>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <p><strong>ID:</strong> <span id="modal-id"></span></p>
                <p><strong>Cliente:</strong> <span id="modal-cliente"></span></p>
                <p><strong>Endereço:</strong> <span id="modal-endereco"></span></p>
                <p><strong>Bairro:</strong> <span id="modal-bairro"></span></p>
                <p><strong>Cidade:</strong> <span id="modal-cidade"></span></p>
                <p><strong>CEP:</strong> <span id="modal-cep"></span></p>
                <p><strong>Telefone:</strong> <span id="modal-telefone"></span></p>
                <hr>
                <p><strong>Modelo:</strong> <span id="modal-modelo"></span></p>
                <p><strong>Tamanho:</strong> <span id="modal-tamanho"></span></p>
                <p><strong>Valor:</strong> <span id="modal-valor"></span></p>
                <p><strong>Informações:</strong></p>
                <p id="modal-info"></p>
                <p><strong>Data:</strong> <span id="modal-data"></span></p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
function updateStatus(id, status) {
    fetch("atualizar_status.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id + "&status=" + encodeURIComponent(status)
    });
}

function openModal(id, cliente, endereco, bairro, cidade, cep, telefone, modelo, tamanho, valor, info, data) {
    document.getElementById("modal-id").innerText = id;
    document.getElementById("modal-cliente").innerText = cliente;
    document.getElementById("modal-endereco").innerText = endereco;
    document.getElementById("modal-bairro").innerText = bairro;
    document.getElementById("modal-cidade").innerText = cidade;
    document.getElementById("modal-cep").innerText = cep;
    document.getElementById("modal-telefone").innerText = telefone;
    document.getElementById("modal-modelo").innerText = modelo;
    document.getElementById("modal-tamanho").innerText = tamanho;
    document.getElementById("modal-valor").innerText = valor;
    document.getElementById("modal-info").innerText = info;
    document.getElementById("modal-data").innerText = data;

    $("#detalhesModal").modal("show");
}
</script>

</body>
</html>

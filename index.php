<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Instalação de Cortina</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f9f9f9;
        }
        h1 { color: #333; }
        h2 { color: #666; margin-top: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="date"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background-color: #218838; }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover { background-color: #0056b3; }

        .navigation { margin-bottom: 20px; }
        .navigation a { margin-right: 20px; }

        #infoModal {
            display: none; /* agora começa fechado */
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        .modal-content {
            background: white;
            width: 500px;
            margin: 100px auto;
            padding: 20px;
            border-radius: 8px;
            position: relative;
        }
    </style>

    <script>
        function formatTelefone(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            } else {
                value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
            }
            input.value = value;
        }

        function formatCPF(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d{3})(\d{3})(\d)/, '$1.$2.$3-$4');
            }
            input.value = value;
        }

        function formatMoney(input) {
            let value = input.value.replace(/\D/g, "");
            value = (value / 100).toFixed(2) + "";
            value = value.replace(".", ",");
            value = "R$ " + value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            input.value = value;
        }

        function openModal() {
            document.getElementById('infoModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('infoModal').style.display = 'none';
        }

        window.onload = openModal;
    </script>

</head>

<body>

    <div id="infoModal">
        <div class="modal-content">
            <h2>Instruções para Preenchimento</h2>
            <p>Preencha corretamente os dados do cliente e da instalação.</p>
            <button onclick="closeModal()">Fechar</button>
        </div>
    </div>

    <h1>Cadastro de Instalação de Cortina</h1>

    <div class="navigation">
        <a href="lista_servicos.php">Ver Instalações</a>
    </div>

    <form action="cadastrar.php" method="POST">

        <h2>Dados do Cliente</h2>

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Endereço:</label>
        <input type="text" name="endereco" required>

        <label>Cidade:</label>
        <input type="text" name="cidade" required>

        <label>CEP:</label>
        <input type="text" name="cep" required>

        <label>Telefone:</label>
        <input type="text" name="telefone" oninput="formatTelefone(this)" required>

        <label>CPF/CNPJ:</label>
        <input type="text" name="cpf_cnpj" oninput="formatCPF(this)" required>

        <h2>Dados da Instalação</h2>

        <label>Modelo da Cortina:</label>
        <input type="text" name="modelo_cortina" required>

        <label>Tamanho:</label>
        <input type="text" name="tamanho" required>

        <label>Valor:</label>
        <input type="text" name="valor" oninput="formatMoney(this)" required>

        <label>Informações:</label>
        <textarea name="informacoes" required></textarea>

        <label>Data Agendada:</label>
        <input type="date" name="data_abertura" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="Visita agendada">Visita agendada</option>
            <option value="Orçamento">Orçamento</option>
            <option value="Orçamento aceito">Orçamento aceito</option>
            <option value="Instalação">Instalação</option>
            <option value="Venda finalizada">Venda finalizada</option>
            <option value="Desistiu da venda">Desistiu da venda</option>
        </select>

        <button type="submit">Cadastrar Instalação</button>

    </form>

</body>
</html>

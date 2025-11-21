<?php
$url_api = 'http://localhost/zoo_manager/api/cuidados.php';

$json_data = @file_get_contents($url_api);

$cuidados = [];
$erro_api = false;

if ($json_data === FALSE) {
    $erro_api = "Erro ao conectar-se à API ou ao banco de dados.";
} else {
    $dados_decodificados = json_decode($json_data, true);
    
    if (json_last_error() === JSON_ERROR_NONE && is_array($dados_decodificados)) {
        $cuidados = $dados_decodificados;
    } else {
        $erro_api = "Erro ao processar dados da API.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Cuidados | Zoo Manager</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <style> 
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #1a73e8;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .acao-btn {
            text-decoration: none;
            padding: 5px 10px;
            margin-right: 5px;
            border-radius: 3px;
            color: white;
        }
        .editar-btn { background-color: #ff9800; }
        .remover-btn { background-color: #f44336; }
    </style>
</head>
<body>
    <div class="container">
        <?php include('navbar.php'); ?>
        <h1> Gestão de Cuidados</h1>
        
        <?php if ($erro_api): ?>
            <p style="color: red; padding: 10px; border: 1px solid red;"><?php echo $erro_api; ?></p>
        <?php endif; ?>

        <a href="form_cuidado.php" class="acao-btn editar-btn"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-square" viewBox="0 0 16 16">
  <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
  <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
</svg> Cadastrar Novo Cuidado</a>
        
        <h2>Lista Completa</h2>
        
        <?php if (!empty($cuidados)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cuidado</th>
                        <th>Frequência</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cuidados as $cuidado): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cuidado['id']); ?></td>
                            <td><?php echo htmlspecialchars($cuidado['nome_cuidado']); ?></td>
                            <td><?php echo htmlspecialchars($cuidado['frequencia']); ?></td>
                            <td><?php echo htmlspecialchars(substr($cuidado['descricao'], 0, 50)) . '...'; ?></td>
                            <td>
                                <a href="form_cuidado.php?id=<?php echo $cuidado['id']; ?>" class="acao-btn editar-btn">Editar <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
</svg></a> 
                                <button onclick="confirmarRemocao(<?php echo $cuidado['id']; ?>)" class="acao-btn remover-btn">Remover <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhum cuidado cadastrado ainda.</p>
        <?php endif; ?>
    </div>
    
    <script>
        function confirmarRemocao(id) {
            if (confirm("Tem certeza que deseja remover o Cuidado de ID " + id + "?")) {
                const url = `../api/cuidados.php?id=${id}`;

                fetch(url, {
                    method: 'DELETE'
                })
                .then(response => {
                    return response.json().then(data => ({ status: response.status, body: data }));
                })
                .then(({ status, body }) => {
                    const mensagem = body.mensagem || body.erro;

                    if (status === 200) {
                        alert("Sucesso: " + mensagem);
                        window.location.reload(); 
                    } else {
                        alert("Erro (" + status + "): " + mensagem);
                    }
                })
                .catch(error => {
                    alert("Erro de conexão: Não foi possível alcançar a API.");
                    console.error('Erro de Fetch:', error);
                });
            }
        }
    </script>
</body>
</html>
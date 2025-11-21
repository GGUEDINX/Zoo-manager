<?php
$id_cuidado = $_GET['id'] ?? null;
$modo_edicao = !empty($id_cuidado);

$api_url = '../api/cuidados.php';
$titulo = $modo_edicao ? ' Editar Cuidado' : ' Cadastro de Cuidado';
$metodo_form = $modo_edicao ? 'PUT' : 'POST';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> | Zoo Manager</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $titulo; ?></h1>
        <p>Preencha os dados do cuidado. Campos marcados com * são obrigatórios.</p>

        <form id="formCuidado" method="POST" action="<?php echo $api_url . ($modo_edicao ? "?id={$id_cuidado}" : ''); ?>">
            
            <label for="nome_cuidado">Nome do Cuidado *</label>
            <input type="text" id="nome_cuidado" name="nome_cuidado" required>

            <label for="frequencia">Frequência *</label>
            <input type="text" id="frequencia" name="frequencia" required placeholder="Ex: Diária, Semanal, Mensal">

            <label for="descricao">Descrição *</label>
            <textarea id="descricao" name="descricao" rows="4" required></textarea>

            <button type="submit"><?php echo $modo_edicao ? 'Salvar Alterações' : 'Cadastrar Cuidado'; ?></button>
           <a href="cuidados.php" class="btn-voltar acao-btn">Voltar para a Lista</a>
        </form>

        <div id="mensagem"></div>
    </div>
    
    <script>
        const modoEdicao = <?php echo $modo_edicao ? 'true' : 'false'; ?>;
        const metodoHttp = '<?php echo $metodo_form; ?>';
        const cuidadoId = <?php echo $modo_edicao ? $id_cuidado : 'null'; ?>;
        
        async function carregarDadosCuidado(id) {
            const response = await fetch(`../api/cuidados.php?id=${id}`);
            const cuidado = await response.json();

            if (response.ok) {
                document.getElementById('nome_cuidado').value = cuidado.nome_cuidado || '';
                document.getElementById('descricao').value = cuidado.descricao || '';
                document.getElementById('frequencia').value = cuidado.frequencia || '';
            } else {
                document.getElementById('mensagem').textContent = 'Erro ao carregar dados: ' + cuidado.erro;
                document.getElementById('mensagem').style.color = 'red';
            }
        }
        
        if (modoEdicao) {
            carregarDadosCuidado(cuidadoId);
        }

        document.getElementById('formCuidado').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const form = e.target;
            const formData = new FormData(form);
            const dados = {};
            
            formData.forEach((value, key) => (dados[key] = value));

            fetch(form.action, {
                method: metodoHttp,
                headers: {
                    'Content-Type': 'application/json',
                    ...(modoEdicao && { 'X-HTTP-METHOD-OVERRIDE': 'PUT' }) 
                },
                body: JSON.stringify(dados)
            })
            .then(response => response.json())
            .then(data => {
                const mensagemDiv = document.getElementById('mensagem');
                mensagemDiv.textContent = data.mensagem || data.erro;
                
                if (data.mensagem) {
                    mensagemDiv.style.color = 'green';
                    if (!modoEdicao) form.reset();
                } else {
                    mensagemDiv.style.color = 'red';
                }
            })
            .catch(error => {
                document.getElementById('mensagem').textContent = 'Erro de conexão: ' + error.message;
                document.getElementById('mensagem').style.color = 'red';
            });
        });
    </script>
</body>
</html>
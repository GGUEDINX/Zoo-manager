<?php
$titulo = "Cadastrar Novo Animal";
$action_method = "POST";
$animal = [
    'id' => null,
    'nome' => '',
    'descricao' => '',
    'data_nascimento' => '',
    'especie' => '',
    'habitat' => '',
    'pais_origem' => ''
];
$is_editing = false;

$id = $_GET['id'] ?? null;
if ($id) {

    $api_url = '../api/animais.php?id=' . urlencode($id);

    try {
        
        require_once '../config/conexao.php'; 
        
        $stmt = $pdo->prepare("SELECT * FROM animais WHERE id = ?");
        $stmt->execute([$id]);
        $dados_animal = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($dados_animal) {
            $animal = $dados_animal;
            $titulo = " Editar Animal: " . htmlspecialchars($animal['nome']);
            $is_editing = true;
        } else {
           
            header("Location: animais.php");
            exit;
        }
    } catch (PDOException $e) {

        echo "Erro de conexão: " . $e->getMessage();
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?> | Zoo Manager</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $titulo; ?></h1>

        <form id="formAnimal" method="POST" 
              data-is-editing="<?php echo $is_editing ? 'true' : 'false'; ?>"
              data-id="<?php echo htmlspecialchars($animal['id']); ?>">

            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($animal['nome']); ?>" required>

            <label for="especie">Espécie *</label>
            <input type="text" id="especie" name="especie" value="<?php echo htmlspecialchars($animal['especie']); ?>" required>
            
            <label for="habitat">Habitat *</label>
            <input type="text" id="habitat" name="habitat" value="<?php echo htmlspecialchars($animal['habitat']); ?>" required>
            
            <label for="data_nascimento">Data de Nascimento</label>
            <input type="date" id="data_nascimento" name="data_nascimento" value="<?php echo htmlspecialchars($animal['data_nascimento']); ?>">

            <label for="pais_origem">País de Origem</label>
            <input type="text" id="pais_origem" name="pais_origem" value="<?php echo htmlspecialchars($animal['pais_origem']); ?>">

            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($animal['descricao']); ?></textarea>

            <button type="submit"><?php echo $is_editing ? 'Salvar Alterações' : 'Cadastrar Animal'; ?></button>
            <a href="animais.php" class="btn-voltar acao-btn">Voltar para a Lista</a>
        </form>

        <div id="mensagem"></div>
    </div>

    <script>
        document.getElementById('formAnimal').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const form = e.target;
            const isEditing = form.dataset.isEditing === 'true';
            const animalId = form.dataset.id;
            
            const formData = new FormData(form);
            const dados = {};

            formData.forEach((value, key) => {
                
                if (key === 'data_nascimento' && value === '') {
                    dados[key] = null;
                } else {
                    dados[key] = value;
                }
            });

            let url = '../api/animais.php';
            let method = 'POST';

            if (isEditing) {
                url = `../api/animais.php?id=${animalId}`;
                method = 'PUT';
            }

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dados)
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(({ status, body }) => {
                const mensagemDiv = document.getElementById('mensagem');
                mensagemDiv.textContent = body.mensagem || body.erro || body.aviso;

                mensagemDiv.style.color = '';
                mensagemDiv.style.borderColor = '';
                mensagemDiv.style.backgroundColor = '';

                if (status >= 200 && status < 300) {
                    
                    mensagemDiv.style.color = 'green';
                    mensagemDiv.style.borderColor = 'var(--accent-color)';
                    mensagemDiv.style.backgroundColor = '#e6ffe6';
                    
                    if (method === 'POST') {
                        form.reset();
                        setTimeout(() => {
                            window.location.href = 'animais.php';
                        }, 2000);
                    }
                } else {
                    mensagemDiv.style.color = 'red';
                    mensagemDiv.style.borderColor = 'var(--danger-color)';
                    mensagemDiv.style.backgroundColor = '#ffe6e6';
                }
            })
            .catch(error => {
                const mensagemDiv = document.getElementById('mensagem');
                mensagemDiv.textContent = 'Erro de conexão com a API: ' + error.message;
                mensagemDiv.style.color = 'red';
                mensagemDiv.style.borderColor = 'var(--danger-color)';
                mensagemDiv.style.backgroundColor = '#ffe6e6';
            });
        });
    </script>
</body>
</html>
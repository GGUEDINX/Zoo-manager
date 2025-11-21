<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, X-HTTP-METHOD-OVERRIDE");

require_once('../config/conexao.php');

$metodo = $_SERVER['REQUEST_METHOD'];

$dados = json_decode(file_get_contents("php://input"), true); 

if ($metodo === 'POST' && isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $metodo = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
}
if ($metodo === 'POST' && isset($_GET['_method'])) {
    $metodo = strtoupper($_GET['_method']);
}


switch ($metodo) {
    
    // =========================================================
    // GET: Listar todos ou buscar um único item (por ID)
    // =========================================================
    case 'GET':
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            
            try {
                $stmt = $pdo->prepare("SELECT * FROM cuidados WHERE id = ?");
                $stmt->execute([$id]);
                $cuidado = $stmt->fetch();
                
                if ($cuidado) {
                    echo json_encode($cuidado);
                } else {
                    http_response_code(404);
                    echo json_encode(["erro" => "Cuidado não encontrado."]);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao buscar cuidado por ID: " . $e->getMessage()]);
            }
        } else {
            
            try {
                $stmt = $pdo->query("SELECT * FROM cuidados ORDER BY nome_cuidado ASC");
                $cuidados = $stmt->fetchAll();
                echo json_encode($cuidados);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao listar os cuidados: " . $e->getMessage()]);
            }
        }
        break;

    // =========================================================
    // POST: Cadastro de um novo cuidado
    // =========================================================
    case 'POST':

        if (empty($dados['nome_cuidado']) || empty($dados['descricao']) || empty($dados['frequencia'])) {
            http_response_code(400);
            echo json_encode(["erro" => "Nome do Cuidado, Descrição e Frequência são obrigatórios."]);
            exit;
        }

        try {
            $sql = "INSERT INTO cuidados (nome_cuidado, descricao, frequencia) 
                    VALUES (:nome_cuidado, :descricao, :frequencia)";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':nome_cuidado' => $dados['nome_cuidado'], 
                ':descricao' => $dados['descricao'],
                ':frequencia' => $dados['frequencia']
            ]);

            http_response_code(201);
            echo json_encode(["mensagem" => "Cuidado cadastrado com sucesso!", "id" => $pdo->lastInsertId()]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao cadastrar o cuidado: " . $e->getMessage()]);
        }
        break;

    // =========================================================
    // PUT: Atualização de um cuidado existente
    // =========================================================
    case 'PUT':
        $id = $_GET['id'] ?? null;

        if (empty($id) || !is_numeric($id) || empty($dados['nome_cuidado']) || empty($dados['descricao']) || empty($dados['frequencia'])) {
            http_response_code(400);
            echo json_encode(["erro" => "ID e campos obrigatórios são necessários para a atualização."]);
            exit;
        }

        try {
            $sql = "UPDATE cuidados SET 
                    nome_cuidado = :nome_cuidado, 
                    descricao = :descricao, 
                    frequencia = :frequencia
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':id' => $id,
                ':nome_cuidado' => $dados['nome_cuidado'], 
                ':descricao' => $dados['descricao'], 
                ':frequencia' => $dados['frequencia']
            ]);

            http_response_code(200);
            echo json_encode(["mensagem" => "Cuidado ID {$id} atualizado com sucesso!"]);

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar o cuidado: " . $e->getMessage()]);
        }
        break;
        
    // =========================================================
    // DELETE: Remoção de um cuidado
    // =========================================================
    case 'DELETE':
        $id = $_GET['id'] ?? null;

        if (empty($id) || !is_numeric($id)) {
            http_response_code(400);
            echo json_encode(["erro" => "ID do cuidado inválido ou ausente."]);
            exit;
        }

        try {
            $sql = "DELETE FROM cuidados WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() > 0) {
                http_response_code(200);
                echo json_encode(["mensagem" => "Cuidado removido com sucesso!"]);
            } else {
                http_response_code(404);
                echo json_encode(["erro" => "Cuidado com ID $id não encontrado."]);
            }

        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao remover o cuidado: " . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["erro" => "Método HTTP {$metodo} não suportado."]);
        break;
}
?>
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/conexao.php'; 

$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    
    // =====================================
    // LISTAR E BUSCAR DADOS (GET)
    // =====================================
    case 'GET':
        $tipo_requisicao = $_GET['tipo'] ?? null;
        $id = $_GET['id'] ?? null;

        if ($tipo_requisicao === 'stats') {
            try {
                $stmt_total = $pdo->query("SELECT COUNT(id) AS total_animais FROM animais");
                $total_animais = $stmt_total->fetch(PDO::FETCH_ASSOC)['total_animais'];
                
                $stmt_especies = $pdo->query("SELECT COUNT(DISTINCT especie) AS total_especies FROM animais");
                $total_especies = $stmt_especies->fetch(PDO::FETCH_ASSOC)['total_especies'];
                
                $stmt_habitat = $pdo->query("SELECT habitat, COUNT(id) AS total FROM animais GROUP BY habitat ORDER BY total DESC");
                $habitat_counts = $stmt_habitat->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode([
                    "total_animais" => (int)$total_animais,
                    "total_especies" => (int)$total_especies,
                    "habitat_counts" => $habitat_counts
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "❌ Erro ao buscar estatísticas: " . $e->getMessage()]);
            }
            break;
        }

        if ($tipo_requisicao === 'habitats') {
            try {
                $stmt = $pdo->query("SELECT DISTINCT habitat FROM animais WHERE habitat IS NOT NULL AND habitat != '' ORDER BY habitat ASC");
                $habitats = $stmt->fetchAll(PDO::FETCH_COLUMN);
                echo json_encode($habitats);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "❌ Erro ao listar habitats: " . $e->getMessage()]);
            }
            break;
        }

        if ($id) {
            $sql = "SELECT * FROM animais WHERE id = ?";
            try {
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id]);
                $animal = $stmt->fetch();
                if ($animal) {
                    echo json_encode($animal);
                } else {
                    http_response_code(404);
                    echo json_encode(["erro" => "❌ Animal não encontrado."]);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "❌ Erro ao buscar animal: " . $e->getMessage()]);
            }
        } else {

            $filtro_habitat = $_GET['habitat'] ?? null;
            $sql = "SELECT * FROM animais";
            $params = [];

            if (!empty($filtro_habitat)) {
                $sql .= " WHERE habitat = ?";
                $params[] = $filtro_habitat;
            }
            
            $sql .= " ORDER BY nome ASC";

            try {
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $animais = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($animais);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "❌ Erro ao listar os animais: " . $e->getMessage()]);
            }
        }
        break;

    // =====================================
    // CADASTRAR (POST)
    // =====================================
    case 'POST':
        $dados = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($dados['nome']) || empty(trim($dados['nome'])) ||
            !isset($dados['especie']) || empty(trim($dados['especie'])) ||
            !isset($dados['habitat']) || empty(trim($dados['habitat']))
        ) {
            http_response_code(400); 
            echo json_encode(["erro" => "Nome, Espécie e Habitat são obrigatórios."]);
            exit;
        }

        $nome = trim($dados['nome']);
        $descricao = $dados['descricao'] ?? null;
        $data_nascimento = $dados['data_nascimento'] ?? null;
        $especie = trim($dados['especie']);
        $habitat = trim($dados['habitat']);
        $pais_origem = $dados['pais_origem'] ?? null;

        if (empty($data_nascimento)) $data_nascimento = null;

        $sql = "INSERT INTO animais (nome, descricao, data_nascimento, especie, habitat, pais_origem) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $descricao, $data_nascimento, $especie, $habitat, $pais_origem]);
            
            $novo_id = $pdo->lastInsertId();
            http_response_code(201); 
            echo json_encode(["mensagem" => "Animal cadastrado com sucesso!", "id" => $novo_id]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao cadastrar animal: " . $e->getMessage()]);
        }
        break;

    // =====================================
    // ATUALIZAR (PUT)
    // =====================================
    case 'PUT':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(["erro" => "ID do animal não fornecido para atualização."]);
            exit;
        }

        $dados = json_decode(file_get_contents("php://input"), true);

        if (!isset($dados['nome']) || empty(trim($dados['nome'])) ||
            !isset($dados['especie']) || empty(trim($dados['especie'])) ||
            !isset($dados['habitat']) || empty(trim($dados['habitat']))
        ) {
            http_response_code(400); 
            echo json_encode(["erro" => "Nome, Espécie e Habitat são obrigatórios."]);
            exit;
        }
        
        $nome = trim($dados['nome']);
        $descricao = $dados['descricao'] ?? null;
        $data_nascimento = $dados['data_nascimento'] ?? null;
        $especie = trim($dados['especie']);
        $habitat = trim($dados['habitat']);
        $pais_origem = $dados['pais_origem'] ?? null;

        if (empty($data_nascimento)) $data_nascimento = null;

        $sql = "UPDATE animais SET nome = ?, descricao = ?, data_nascimento = ?, especie = ?, habitat = ?, pais_origem = ? WHERE id = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $descricao, $data_nascimento, $especie, $habitat, $pais_origem, $id]);
            
            if ($stmt->rowCount() > 0) {
                http_response_code(200); 
                echo json_encode(["mensagem" => "Animal atualizado com sucesso!"]);
            } else {
                http_response_code(200); 
                echo json_encode(["aviso" => "Animal atualizado, mas nenhuma alteração foi detectada."]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao atualizar animal: " . $e->getMessage()]);
        }
        break;

    // =====================================
    // DELETAR (DELETE)
    // =====================================
    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(["erro" => "ID do animal não fornecido para exclusão."]);
            exit;
        }

        $sql = "DELETE FROM animais WHERE id = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                http_response_code(200); 
                echo json_encode(["mensagem" => "Animal excluído com sucesso!"]);
            } else {
                http_response_code(404);
                echo json_encode(["erro" => "Animal não encontrado."]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao excluir animal: " . $e->getMessage()]);
        }
        break;

    // =====================================
    // MÉTODO NÃO SUPORTADO
    // =====================================
    default:
        http_response_code(405); 
        echo json_encode(["erro" => "Método HTTP não suportado."]);
        break;
}
?>
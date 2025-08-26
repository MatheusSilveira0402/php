<?php
require __DIR__ . '/../config/db.php'; 
header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Método não permitido']);
        exit;
    }

    $id = $_POST['id'] ?? null;
    $situacao = $_POST['situacao_cadastro'] ?? null;

    if ($id === null || $situacao === null) {
        echo json_encode(['success' => false, 'message' => 'ID ou situação não informados']);
        exit;
    }

    $id = intval($id);
    $situacao = intval($situacao);

    $sql = "UPDATE inscricao SET situacao_cadastro = :situacao WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':situacao' => $situacao,
        ':id' => $id
    ]);

    if ($ok) {
        echo json_encode(['success' => true, 'message' => 'Situação atualizada com sucesso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao atualizar situação']);
    }

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

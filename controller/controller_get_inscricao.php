<?php
require '../config/db.php';
header('Content-Type: application/json');

try {
    // Receber parâmetros opcionais
    $search = $_GET['search'] ?? '';
    $sortColumn = $_GET['sortColumn'] ?? 'id';
    $sortOrder = strtoupper($_GET['sortOrder'] ?? 'ASC');
    $page = intval($_GET['page'] ?? 1);
    $rowsPerPage = intval($_GET['rowsPerPage'] ?? 10);
    $offset = ($page - 1) * $rowsPerPage;

    // Colunas válidas para ordenação
    $validColumns = ['id', 'nome', 'cpf', 'email', 'categoria', 'telefone', 'estado', 'como_soube', 'receber_notificacao', 'criado_em', 'situacao_cadastro'];
    if (!in_array($sortColumn, $validColumns)) $sortColumn = 'id';
    if (!in_array($sortOrder, ['ASC', 'DESC'])) $sortOrder = 'ASC';

    // Query base
    $sql = "SELECT id,nome,cpf,email,categoria,telefone,estado,como_soube,receber_notificacao,criado_em, situacao_cadastro
        FROM inscricao
        WHERE nome LIKE :search OR cpf LIKE :search OR email LIKE :search OR categoria LIKE :search OR estado LIKE :search
        ORDER BY $sortColumn $sortOrder
        LIMIT :rowsPerPage OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(':rowsPerPage', $rowsPerPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $inscritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Contar total para paginação
    $countSql = "SELECT COUNT(*) FROM inscricao WHERE nome LIKE :search OR cpf LIKE :search OR email LIKE :search OR categoria LIKE :search OR estado LIKE :search";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute([':search' => "%$search%"]);
    $total = $countStmt->fetchColumn();

    echo json_encode([
        'success' => true,
        'data' => $inscritos,
        'total' => $total
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar inscritos: ' . $e->getMessage()
    ]);
}

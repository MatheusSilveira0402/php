<?php
require '../config/db.php';
header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'message' => 'Método não permitido.'
        ]);
        return;
    }

    $nome = $_POST['fname'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $estado = $_POST['uf'] ?? '';
    $como_soube = $_POST['ficou_sabendo'] ?? '';
    $cidade = $_POST['city'] ?? '';
    $receber_notificacao = isset($_POST['notificacao']) ? 1 : 0;
    $situacao_cadastro = 1;
    $criado_em = date('Y-m-d H:i:s');

    // Verificar se CPF ou e-mail já existe
    $checkSql = "SELECT COUNT(*) FROM inscricao WHERE cpf = :cpf OR email = :email";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([':cpf' => $cpf, ':email' => $email]);
    $exists = $checkStmt->fetchColumn();

    if ($exists) {
        echo json_encode([
            'success' => false,
            'message' => '⚠️ CPF ou e-mail já cadastrado no sistema.'
        ]);
        return;
    }

    $sql = "INSERT INTO inscricao 
        (nome, cpf, email, categoria, telefone, estado, como_soube, receber_notificacao, cidade, situacao_cadastro, criado_em)
        VALUES
        (:nome, :cpf, :email, :categoria, :telefone, :estado, :como_soube, :receber_notificacao, :cidade, :situacao_cadastro, :criado_em)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $nome,
        ':cpf' => $cpf,
        ':email' => $email,
        ':categoria' => $categoria,
        ':telefone' => $telefone,
        ':estado' => $estado,
        ':como_soube' => $como_soube,
        ':receber_notificacao' => $receber_notificacao,
        ':cidade' => $cidade,
        ':situacao_cadastro' => $situacao_cadastro,
        ':criado_em' => $criado_em
    ]);

    echo json_encode([
        'success' => true,
        'message' => '✅ Inscrição salva com sucesso!'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => '❌ Erro ao salvar inscrição: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '❌ Erro inesperado: ' . $e->getMessage()
    ]);
}

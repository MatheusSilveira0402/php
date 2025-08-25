<?php
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebendo os dados do formulário
    $nome = $_POST['fname'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $estado = $_POST['uf'] ?? '';
    $como_soube = $_POST['ficou_sabendo'] ?? '';
    $cidade = $_POST['city'] ?? '';
    $receber_notificacao = isset($_POST['notificacao']) ? 1 : 0;
    $situacao_cadastro = 1; // padrão como ativo
    $criado_em = date('Y-m-d H:i:s');

    // Preparando a query
    $sql = "INSERT INTO inscricao 
        (nome, cpf, email, categoria, telefone, estado, como_soube, receber_notificacao, cidade, situacao_cadastro, criado_em)
        VALUES
        (:nome, :cpf, :email, :categoria, :telefone, :estado, :como_soube, :receber_notificacao, :cidade, :situacao_cadastro, :criado_em)";

    $stmt = $pdo->prepare($sql);

    try {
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
        echo "Inscrição salva com sucesso!";
    } catch (PDOException $e) {
        echo "Erro ao salvar inscrição: " . $e->getMessage();
    }
}
?>

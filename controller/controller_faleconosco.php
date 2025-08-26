<?php 
// controller/controller_faleconosco.php
require '../vendor/autoload.php'; // PHPMailer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

try {
    // Receber dados do POST
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $motivacao = $_POST['moticacao'] ?? '';
    $assunto = $_POST['assunto'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';

    // Validação básica
    if(empty($nome) || empty($email) || empty($assunto) || empty($mensagem)) {
        throw new Exception("Por favor, preencha todos os campos obrigatórios.");
    }

    $mail = new PHPMailer(true);

    // Configuração do servidor SMTP (exemplo com Gmail)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'testematheuscrfmais@gmail.com'; // seu e-mail
    $mail->Password = 'xpqu mqiq wlmw uhni'; // senha ou app password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Remetente e destinatário
    $mail->setFrom($email, $nome); // remetente = usuário do formulário
    $mail->addAddress('testematheuscrfmais@gmail.com', 'Suporte'); // destinatário fixo

    // Conteúdo do email
    $mail->isHTML(true);
    $mail->Subject = $assunto . " - " . $motivacao;
    $mail->Body = "
        <p><strong>Nome:</strong> {$nome}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Motivação:</strong> {$motivacao}</p>
        <p><strong>Assunto:</strong> {$assunto}</p>
        <p><strong>Mensagem:</strong><br>{$mensagem}</p>
    ";

    $mail->send();

    echo json_encode(['success' => true, 'message' => 'Mensagem enviada com sucesso!']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao enviar a mensagem: ' . $e->getMessage()]);
}
?>
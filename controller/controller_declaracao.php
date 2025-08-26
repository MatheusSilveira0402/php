<?php
ob_start(); // Inicia buffer para evitar qualquer output antes do JSON
require '../config/db.php';
require '../vendor/autoload.php';
header('Content-Type: application/json');

try {
    // Recebe o CPF enviado via POST
    $cpf = $_POST['cpf'] ?? '';

    if (!$cpf) {
        echo json_encode([
            'success' => false,
            'message' => 'CPF não informado.'
        ]);
        exit;
    }

    // Remove máscara, caso exista
    $cpfLimpo = preg_replace('/\D/', '', $cpf);

    // Verificar se CPF existe
    $checkSql = "SELECT * FROM inscricao WHERE cpf = :cpf";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([':cpf' => $cpfLimpo]);
    $inscricao = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$inscricao) {
        echo json_encode([
            'success' => false,
            'message' => 'CPF não encontrado.'
        ]);
        exit;
    }

    // Gerar PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->MultiCell(0, 8, iconv('UTF-8', 'ISO-8859-1', "Declaramos que {$inscricao['nome']} está inscrito(a) no evento.\n\nCPF: {$inscricao['cpf']}\nData: " . date('d/m/Y') . "\n\nAssinatura: Matheus Silveira Sergio"));

    // Captura o PDF como string
    $pdfContent = $pdf->Output('S'); // S = return as string

    // Retornar em Base64 para JS
    echo json_encode([
        'success' => true,
        'filename' => "Declaracao_{$cpfLimpo}.pdf",
        'pdf_base64' => base64_encode($pdfContent)
    ]);
    exit;
} catch (PDOException $e) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => '❌ Erro ao emitir declaração: ' . $e->getMessage()
    ]);
    exit;
} catch (Exception $e) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => '❌ Erro inesperado: ' . $e->getMessage()
    ]);
    exit;
}

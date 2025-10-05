<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Caminho para o autoload do Composer

$mail = new PHPMailer(true);

try {
    // Configurações do servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; // ou smtp.kinghost.net.br, etc
    $mail->SMTPAuth   = true;
    $mail->Username   = 'seuemail@gmail.com'; // Seu e-mail
    $mail->Password   = 'suasenhaouaplicativo'; // Senha do app, não a senha normal
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Remetente e destinatário
    $mail->setFrom('seuemail@gmail.com', 'Seu Nome ou Site');
    $mail->addAddress('acsservice@hotmail.com', 'ACS');

    // Conteúdo do e-mail
    $mail->isHTML(true);
    $mail->Subject = 'Nova mensagem do site';
    $mail->Body    = '
        <h2>Nova mensagem recebida:</h2>
        <p><strong>Nome:</strong> ' . $_POST['name'] . '</p>
        <p><strong>E-mail:</strong> ' . $_POST['email'] . '</p>
        <p><strong>Telefone:</strong> ' . $_POST['phone'] . '</p>
        <p><strong>Empresa:</strong> ' . $_POST['company'] . '</p>
        <p><strong>Serviço:</strong> ' . $_POST['service'] . '</p>
        <p><strong>Mensagem:</strong><br>' . nl2br($_POST['message']) . '</p>
    ';

    $mail->send();
    echo json_encode(['success' => true, 'message' => 'E-mail enviado com sucesso.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => "Erro: {$mail->ErrorInfo}"]);
}
?>

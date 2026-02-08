<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendRejectionEmail($recipientEmail, $recipientName) {
    $mail = new PHPMailer(true);

    try {
        // Konfigurasi SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ameliarmd1215@gmail.com';
        $mail->Password = 'uqtj gqdl afmy vphb';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Pengaturan penerima
        $mail->setFrom('ameliarmd1215@gmail.com', 'Kampung Belang');
        $mail->addAddress($recipientEmail, $recipientName);

        // Konten email
        $mail->isHTML(true);
        $mail->Subject = 'Penolakan Reservasi';
        $mail->Body    = getEmailBody($recipientName);

        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

function getEmailBody($recipientName) {
    return '
    <html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f4f4f4;
            }
            .email-container {
                max-width: 600px;
                margin: 0 auto;
                background-color: #ffffff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
            .email-header, .email-footer {
                text-align: center;
                background-color: #007bff;
                color: #ffffff;
                padding: 10px 0;
                border-radius: 8px 8px 0 0;
            }
            .email-footer {
                border-radius: 0 0 8px 8px;
            }
            .email-body {
                padding: 20px;
                text-align: left;
                color: #333333;
            }
            .email-body h1 {
                color: #007bff;
            }
            .email-body p {
                line-height: 1.6;
            }
            .email-body a {
                color: #007bff;
                text-decoration: none;
            }
            .email-body a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h1>Kampung Belang Cafe & Resto</h1>
            </div>
            <div class="email-body">
                <h1>Penolakan Reservasi</h1>
                <p>Dear ' . $recipientName . ',</p>
                <p>Mohon maaf, bukti transfer yang Anda kirimkan tidak valid atau uang yang ditransfer tidak masuk. Silakan hubungi admin melalui <a href="https://wa.me/6287777242389">WhatsApp</a> untuk informasi lebih lanjut.</p>
                <p>Terima kasih.</p>
            </div>
            <div class="email-footer">
                <p>&copy; 2024 Kampung Belang. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>';
}
?>

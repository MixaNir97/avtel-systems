<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

header('Content-Type: text/plain; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    die("Method not allowed.");
}

function loadEnv($path) {
    if (!file_exists($path)) {
        http_response_code(500);
        die("E-Mail-Dienst momentan nicht verfügbar.");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        // пропускаем комментарии
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // разбиваем KEY=VALUE
        if (strpos($line, '=') !== false) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            $_ENV[$key] = $value;
        }
    }
}

loadEnv(__DIR__ . '/.env');

$host   = $_ENV['SMTP_HOST'] ?? '';
$port   = $_ENV['SMTP_PORT'] ?? '';
$user   = $_ENV['SMTP_USER'] ?? '';
$pass   = $_ENV['SMTP_PASS'] ?? '';
$secure = $_ENV['SMTP_SECURE'] ?? '';
$mailTo = $_ENV['MAIL_TO'] ?? '';

if (!$host || !$port || !$user || !$pass || !$secure || !$mailTo) {
    http_response_code(500);
    die("E-Mail-Dienst momentan nicht verfügbar.");
}

$mail = new PHPMailer(true);
try {
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';
    // SMTP
    $mail->isSMTP();
    $mail->Host = $_ENV['SMTP_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $_ENV['SMTP_USER'];
    $mail->Password = $_ENV['SMTP_PASS'];
    $mail->SMTPSecure = $_ENV['SMTP_SECURE'];
    $mail->Port = (int)$_ENV['SMTP_PORT'];

    $mail->setFrom($_ENV['SMTP_USER'], 'Website');
    $mail->addAddress($_ENV['MAIL_TO']);

    foreach ($_POST as $value) {
        if (!is_string($value)) {
            http_response_code(400);
            die("Ungültige Eingabe.");
        }
    }

    $name = trim($_POST['name'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        http_response_code(400);
        die("Bitte geben Sie Name, eine gültige E-Mail-Adresse und eine Nachricht an.");
    }

    $mail->addReplyTo($email, $name);

    $mail->Subject = "Neue Anfrage von $name";

    $mail->Body =
        "Name: $name\n" .
        "Firma: $company\n" .
        "Email: $email\n" .
        "Telefon: $phone\n" .
        "Standort: $location\n\n" .
        "Gewünschte Leistung: $service\n\n" .
        "Nachricht:\n$message";

    $mail->send();

    echo "E-Mail gesendet!";
} catch (Exception $e) {
    error_log('Contact email failed: ' . $mail->ErrorInfo);
    http_response_code(500);
    echo "Anfrage konnte nicht gesendet werden.";
}
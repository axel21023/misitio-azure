<?php
require 'conexion.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();

function setToast($mensaje) {
    $_SESSION['toast'] = $mensaje;
}

// Guardar nuevo registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($nombre !== '' && $correo !== '' && $telefono !== '') {
        $stmt = $conn->prepare("INSERT INTO registros (nombre, correo, telefono) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $telefono);
        if ($stmt->execute()) {
            setToast("Registro guardado en la Base de Datos.");
        } else {
            setToast("Error al guardar el registro.");
        }
        $stmt->close();
    }
    header("Location: index.php");
    exit;
}

// Editar registro existente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'editar') {
    $id       = (int) ($_POST['id'] ?? 0);
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($id > 0 && $nombre !== '' && $correo !== '' && $telefono !== '') {
        $stmt = $conn->prepare("UPDATE registros SET nombre = ?, correo = ?, telefono = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nombre, $correo, $telefono, $id);
        if ($stmt->execute()) {
            setToast("Registro actualizado en la Base de Datos.");
        }
        $stmt->close();
    }
    header("Location: index.php");
    exit;
}

// Eliminar registro
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM registros WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            setToast("Registro eliminado de la Base de Datos.");
        }
        $stmt->close();
    }
    header("Location: index.php");
    exit;
}

// Enviar correo con PHPMailer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'enviar_correo') {
    $destino  = trim($_POST['correo_destino'] ?? '');
    $asunto   = trim($_POST['asunto'] ?? 'Información de Plataforma');
    $mensaje  = trim($_POST['mensaje'] ?? '');

    $smtpHost = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
    $smtpUser = getenv('SMTP_USER') ?: '';
    $smtpPass = getenv('SMTP_PASS') ?: '';
    $smtpPort = (int) (getenv('SMTP_PORT') ?: 587);
    $fromName = getenv('SMTP_FROM_NAME') ?: 'Plataforma de Registro';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = gethostbyname($smtpHost);
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtpUser;
        $mail->Password   = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $smtpPort;
        $mail->Timeout    = 10;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($smtpUser, $fromName);
        $mail->addAddress($destino);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = nl2br(htmlspecialchars($mensaje));

        $mail->send();
        setToast("Correo enviado correctamente a " . htmlspecialchars($destino));
    } catch (Exception $e) {
        setToast("Error al enviar correo: " . $mail->ErrorInfo);
    }
    header("Location: index.php");
    exit;
}
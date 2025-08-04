<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        'solicitante'      => $_POST['solicitante'] ?? '',
        //'id_usuario'       => '12345',
        'proyecto'         => $_POST['proyecto'] ?? '',
        'area'             => $_POST['area'] ?? '',
        'tipo'             => $_POST['tipo'] ?? '',
        'recurso'          => $_POST['recurso'] ?? '',
        'socio_nego'       => $_POST['socio'] ?? '',
        'numero_doc'       => $_POST['nro_ruc_dni'] ?? '',
        'comprobante'      => $_POST['comprobante'] ?? '',
        'moneda'           => $_POST['moneda'] ?? '',
        'monto_cotizado'   => $_POST['monto_cotizado'] ?? '',
        'monto_pagar'      => $_POST['monto_pagar'] ?? '',
        'auth'             => $_POST['auth'] ?? '',
        'link_bitrix'      => $_POST['link_bitrix'] ?? '',
    ];

    $postFields = http_build_query($data);

    $url = 'https://script.google.com/macros/s/AKfycbykbs-GqVTalTU9WJsKlm35_lPXFOe90IQD79ujlU8cygW1cNJHVTZK8yLLWrRicg/exec';

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    // necesario
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    // opcional
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/local/forms/log/bitrix_log.txt';
    $timestamp = date('[Y-m-d H:i:s] ');

    // Si hubo error de cURL
    if ($error) {
        file_put_contents($logFile, $timestamp . "❌ Error cURL: $error" . PHP_EOL, FILE_APPEND);
        header("Location: form1.php?status=error&msg=" . urlencode("Error al enviar datos: $error"));
        exit;
    }

    // Si hubo respuesta, procesar JSON
    $responseData = json_decode($response, true);
    $logs = $responseData['logs'] ?? [];
    $success = $responseData['success'] ?? false;
    $message = $responseData['message'] ?? '';

    // Registrar logs devueltos desde Apps Script
    if ($logs) {
        file_put_contents($logFile, $timestamp . implode(PHP_EOL . $timestamp, $logs) . PHP_EOL, FILE_APPEND);
    } else {
        file_put_contents($logFile, $timestamp . "⚠️ No se recibieron logs desde Apps Script." . PHP_EOL, FILE_APPEND);
    }

    // Redirigir según resultado
    if ($success) {
        header("Location: form1.php?status=ok&msg=" . urlencode("Datos enviados correctamente."));
    } else {
        header("Location: form1.php?status=error&msg=" . urlencode("Fallo: " . $message));
    }
    exit;
}
?>

<?php
header('Content-Type: application/json');

// Obtener datos del GET
$tipo = $_GET['tipo'] ?? '';
$numero = $_GET['numero'] ?? '';

if (!in_array($tipo, ['DNI', 'RUC']) || !$numero) {
    http_response_code(400);
    echo json_encode(['error' => 'Parámetros inválidos']);
    exit;
}

// URL y token
$apiUrl = "https://apiperu.net/api/" . strtolower($tipo) . "/$numero";
$token = "N3Y2eYUh8rnjo9CtFD5i3if1jnce1QFKF19JoaRWAn8US064bA"; // ⚠️ Reemplaza con tu token real

// Preparar cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Devolver resultado
if ($httpCode === 200) {
    echo $response;
} else {
    http_response_code($httpCode);
    echo json_encode(['error' => 'No se pudo consultar']);
}
    
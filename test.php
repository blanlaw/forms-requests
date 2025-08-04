
<?php

$start = microtime(true); // ⏱️ Marca de tiempo al inicio

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://script.google.com/macros/s/AKfycbyYFCxasII7SAeVSLA_yeBwgBJiPMk_bK6N8y_AIhKNu6OSfFEs8goua3HbC3KK4Lk/exec?orden=CPRO-3661',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
));

$response = curl_exec($curl);
$end = microtime(true);

$info = curl_getinfo($curl);
curl_close($curl);

// 🔎 Tiempos detallados
$tiempoClienteTotal = round($end - $start, 3); // Todo el ciclo en tu servidor
$tiempoConexion = round($info['connect_time'], 3); // Hasta que se establece la conexión TCP
$tiempoRespuestaServidor = round($info['starttransfer_time'], 3); // Desde inicio hasta 1er byte recibido
$tiempoCurlTotal = round($info['total_time'], 3); // Lo que cURL midió como tiempo completo

echo "🟢 Tiempo total (Bitrix PHP): {$tiempoClienteTotal} seg\n";
echo "📤 Tiempo de envío hasta conexión (Bitrix ➡️ Google): {$tiempoConexion} seg\n";
echo "📥 Tiempo de espera por respuesta (Google Apps Script): {$tiempoRespuestaServidor} seg\n";
echo "🔁 Tiempo total transacción (según cURL): {$tiempoCurlTotal} seg\n";
echo "📦 Respuesta:\n$response";

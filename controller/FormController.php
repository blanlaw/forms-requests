<?php
namespace Local\Forms;

require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
require_once __DIR__ . '/../model/FormModel.php';
use \Bitrix\Main\Mail\Event;
class FormController
    // Controller para manejar las solicitudes de formularios                   
{
    public function handle()
    {
        $form = $_GET['form'] ?? '1';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = (new FormModel($_POST))->guardar();

            $logFile = $_SERVER["DOCUMENT_ROOT"] . "/local/implements/forms2/log/log_envio_correo.txt";

            if ($result['ok']) {
                \Bitrix\Main\Loader::includeModule('main');

                file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "]  Datos guardados correctamente, enviando correo...\n", FILE_APPEND);

                $sendResult = Event::sendImmediate([
                    "EVENT_NAME" => "FORMULARIO_SOLICITUD",
                    "LID" => "s1",
                    "C_FIELDS" => [
                        // "EMAIL" => "ivan.ram.gui@gmail.com",
                        "USER_ID" => 53124,
                        "MONTO_PAGAR" => $_POST["monto_pagar"],
                        "AUTORIZA" => $_POST["auth"],
                        "RECURSOS" => json_encode($_POST["RECURSO"], JSON_PRETTY_PRINT),
                    ],
                ]);

                /*  \CModule::IncludeModule("main");

                   $sendResult = \CEvent::Send(
                       "FORMULARIO_SOLICITUD", // EVENT_NAME
                       "s1",                    // SITE_ID (debe coincidir con el sitio donde está la plantilla)
                       [
                         //  "EMAIL" => "ivan.ram.gui@gmail.com",
                           "USER_ID" => 53124,
                           "MONTO_PAGAR" => $_POST["monto_pagar"],
                           "AUTORIZA" => $_POST["auth"],
                           "RECURSOS" => json_encode($_POST["RECURSO"], JSON_PRETTY_PRINT),
                       ]
                   );*/

                if (is_array($sendResult)) {
                    // Resultado de sendImmediate()
                    ob_start();
                    var_dump($sendResult);
                    $dump = ob_get_clean();
                    file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "] Resultado de sendImmediate (array):\n$dump\n", FILE_APPEND);

                    if (isset($sendResult[0]) && is_object($sendResult[0]) && method_exists($sendResult[0], 'isSuccess')) {
                        if ($sendResult[0]->isSuccess()) {
                            file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "]  Email enviado correctamente.\n", FILE_APPEND);
                        } else {
                            $errors = $sendResult[0]->getErrors();
                            $msg = implode(", ", array_map(fn($e) => $e->getMessage(), $errors));
                            file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "]  Error en sendImmediate: $msg\n", FILE_APPEND);
                        }
                    }

                } elseif (is_int($sendResult)) {
                    // Resultado típico de CEvent::Send (devuelve el ID del evento)
                    file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "]  Evento registrado con ID $sendResult (verifica si fue procesado por el agente).\n", FILE_APPEND);
                } else {
                    // Algo inesperado
                    ob_start();
                    var_dump($sendResult);
                    $dump = ob_get_clean();
                    file_put_contents($logFile, "[" . date("Y-m-d H:i:s") . "]  Resultado inesperado:\n$dump\n", FILE_APPEND);
                }

                LocalRedirect("/local/implements/forms2/index.php?success=1");
                exit;

            } else {
                // Error al guardar datos
                file_put_contents(
                    $logFile,
                    "[" . date("Y-m-d H:i:s") . "]  Error al guardar formulario: " . $result['error'] . "\n",
                    FILE_APPEND
                );

                echo "<p style='color:red;'>Error: " . htmlspecialchars($result['error']) . "</p>";
            }



        }

        // Define esta variable ANTES del include
        $usuario = FormModel::getUsuarioActual();

        switch ($form) {
            case '2':
                include __DIR__ . '/../view/form2.php';
                break;
            case 'detalle':
                $solicitudId = $_GET['id'] ?? null;

                if ($solicitudId) {
                    include __DIR__ . '/../view/detalleSolicitud.php'; // vista individual
                } else {
                    include __DIR__ . '/../view/tableUserRegister.php'; // vista general
                }
                break;

            case '1':
            default:
                include __DIR__ . '/../view/form1.php';
                break;
        }
    }

}

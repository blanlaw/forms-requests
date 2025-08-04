<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
require_once $_SERVER["DOCUMENT_ROOT"] . "/local/implements/forms2/model/FormModel.php";

use Local\Forms\FormModel;

if (isset($_GET['ajax']) && $_GET['ajax'] === 'recursos' && isset($_GET['solicitud_id'])) {
    $solicitudId = (int) $_GET['solicitud_id'];

    $model = new FormModel([]);
    $recursos = $model->buscarRecursoparaUser($solicitudId);

    header('Content-Type: application/json');
    echo json_encode($recursos);

}

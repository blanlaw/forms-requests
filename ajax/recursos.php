<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
require_once $_SERVER["DOCUMENT_ROOT"] . "/local/implements/forms2/model/FormModel.php";

use Local\Forms\FormModel;

$model = new FormModel([]);
$recursos = $model->buscarRecurso();
header('Content-Type: application/json');
echo json_encode($recursos);

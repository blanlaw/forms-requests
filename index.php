<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
require_once __DIR__ . "/controller/FormController.php";

$controller = new \Local\Forms\FormController();
$controller->handle();


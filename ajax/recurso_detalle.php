<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;

header('Content-Type: application/json');

if (!isset($_GET['ajax']) || $_GET['ajax'] !== 'recursos' || !isset($_GET['solicitud_id'])) {
    echo json_encode(['error' => 'Parámetros inválidos']);
    exit;
}

$solicitudId = (int) $_GET['solicitud_id'];

if ($solicitudId <= 0) {
    echo json_encode(['error' => 'ID de solicitud inválido']);
    exit;
}

if (!Loader::includeModule('iblock')) {
    echo json_encode(['error' => 'No se pudo cargar el módulo iblock']);
    exit;
}

// Consultar recursos de la solicitud en el IBlock (ajusta el ID del IBlock y propiedades si es necesario)
$iblockId = 141; // cambia esto si es otro IBlock

$resultados = [];

$res = CIBlockElement::GetList(
    ['ID' => 'ASC'],
    ['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y', 'ID' => $solicitudId],
    false,
    false,
    [
        'ID',
        'NAME',
        'PROPERTY_ETAPA_DE_PROYECTO',
        'PROPERTY_SUB_ETAPA',
        'PROPERTY_PROYECTO_S10',
        'PROPERTY_APROBADOR',
        'PROPERTY_USUARIO_SOLICITANTE',
        'PROPERTY_RECURSO',
        'PROPERTY_TIPO_ORDEN',
        'PROPERTY_EMPRESA_SOLICITANTE',
        'PROPERTY_ID_SOLICITANTE',
        'PROPERTY_ESTADO',
        'PROPERTY_AREA',
    ]
);

while ($item = $res->GetNext()) {
    $resultados[] = [
        'id' => $item['ID'],
        'nombre_recurso' => $item['NAME'],
        'etapa' => $item['PROPERTY_ETAPA_DE_PROYECTO_VALUE'],
        'area' => $item['PROPERTY_AREA_VALUE'] ?? '',
        'sub_etapa' => $item['PROPERTY_SUB_ETAPA_VALUE'],
        'proyecto_s10' => $item['PROPERTY_PROYECTO_S10_VALUE'],
        'aprobador' => $item['PROPERTY_APROBADOR_VALUE'],
        'usuario_solicitante' => $item['PROPERTY_USUARIO_SOLICITANTE_VALUE'],
        'recurso' => $item['PROPERTY_RECURSO_VALUE'],
        'tipo_orden' => $item['PROPERTY_TIPO_ORDEN_VALUE'],
        'empresa_solicitante' => $item['PROPERTY_EMPRESA_SOLICITANTE_VALUE'],
        'id_solicitante' => $item['PROPERTY_ID_SOLICITANTE_VALUE'],
        'estado' => $item['PROPERTY_ESTADO_VALUE'],
    ];
}

echo json_encode($resultados);

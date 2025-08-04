<?php
namespace Local\Forms;

use Bitrix\Main\Loader;
use CIBlockElement;

use Bitrix\Main\Data\Cache;
use Bitrix\Iblock\Elements\ElementRecursoTable;
class FormModel
{
    private $data;

    public function __construct($post)
    {
        $this->data = $post;
    }
    public static function getUsuarioActual()
    {
        $user = \Bitrix\Main\Engine\CurrentUser::get();
        return [
            'id' => $user->getId(),
            'nombre' => $user->getFullName() ?: $user->getLogin()
        ];
    }
    // ids a  usar 139, 140, 141
    public function guardar()
    {
        \Bitrix\Main\Loader::includeModule('iblock');

        $element = new \CIBlockElement;

        $fields = [
            "IBLOCK_ID" => 141,
            "NAME" => $this->data['recurso'] ?? 'Solicitud sin nombre',
            "ACTIVE" => "Y",
            "PROPERTY_VALUES" => [
                "ETAPA_DE_PROYECTO" => $this->data['etapa'] ?? '',
                "SUB_ETAPA" => $this->data['sub'] ?? '',
                "AREA" => $this->data['area'] ?? '',
                "FECHA_SOLICITUD" => date('Y-m-d'),
                "PROYECTO_S10" => $this->data['proyecto'] ?? '',
                "APROBADOR" => $this->data['auth'] ?? '',
                "USUARIO_SOLICITANTE" => $this->data['solicitante'] ?? '',
                "RECURSO" => $this->data['RECURSO'] ?? '',  // ahora es JSON
                "TIPO_ORDEN" => $this->data['tipo'] ?? '',
                "EMPRESA_SOLICITANTE" => $this->data['socio'] ?? '',
                "ID_SOLICITANTE" => $this->data['id_usuario'] ?? '',
                "ESTADO" => 630, // Estado RECIBIDO,
            ]
        ];

        $id = $element->Add($fields);

        if ($id) {
            $this->guardarDetalleRecursos($id);
            return ['ok' => true, 'id' => $id];
        } else {
            return ['ok' => false, 'error' => $element->LAST_ERROR];
        }
    }


    public function buscarRecurso(): array
    {
        $recursos = [];
        $cacheTime = 3600; // 1 hora
        $cacheId = 'recursos_iblock_140';
        $cacheDir = '/recursos_cache_vitain';

        $cache = Cache::createInstance();

        if ($cache->initCache($cacheTime, $cacheId, $cacheDir)) {
            $recursos = $cache->getVars();
        } elseif ($cache->startDataCache()) {
            if (!Loader::includeModule('iblock')) {
                $cache->abortDataCache();
                return [];
            }

            $res = \CIBlockElement::GetList(
                [],
                [
                    'IBLOCK_ID' => 140,
                    'ACTIVE' => 'Y'
                ],
                false,
                false,
                ['ID', 'PROPERTY_NOMBRE_RECURSO', 'PROPERTY_UNIDAD', 'PROPERTY_CODIGO_S10', 'PROPERTY_PARTIDA_CONTROL']
            );

            while ($item = $res->Fetch()) {
                $recursos[] = [
                    'id' => (int) $item['ID'],
                    'nombre' => $item['PROPERTY_NOMBRE_RECURSO_VALUE'],
                    'unidad' => $item['PROPERTY_UNIDAD_VALUE'],
                    'codigo_s10' => $item['PROPERTY_CODIGO_S10_VALUE'],
                    'partida_control' => $item['PROPERTY_PARTIDA_CONTROL_VALUE'],
                ];
            }

            $cache->endDataCache($recursos);
        }

        return $recursos;
    }


    public function buscarRecursoparaUser($solicitudId)
    {

        $GLOBALS['idUser'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();
        $recursos = [];

        if (!Loader::includeModule('iblock')) {
            return $recursos;
        }

        $res = \CIBlockElement::GetList(
            ['ID' => 'ASC'],
            [
                'IBLOCK_ID' => 139,
                'ACTIVE' => 'Y',
                'PROPERTY_ID_FORM' => $solicitudId,
                // 'PROPERTY_ID_SOLICITANTE' => $GLOBALS['idUser']
            ],
            false,
            false,
            ['ID', 'NAME', 'PROPERTY_*']
        );

        while ($item = $res->GetNext()) {
            $dbProps = CIBlockElement::GetProperty(139, $item['ID'], [], []);

            $propiedades = [];
            while ($prop = $dbProps->GetNext()) {
                if (!empty($prop['VALUE'])) {
                    $propiedades[$prop['CODE']] = $prop['VALUE'];
                }
            }

            $res1 = \CIBlockElement::GetList([], [
                'IBLOCK_ID' => 140,
                'ACTIVE' => 'Y',
                'ID' => $propiedades['ID_RECURSO'] ?? 0
            ], false, false, ['ID', 'PROPERTY_CODIGO_S10', 'PROPERTY_PARTIDA_CONTROL', 'PROPERTY_CODIGO_RECURSO']);


            $item2 = $res1->Fetch();
            //     $idRecurso = $item['ID'] ?? null;
            $codigo_s10 = $item2['PROPERTY_CODIGO_S10_VALUE'] ?? '';
            $partida_control = $item2['PROPERTY_PARTIDA_CONTROL_VALUE'] ?? '';
            $codigo_recurso = $item2['PROPERTY_CODIGO_RECURSO_VALUE'] ?? '';

            $recursos[] = [
                'id' => $item['ID'],
                'nombre_recurso' => $propiedades['NOMBRE_RECURSO'] ?? $item['NAME'],
                'id_recurso' => $propiedades['ID_RECURSO'] ?? '',
                'cantidad' => $propiedades['CANTIDAD'] ?? '',
                'unidad' => $propiedades['UNIDAD'] ?? '',
                'precio' => $propiedades['PRECIO'] ?? '',
                'importe' => $propiedades['IMPORTE'] ?? '',
                'partida_control' => $partida_control,
                'codigo_s10' => $codigo_s10,
                'codigo_recurso' => $codigo_recurso,
                // 'partida_control' => $propiedades['PARTIDA_CONTROL'] ?? '',
                // 'codigo_s10' => $propiedades['CODIGO_S10'] ?? ''
            ];
        }

        return $recursos;
    }


    private function guardarDetalleRecursos($formId)
    {
        if (!\Bitrix\Main\Loader::includeModule('iblock'))
            return;

        $element = new \CIBlockElement;
        $recursos = json_decode($this->data['RECURSO'], true);

        foreach ($recursos as $recurso) {
            $idRecurso = $recurso['id'] ?? null;
            $nombre = $recurso['nombre'] ?? '';
            $cantidad = $recurso['cantidad'] ?? '';
            $unidad = $recurso['unidad'] ?? '';
            $precio = $recurso['precio'] ?? '';
            $importe = $recurso['importe'] ?? '';

            // Buscar ID del recurso desde lista 140 (opcional si lo tienes ya en el JSON)
            $res = \CIBlockElement::GetList([], [
                'IBLOCK_ID' => 140,
                'ACTIVE' => 'Y',
                'PROPERTY_NOMBRE_RECURSO' => $nombre
            ], false, false, ['ID', 'PROPERTY_CODIGO_S10', 'PROPERTY_PARTIDA_CONTROL']);

            $item = $res->Fetch();
            $idRecurso = $item['ID'] ?? null;
            $codigo_s10 = $item['PROPERTY_CODIGO_S10'] ?? '';
            $partida_control = $item['PROPERTY_PARTIDA_CONTROL'] ?? '';

            $fields = [
                'IBLOCK_ID' => 139,
                'NAME' => "Recurso: " . $nombre,
                'ACTIVE' => 'Y',
                'PROPERTY_VALUES' => [
                    'ID_FORM' => $formId,
                    'NOMBRE_RECURSO' => $nombre,
                    'ID_RECURSO' => $idRecurso,
                    'CANTIDAD' => $cantidad,
                    'UNIDAD' => $unidad,
                    'PRECIO' => $precio,
                    'IMPORTE' => $importe
                ]
            ];

            $element->Add($fields);
        }
    }


}

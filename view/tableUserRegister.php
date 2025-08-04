<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Formulario de Solicitud");


use Bitrix\Main\Loader;
if (isset($_GET['ajax']) && $_GET['ajax'] === 'recursos' && isset($_GET['solicitud_id'])) {
    require_once $_SERVER["DOCUMENT_ROOT"] . "/local/implements/forms2/model/FormModel.php";

    $solicitudId = (int) $_GET['solicitud_id'];
    $model = new \Local\Forms\FormModel([]);
    $recursos = $model->buscarRecursoparaUser($solicitudId);

    header('Content-Type: application/json');
    echo json_encode($recursos);
    exit;
}
if (!Loader::includeModule('iblock')) {
    die("Error al incluir módulo IBlock");
}
// listado de mi tabla que es el iblock 141
// 141 es el iblock de TABLERO REGISTRO FORM
$formularios = [];
$GLOBALS['idUser'] = \Bitrix\Main\Engine\CurrentUser::get()->getId();
$res = CIBlockElement::GetList(
    ['ID' => 'DESC'],
    ['IBLOCK_ID' => 141, 'ACTIVE' => 'Y', 'PROPERTY_ID_SOLICITANTE' => $GLOBALS['idUser']],
    false,
    false,
    ['ID', 'NAME', 'PROPERTY_*']
);

while ($item = $res->GetNext()) {
    // Obtener todas las propiedades del elemento
    $dbProps = CIBlockElement::GetProperty(141, $item['ID'], [], []);

    $propiedades = [];
    while ($prop = $dbProps->GetNext()) {
        if (!empty($prop['VALUE'])) {
            $propiedades[$prop['CODE']] = $prop['VALUE'];
        }
    }
    $estadoTexto = '';
    if (!empty($propiedades['ESTADO'])) {
        $enum = \CIBlockPropertyEnum::GetByID($propiedades['ESTADO']);
        $estadoTexto = $enum['VALUE'] ?? '';
    }
    $formularios[] = [
        'id' => $item['ID'],
        'nombre' => $item['NAME'],
        'fecha' => !empty($propiedades['FECHA_SOLICITUD']) ? $propiedades['FECHA_SOLICITUD'] : '',
        'solicitante' => !empty($propiedades['USUARIO_SOLICITANTE']) ? $propiedades['USUARIO_SOLICITANTE'] : '',
        'tipo_orden' => !empty($propiedades['TIPO_ORDEN']) ? $propiedades['TIPO_ORDEN'] : '',
        'estado' => $estadoTexto,
        'etapa' => !empty($propiedades['ETAPA_DE_PROYECTO']) ? $propiedades['ETAPA_DE_PROYECTO'] : '',
        'sub_etapa' => !empty($propiedades['SUB_ETAPA']) ? $propiedades['SUB_ETAPA'] : '',
        'aprobador' => !empty($propiedades['APROBADOR']) ? $propiedades['APROBADOR'] : '',
        //'tipo_orden' => !empty($propiedades['TIPO_ORDEN']) ? $propiedades['TIPO_ORDEN'] : '',
        'empresa_solicitante' => !empty($propiedades['EMPRESA_SOLICITANTE']) ? $propiedades['EMPRESA_SOLICITANTE'] : '',
        'fecha_solicitud' => !empty($propiedades['FECHA_SOLICITUD']) ? $propiedades['FECHA_SOLICITUD'] : '',
        'proyecto_s10' => !empty($propiedades['PROYECTO_S10']) ? $propiedades['PROYECTO_S10'] : '',
    ];
}

// AJAX para obtener recursos



?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Solicitudes - Vita Inmobiliaria</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /*background: linear-gradient(135deg, #2d5a4f 0%, #3d6b5f 100%);*/
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(45, 90, 79, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2d5a4f 0%, #8bc34a 100%);
            padding: 30px;
            text-align: center;
            color: white;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .header h1 {
            font-size: 2.5em;
            font-weight: 300;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .header .subtitle {
            font-size: 1.1em;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .content {
            padding: 30px;
        }

        .solicitud-card {
            background: white;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(45, 90, 79, 0.1);
            border: 2px solid #f0f8f0;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .table-container {
            padding: 25px;
            overflow-x: auto;
        }

        .recursos-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(45, 90, 79, 0.1);
        }

        .recursos-table th {
            background: linear-gradient(135deg, #2d5a4f 0%, #3d6b5f 100%);
            color: white;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
            letter-spacing: 0.5px;
            position: relative;
            white-space: nowrap;
        }

        .recursos-table th:first-child {
            border-radius: 8px 0 0 0;
        }

        .recursos-table th:last-child {
            border-radius: 0 8px 0 0;
        }

        .recursos-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #e8f5e8;
            transition: background-color 0.2s ease;
            vertical-align: middle;
        }

        .recursos-table tbody tr {
            transition: all 0.2s ease;
        }

        .recursos-table tbody tr:hover {
            background: linear-gradient(135deg, #f8fdf8 0%, #f0f8f0 100%);
            transform: scale(1.01);
        }

        .recursos-table tbody tr:nth-child(even) {
            background: #fafcfa;
        }

        .recursos-table tbody tr:nth-child(even):hover {
            background: linear-gradient(135deg, #f8fdf8 0%, #f0f8f0 100%);
        }

        .recursos-table tbody tr:last-child td {
            border-bottom: none;
        }

        .cantidad-badge {
            background: linear-gradient(135deg, #8bc34a 0%, #9ccc65 100%);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
            display: inline-block;
            min-width: 50px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(139, 195, 74, 0.3);
        }

        .unidad-tag {
            background: #f0f8f0;
            color: #2d5a4f;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 500;
            border: 1px solid #e0f0e0;
        }

        .id-badge {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .recursos-vinculados-btn {
            background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.85em;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
            margin-right: 8px;
        }

        .recursos-vinculados-btn:hover {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4);
        }

        .detalle-btn {
            background: linear-gradient(135deg, #2d5a4f 0%, #3d6b5f 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.85em;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(45, 90, 79, 0.3);
        }

        .detalle-btn:hover {
            background: linear-gradient(135deg, #3d6b5f 0%, #4d7b6f 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(45, 90, 79, 0.4);
        }

        .detalle-btn i {
            font-size: 0.9em;
        }

        .id-cell,
        .nombre-cell,
        .fecha-cell,
        .solicitante-cell,
        .tipo-cell {
            background: linear-gradient(135deg, #f8fdf8 0%, #f0f8f0 100%);
            font-weight: 600;
            border-right: 2px solid #e0f0e0;
            vertical-align: middle;
        }

        .id-cell {
            text-align: center;
            font-size: 1.1em;
            color: #2d5a4f;
        }

        .accion-cell {
            text-align: center;
            background: linear-gradient(135deg, #f8fdf8 0%, #f0f8f0 100%);
            border-right: 2px solid #e0f0e0;
            vertical-align: middle;
        }

        /* MODAL STYLES */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(3px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 900px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: modalAppear 0.3s ease-out;
            max-height: 80vh;
            overflow: hidden;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(-50px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.4em;
            font-weight: 600;
        }

        .close {
            color: white;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-left: auto;
            padding: 0 5px;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .modal-body {
            padding: 25px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .modal-info {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2196f3;
        }

        .modal-info h4 {
            color: #1976d2;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        .modal-info p {
            margin: 3px 0;
            font-size: 0.9em;
        }

        .modal-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-table th {
            background: linear-gradient(135deg, #37474f 0%, #263238 100%);
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9em;
        }

        .modal-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.9em;
        }

        .modal-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .modal-table tbody tr:hover {
            background: #f0f8ff;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .loading i {
            font-size: 2em;
            margin-bottom: 10px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .no-recursos {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        .no-recursos i {
            font-size: 3em;
            color: #ddd;
            margin-bottom: 15px;
            display: block;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .header {
                padding: 20px 15px;
            }

            .header h1 {
                font-size: 2em;
            }

            .content {
                padding: 15px;
            }

            .table-container {
                padding: 15px;
            }

            .recursos-table th,
            .recursos-table td {
                padding: 10px 8px;
                font-size: 0.85em;
            }

            .recursos-vinculados-btn,
            .detalle-btn {
                padding: 6px 12px;
                font-size: 0.8em;
            }

            .modal-content {
                width: 95%;
                margin: 10% auto;
            }

            .modal-body {
                padding: 15px;
            }
        }

        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .solicitud-card {
            animation: fadeInUp 0.6s ease forwards;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- location -->
        <div class="header">
            <h1><i class="fas fa-clipboard-list"></i> Detalle de Solicitudes</h1>
            <p class="subtitle">Sistema de Gestión - Vitain Inmobiliaria</p>
        </div>
        <div style="text-align: left; padding: 20px;">
            <a href="<?= SITE_DIR ?>local/implements/forms2/index.php" class="detalle-btn"
                style="background: linear-gradient(135deg, #0c7202ff 0%, #055f1b8e 100%);">
                <i class="fas fa-arrow-left"></i> Volver al Formulario
            </a>
        </div>
        <div class="content">
            <div class="solicitud-card">
                <div class="table-container">
                    <table class="recursos-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID Solicitud</th>
                                <!-- <th><i class="fas fa-file-alt"></i> Nombre Solicitud</th> -->
                                <th><i class="fas fa-calendar-alt"></i> Fecha</th>
                                <th><i class="fas fa-user"></i> Solicitante</th>
                                <th><i class="fas fa-tag"></i> Tipo Orden</th>
                                <th><i class="fas fa-tag"></i> Estado</th>
                                <th><i class="fas fa-tag"></i> Etapa</th>
                                <th><i class="fas fa-cogs"></i> Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($formularios as $form): ?>
                                <tr>
                                    <td class="id-cell"><?= htmlspecialchars($form['id']) ?></td>
                                    <!-- <td class="nombre-cell"><?= htmlspecialchars($form['nombre']) ?></td> -->
                                    <td class="fecha-cell"><?= htmlspecialchars($form['fecha']) ?></td>
                                    <td class="solicitante-cell"><?= htmlspecialchars($form['solicitante']) ?></td>
                                    <td class="tipo-cell"><?= htmlspecialchars($form['tipo_orden']) ?></td>
                                    <td class="estado-cell"><?= htmlspecialchars($form['estado']) ?></td>
                                    <td class="estado-cell"><?= htmlspecialchars($form['etapa']) ?></td>

                                    <td class="accion-cell">
                                        <button
                                            onclick="verRecursosVinculados(<?= $form['id'] ?>, '<?= htmlspecialchars($form['nombre'], ENT_QUOTES) ?>', '<?= htmlspecialchars($form['solicitante'], ENT_QUOTES) ?>')"
                                            class="recursos-vinculados-btn">
                                            <i class="fas fa-link"></i> Ver Recursos Vinculados
                                        </button>
                                        <button onclick="abrirDetalleEnPopup(<?= $form['id'] ?>)" class="detalle-btn">
                                            <i class="fas fa-search"></i> Ver Detalle
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PARA RECURSOS VINCULADOS -->
    <div id="recursosModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-link"></i> Recursos Vinculados</h2>
                <span class="close" onclick="cerrarModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-info" id="solicitudInfo">
                    <!-- Información de la solicitud se carga aquí -->
                </div>
                <div id="recursosContent">
                    <div class="loading">
                        <i class="fas fa-spinner"></i>
                        <p>Cargando recursos vinculados...</p>
                    </div>
                </div>

                <!--  Botón de exportación -->
                <div style="text-align: right; margin-top: 10px;">
                    <button id="btnExportarExcel" class="recursos-vinculados-btn">
                        <i class="fas fa-file-excel"></i> Exportar a Excel
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div id="modalDetalle" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detalle de Solicitud</h2>
                <span class="close" onclick="cerrarModalDetalle()">&times;</span>
            </div>
            <div id="detalleContenido" class="modal-body">
                <!-- Aquí se cargará el detalle vía AJAX -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        function exportarRecursosAExcel(solicitudId) {
            fetch('/local/implements/forms2/ajax/recurso_user.php?ajax=recursos&solicitud_id=' + solicitudId)
                .then(response => response.json())
                .then(data => {
                    if (!Array.isArray(data) || data.length === 0) {
                        alert("No hay recursos para exportar.");
                        return;
                    }

                    // Armar los datos con las cabeceras personalizadas
                    const excelData = [
                        ["Código recurso", "Cantidad", "Partida de Control"], // Cabeceras
                        ...data.map(r => [
                            r.codigo_recurso || '',
                            r.cantidad || '',
                            r.partida_control || ''
                        ])
                    ];

                    const ws = XLSX.utils.aoa_to_sheet(excelData);
                    const wb = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(wb, ws, "Recursos");

                    const fecha = new Date().toISOString().slice(0, 10);
                    const nombreArchivo = `recursos_vinculados_${fecha}.xlsx`;
                    XLSX.writeFile(wb, nombreArchivo);
                })
                .catch(error => {
                    console.error("Error al obtener recursos:", error);
                    alert("Error al obtener los datos para exportar.");
                });
        }
    </script>
    <script>
        function verRecursosVinculados(solicitudId, nombreSolicitud, solicitante) {
            // Mostrar modal
            document.getElementById('recursosModal').style.display = 'block';

            // Actualizar información de la solicitud
            document.getElementById('solicitudInfo').innerHTML = `
                <h4><i class="fas fa-info-circle"></i> Información de la Solicitud</h4>
                <p><strong>ID:</strong> ${solicitudId}</p>
                <p><strong>Nombre:</strong> ${nombreSolicitud}</p>
                <p><strong>Solicitante:</strong> ${solicitante}</p>
            `;
            document.getElementById('btnExportarExcel').onclick = function () {
                exportarRecursosAExcel(solicitudId);
            };
            // Mostrar loading
            document.getElementById('recursosContent').innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner"></i>
                    <p>Cargando recursos vinculados...</p>
                </div>
            `;

            // Hacer petición AJAX
            fetch('/local/implements/forms2/ajax/recurso_user.php?ajax=recursos&solicitud_id=' + solicitudId)
                .then(response => response.json())
                .then(data => {
                    let html = '';

                    if (data.length > 0) {
                        html = `
                            <table class="modal-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-hashtag"></i> ID</th>
                                        <th><i class="fas fa-cube"></i> Nombre Recurso</th>
                                        <th><i class="fas fa-tag"></i> ID Recurso</th>
                                       
                                        <th><i class="fas fa-balance-scale"></i> Unidad</th>
                                        <th><i class="fas fa-sort-numeric-up"></i> Cantidad</th>
                                        <th><i class="fas fa-balance-scale"></i> Precio</th>
                                        <th><i class="fas fa-balance-scale"></i> Importe</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;

                        data.forEach(recurso => {
                            html += `
                                <tr>
                                    <td>${recurso.id}</td>
                                    <td>${recurso.nombre_recurso}</td>
                                    <td><span class="id-badge">${recurso.id_recurso}</span></td>
                                    
                                    <td><span class="unidad-tag">${recurso.unidad}</span></td>
                                    <td><span class="cantidad-badge">${recurso.cantidad}</span></td>
                                    <td><span class="unidad-tag">${recurso.precio}</span></td>
                                    <td><span class="unidad-tag">${recurso.importe}</span></td>
                                </tr>
                            `;
                        });

                        html += `
                                </tbody>
                            </table>
                        `;
                    } else {
                        html = `
                            <div class="no-recursos">
                                <i class="fas fa-inbox"></i>
                                <p>No se encontraron recursos vinculados para esta solicitud</p>
                            </div>
                        `;
                    }

                    document.getElementById('recursosContent').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('recursosContent').innerHTML = `
                        <div class="no-recursos">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>Error al cargar los recursos vinculados</p>
                        </div>
                    `;
                });
        }

        function cerrarModal() {
            document.getElementById('recursosModal').style.display = 'none';
        }


    </script>

    <script>
        /* function abrirDetalleEnPopup(solicitudId) {
             // Mostrar el modal
             document.getElementById('modalDetalle').style.display = 'block';
 
             // Mostrar loading temporal mientras carga el detalle
             document.getElementById('detalleContenido').innerHTML = `
                 <div class="loading">
                     <i class="fas fa-spinner"></i>
                     <p>Cargando detalle de la solicitud...</p>
                 </div>
             `;
 
             fetch('/local/implements/forms2/view/detalleSolicitud.php?ajax=1&solicitud_id=' + solicitudId)
                 .then(response => {
                     if (!response.ok) throw new Error('Error al cargar el detalle');
                     return response.text();
                 })
                 .then(html => {
                     document.getElementById('detalleContenido').innerHTML = html;
                 })
                 .catch(error => {
                     console.error('Error en fetch:', error);
                     document.getElementById('detalleContenido').innerHTML = `
                 <div class="no-recursos">
                     <i class="fas fa-exclamation-triangle"></i>
                     <p>Error al cargar el detalle de la solicitud</p>
                 </div>
             `;
                 });
         }*/
        function abrirDetalleEnPopup(solicitudId) {
            const url = '/local/implements/forms2/view/detalleSolicitud.php?ajax=1&solicitud_id=' + solicitudId;
            window.open(url, '_blank');
        }

        function cerrarModalDetalle() {
            document.getElementById('modalDetalle').style.display = 'none';
        }

    </script>




</body>

</html>

<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
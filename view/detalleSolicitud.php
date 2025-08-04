<?php
define("NO_KEEP_STATISTIC", true);
define("NOT_CHECK_PERMISSIONS", true);
define("PUBLIC_AJAX_MODE", true);

require_once $_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php";
use Bitrix\Main\Loader;

if ($_GET['ajax'] == '1' && isset($_GET['solicitud_id'])) {
    $solicitudId = (int) $_GET['solicitud_id'];

    if ($solicitudId <= 0) {
        echo "<p>Error: ID inválido</p>";
        exit;
    }

    if (!Loader::includeModule('iblock')) {
        echo "<p>Error al cargar el módulo iblock</p>";
        exit;
    }

    $res = CIBlockElement::GetList([], ['IBLOCK_ID' => 141, 'ID' => $solicitudId], false, false, [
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
        'PROPERTY_FECHA_SOLICITUD',
        'PROPERTY_RECURSO',
    ]);

    $data = $res->GetNext();
    if (!$data) {
        echo "<p>No se encontró la solicitud</p>";
        exit;
    }

    $res2 = CIBlockElement::GetList([], ['IBLOCK_ID' => 139, 'PROPERTY_ID_FORM' => $data['ID']], false, false, [
        'ID',
        'NAME',
        'PROPERTY_NOMBRE_RECURSO',
        'PROPERTY_CANTIDAD',
        'PROPERTY_PROYECTO_S10',
        'PROPERTY_UNIDAD',
        'PROPERTY_IMPORTE',
        'PROPERTY_PRECIO',
        'PROPERTY_ID_FORM',
    ]);

    $items = [];
    while ($item = $res2->GetNext()) {
        $items[] = $item;
    }
}

/*echo "<pre>Valor de ID buscado: " . $data['ID'] . "</pre>";
echo "<pre>Cantidad de resultados: " . $res2->SelectedRowsCount() . "</pre>";*/


// --- DATOS PARA EL TEMPLATE ---
$solicitante = $data['PROPERTY_USUARIO_SOLICITANTE_VALUE'] ?? '';
$fechaSolicitud = $data['PROPERTY_FECHA_SOLICITUD_VALUE'] ?? '';
$area = $data['PROPERTY_AREA_VALUE'] ?? '';
$aprobador = $data['PROPERTY_APROBADOR_VALUE'] ?? '';
$etapa = $data['PROPERTY_ETAPA_DE_PROYECTO_VALUE'] ?? '';
$subetapa = $data['PROPERTY_SUB_ETAPA_VALUE'] ?? '';
$proyectoS10 = $data['PROPERTY_PROYECTO_S10_VALUE'] ?? '';
$empresaSolicitante = $data['PROPERTY_EMPRESA_SOLICITANTE_VALUE'] ?? '';
$tipoOrden = $data['PROPERTY_TIPO_ORDEN_VALUE'] ?? '';
$recursos = $items;
//echo "<pre>" . print_r($recursos, true) . "</pre>";
// Si se solicita PDF, generar PDF directamente
if (isset($_GET['generate_pdf']) && $_GET['generate_pdf'] == '1') {
    // Capturar el HTML en buffer
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Formato de Pedidos - Vitain</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: white;
                color: #333;
                font-size: 12px;
                margin: 0;
                padding: 20px;
            }

            .container {
                max-width: 210mm;
                margin: auto;
                padding: 20mm;
            }

            .header {
                border-bottom: 2px solid #2c3e50;
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                padding-bottom: 15px;
            }

            .logo-text {
                font-size: 20px;
                font-weight: bold;
                color: #2c3e50;
            }

            .highlight {
                color: #34495e;
            }

            .document-title {
                font-size: 18px;
                font-weight: bold;
                color: #2c3e50;
            }

            .project-name {
                font-size: 14px;
                color: #666;
                font-weight: 500;
            }

            .order-section {
                background: #f8f9fa;
                border: 1px solid #dee2e6;
                text-align: center;
                padding: 15px;
                margin: 20px 0;
            }

            .order-number {
                font-size: 16px;
                font-weight: bold;
                color: #2c3e50;
            }

            .info-table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid #dee2e6;
                margin-bottom: 20px;
            }

            .info-table td {
                border: 1px solid #dee2e6;
                padding: 10px 12px;
                font-size: 11px;
            }

            .info-label {
                background: #f8f9fa;
                font-weight: bold;
                color: #495057;
                width: 35%;
            }

            .section-title {
                font-size: 14px;
                font-weight: bold;
                color: #2c3e50;
                margin: 25px 0 15px;
                border-bottom: 1px solid #dee2e6;
            }

            .items-table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid #333;
                margin-top: 10px;
            }

            .items-table th {
                background: #2c3e50;
                color: white;
                font-size: 11px;
                padding: 12px 8px;
                border: 1px solid #333;
                text-transform: uppercase;
            }

            .items-table td {
                font-size: 11px;
                padding: 10px 8px;
                border: 1px solid #333;
                text-align: center;
            }

            .items-table tbody tr:nth-child(even) {
                background: #f8f9fa;
            }

            .date-section {
                margin: 30px 0;
                text-align: right;
                font-size: 11px;
                color: #666;
            }

            .signatures-section {
                margin-top: 40px;
                display: flex;
                justify-content: space-between;
            }

            .signature-box {
                width: 200px;
                text-align: center;
            }

            .signature-line {
                border-top: 1px solid #333;
                margin-top: 40px;
                padding-top: 5px;
                font-size: 11px;
                color: #666;
            }

            .footer {
                margin-top: 40px;
                border-top: 1px solid #dee2e6;
                padding-top: 20px;
                font-size: 10px;
                display: flex;
                justify-content: space-between;
                color: #666;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="header">
                <div class="logo-text">qwe<span class="highlight">in</span><br><span
                        style="font-size: 11px; color:#666;">inmobiliaria</span></div>
                <div class="document-info">
                    <div class="document-title">FORMATO DE PEDIDOS</div>
                    <div class="project-name">Proyecto <?= htmlspecialchars($proyectoS10) ?></div>
                </div>
            </div>

            <div class="order-section">
                <div class="order-number">NRO DE PEDIDO: <?= date('YmdHis') ?></div>
            </div>

            <table class="info-table">
                <tr>
                    <td class="info-label">TIPO DE ORDEN</td>
                    <td><?= htmlspecialchars($tipoOrden) ?></td>
                    <td class="info-label">FECHA DE LLEGADA</td>
                    <td><?= date('d/m/Y') ?></td>
                </tr>
                <tr>
                    <td class="info-label">NOMBRE DE SOLICITANTE</td>
                    <td><?= htmlspecialchars($solicitante) ?></td>
                    <td class="info-label">FECHA SOLICITUD</td>
                    <td><?= htmlspecialchars($fechaSolicitud) ?></td>
                </tr>
                <tr>
                    <td class="info-label">ÁREA</td>
                    <td><?= htmlspecialchars($area) ?></td>
                    <td class="info-label">APROBADOR</td>
                    <td><?= htmlspecialchars($aprobador) ?></td>
                </tr>
                <tr>
                    <td class="info-label">ETAPA DEL PROYECTO</td>
                    <td><?= htmlspecialchars($etapa) ?></td>
                    <td class="info-label">SUB-ETAPA</td>
                    <td><?= htmlspecialchars($subetapa) ?></td>
                </tr>
                <tr>
                    <td class="info-label">PROYECTO S10</td>
                    <td><?= htmlspecialchars($proyectoS10) ?></td>
                    <td class="info-label"></td>
                    <td></td>
                </tr>
                <tr>
                    <td class="info-label">EMPRESA SOLICITANTE</td>
                    <td colspan="3"><?= htmlspecialchars($empresaSolicitante) ?></td>
                </tr>
            </table>

            <div class="section-title">DETALLE DE RECURSOS SOLICITADOS</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>ITEM</th>
                        <th>RECURSO</th>
                        <th>UND.</th>
                        <th>CANT.</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recursos as $i => $recurso): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td style="text-align: left;"><?= htmlspecialchars($recurso['PROPERTY_NOMBRE_RECURSO_VALUE']) ?>
                            </td>
                            <td><?= htmlspecialchars($recurso['PROPERTY_UNIDAD_VALUE']) ?></td>
                            <td><?= htmlspecialchars($recurso['PROPERTY_CANTIDAD_VALUE'] ?? '0') ?></td>
                            <td><?= htmlspecialchars($recurso['PROPERTY_PRECIO_VALUE']) ?></td>
                            <td><?= htmlspecialchars($recurso['PROPERTY_IMPORTE_VALUE']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

            <div class="date-section">Lima, _____ de _____________ de 2025</div>

            <div class="signatures-section">
                <div class="signature-box">
                    <div class="signature-line">SOLICITANTE</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">JEFE DE ÁREA</div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">APROBADO POR</div>
                </div>
            </div>

            <div class="footer">
                <div>Vitain Inmobiliaria - Formato de Pedidos</div>
                <div>Página 1 de 1</div>
            </div>
        </div>
    </body>

    </html>
    <?php
    $html = ob_get_clean();
    ?>

    <!-- jsPDF Script para generar PDF del contenido -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const { jsPDF } = window.jspdf;

            // Crear el PDF automáticamente al cargar la página
            html2canvas(document.body, {
                scale: 2,
                logging: false,
                useCORS: true,
                allowTaint: true
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');

                const imgWidth = 210;
                const pageHeight = 295;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                let heightLeft = imgHeight;
                let position = 0;

                pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                // Abrir PDF en nueva pestaña
                const pdfBlob = pdf.output('blob');
                const pdfUrl = URL.createObjectURL(pdfBlob);
                window.open(pdfUrl, '_blank');

                // Opcional: También descargar automáticamente
                // pdf.save(`formato_pedido_<?= date('YmdHis') ?>.pdf`);
            }).catch(error => {
                console.error('Error generando PDF:', error);
                alert('Error al generar el PDF');
            });
        });
    </script>

    <?php echo $html; ?>

    <?php
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formato de Pedidos - Vitain</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: white;
            color: #333;
            font-size: 12px;
        }

        .container {
            max-width: 210mm;
            margin: auto;
            padding: 20mm;
        }

        .header {
            border-bottom: 2px solid #2c3e50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }

        .logo-text {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
        }

        .highlight {
            color: #34495e;
        }

        .document-title {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

        .project-name {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .order-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            text-align: center;
            padding: 15px;
            margin: 20px 0;
        }

        .order-number {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #dee2e6;
            margin-bottom: 20px;
        }

        .info-table td {
            border: 1px solid #dee2e6;
            padding: 10px 12px;
            font-size: 11px;
        }

        .info-label {
            background: #f8f9fa;
            font-weight: bold;
            color: #495057;
            width: 35%;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            margin: 25px 0 15px;
            border-bottom: 1px solid #dee2e6;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #333;
            margin-top: 10px;
        }

        .items-table th {
            background: #2c3e50;
            color: white;
            font-size: 11px;
            padding: 12px 8px;
            border: 1px solid #333;
            text-transform: uppercase;
        }

        .items-table td {
            font-size: 11px;
            padding: 10px 8px;
            border: 1px solid #333;
            text-align: center;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .date-section {
            margin: 30px 0;
            text-align: right;
            font-size: 11px;
            color: #666;
        }

        .signatures-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            width: 200px;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 11px;
            color: #666;
        }

        .footer {
            margin-top: 40px;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
            color: #666;
        }

        .pdf-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #0056b3;
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #1e7e34;
        }

        @media print {
            @page {
                margin: 0;
                size: A4;
            }

            /* Ocultar elementos no deseados */
            .pdf-buttons {
                display: none !important;
            }

            /* Ajustar márgenes para evitar headers/footers del navegador */
            body {
                margin: 1cm;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="pdf-buttons">
        <!-- <a href="?ajax=1&solicitud_id=<?= $_GET['solicitud_id'] ?? '' ?>&generate_pdf=1" class="btn btn-success"
            target="_blank">📄 Generar PDF</a> -->
        <button onclick="window.print()" class="btn">🖨️ Imprimir</button>
    </div>

    <div class="container">
        <div class="header">
            <div class="logo-text">vita<span class="highlight">in</span><br><span
                    style="font-size: 11px; color:#666;">inmobiliaria</span></div>
            <div class="document-info">
                <div class="document-title">FORMATO DE PEDIDOS</div>
                <div class="project-name">Proyecto <?= htmlspecialchars($proyectoS10) ?></div>
            </div>
        </div>

        <div class="order-section">
            <div class="order-number">NRO DE PEDIDO: <?= date('YmdHis') ?></div>
        </div>

        <table class="info-table">
            <tr>
                <td class="info-label">TIPO DE ORDEN</td>
                <td><?= htmlspecialchars($tipoOrden) ?></td>
                <td class="info-label">FECHA DE LLEGADA</td>
                <td><?= date('d/m/Y') ?></td>
            </tr>
            <tr>
                <td class="info-label">NOMBRE DE SOLICITANTE</td>
                <td><?= htmlspecialchars($solicitante) ?></td>
                <td class="info-label">FECHA SOLICITUD</td>
                <td><?= htmlspecialchars($fechaSolicitud) ?></td>
            </tr>
            <tr>
                <td class="info-label">ÁREA</td>
                <td><?= htmlspecialchars($area) ?></td>
                <td class="info-label">APROBADOR</td>
                <td><?= htmlspecialchars($aprobador) ?></td>
            </tr>
            <tr>
                <td class="info-label">ETAPA DEL PROYECTO</td>
                <td><?= htmlspecialchars($etapa) ?></td>
                <td class="info-label">SUB-ETAPA</td>
                <td><?= htmlspecialchars($subetapa) ?></td>
            </tr>
            <tr>
                <td class="info-label">PROYECTO S10</td>
                <td><?= htmlspecialchars($proyectoS10) ?></td>
                <td class="info-label"></td>
                <td></td>
            </tr>
            <tr>
                <td class="info-label">EMPRESA SOLICITANTE</td>
                <td colspan="3"><?= htmlspecialchars($empresaSolicitante) ?></td>
            </tr>
        </table>

        <div class="section-title">DETALLE DE RECURSOS SOLICITADOS</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th>RECURSO</th>
                    <th>UND.</th>
                    <th>CANT.</th>
                    <th>PRECIO</th>
                    <th>IMPORTE</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recursos as $i => $recurso): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td style="text-align: left;"><?= htmlspecialchars($recurso['PROPERTY_NOMBRE_RECURSO_VALUE']) ?>
                        </td>
                        <td><?= htmlspecialchars($recurso['PROPERTY_UNIDAD_VALUE']) ?></td>
                        <td><?= htmlspecialchars($recurso['PROPERTY_CANTIDAD_VALUE'] ?? '0') ?></td>
                        <td><?= htmlspecialchars($recurso['PROPERTY_PRECIO_VALUE']) ?></td>
                        <td><?= htmlspecialchars($recurso['PROPERTY_IMPORTE_VALUE']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="date-section">Lima, _____ de _____________ de 2025</div>

        <div class="signatures-section">
            <div class="signature-box">
                <div class="signature-line">SOLICITANTE</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">JEFE DE ÁREA</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">APROBADO POR</div>
            </div>
        </div>

        <div class="footer">
            <div>Vitain Inmobiliaria - Formato de Pedidos</div>
            <div>Página 1 de 1</div>
        </div>
    </div>
</body>

</html>
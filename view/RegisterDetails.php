<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;
use Bitrix\Main\Application;

global $USER;


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Vinculada</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c5f41 0%, #4a7c59 50%, #61b661ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .main-container {
            display: flex;
            gap: 30px;
            width: 100%;
            max-width: 1200px;
            align-items: flex-start;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
        }

        .results-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: none;
            animation: slideInRight 0.5s ease-out;
        }

        .results-container.show {
            display: block;
        }

        .form-title {
            text-align: center;
            color: #2c5f41;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
        }

        .results-title {
            text-align: center;
            color: #2c5f41;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
        }

        .form-title::after, .results-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #8bc34a, #4caf50);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2c5f41;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .required {
            color: #e74c3c;
            margin-left: 2px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 16px;
            background: #fff;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus, .form-select:focus {
            border-color: #4caf50;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
            transform: translateY(-1px);
        }

        .readonly-input {
            background: #f8f9fa;
            color: #6c757d;
            cursor: not-allowed;
            border-color: #dee2e6;
        }

        .form-helper {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
            font-style: italic;
        }

        .submit-button {
            width: 100%;
            background: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .submit-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.3);
            background: linear-gradient(135deg, #45a049 0%, #7cb342 100%);
        }

        .submit-button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .submit-button:active:not(:disabled) {
            transform: translateY(-1px);
        }

        .search-button {
            width: auto;
            padding: 12px 20px;
            font-size: 14px;
            background: linear-gradient(135deg, #2c5f41 0%, #4a7c59 100%);
            border-radius: 8px;
        }

        .search-button:hover {
            background: linear-gradient(135deg, #1e3f2a 0%, #2c4a35 100%);
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 40px;
        }

        .search-results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .search-results-table th {
            background: linear-gradient(135deg, #2c5f41 0%, #4a7c59 100%);
            color: white;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .search-results-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #e1e8ed;
            background: #fff;
            font-size: 14px;
        }

        .search-results-table tr:last-child td {
            border-bottom: none;
        }

        .search-results-table tr:nth-child(even) td {
            background: #f8f9fa;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #4caf50;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-activo {
            background: #d4edda;
            color: #155724;
        }

        .status-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .status-cancelado {
            background: #f8d7da;
            color: #721c24;
        }

        .no-results {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
            font-style: italic;
        }

        /* Responsive design */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
                align-items: center;
            }
            
            .form-container, .results-container {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .form-container, .results-container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            .form-title, .results-title {
                font-size: 24px;
            }

            .search-results-table {
                font-size: 12px;
            }

            .search-results-table th,
            .search-results-table td {
                padding: 10px 8px;
            }
        }

        /* Animations */
        .form-container {
            animation: slideUp 0.6s ease-out;
        }

        .back-button {
        background: linear-gradient(135deg, #2c5f41 0%, #4a7c59 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.3s ease;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 1px;
        }

        .back-button:hover {
            background: linear-gradient(135deg, #1e3f2a 0%, #2c4a35 100%);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="form-container">
            <!-- Logo de Vitain -->
            <div style="text-align: center; margin-bottom: 20px;">
                <div style="display: inline-block; font-family: 'Arial', sans-serif;">
                    <span style="color: #2c5f41; font-size: 32px; font-weight: bold;">vitain</span>
                    <div style="color: #8bc34a; font-size: 12px; letter-spacing: 2px; margin-top: -5px;">inmobiliaria</div>
                </div>
            </div>
            
            <h2 class="form-title">Solicitud de Vinculada</h2>
         <div style="position: absolute; top: 20px; left: 20px;">
            <a href="form1.php" style="text-decoration: none;">
                <button class="back-button"> Volver</button>
            </a>
        </div>
            <form id="solicitudForm" method="POST" action="">
                <?= bitrix_sessid_post(); ?>
                
                <div class="form-group">
                    <label class="form-label" for="solicitante">Solicitante</label>
                    <input type="text" id="solicitante" name="solicitante" class="form-input readonly-input" value="<?= $USER->GetFullName(); ?>" readonly>
                </div>

                 <div class="form-group">
                    <label class="form-label" for="orden">Número de Orden <span class="required">*</span></label>
                    <div style="display: flex; gap: 12px;">
                        <input type="text" id="orden" name="orden" class="form-input" placeholder="Ingrese el número de orden" required style="flex: 1;">
                        <button type="button" onclick="getdata()" class="submit-button search-button">
                            <span id="search-text">Buscar</span>
                            <span id="search-loading" style="display: none;">...</span>
                        </button>
                    </div>
                </div>    
                <div class="form-group">
                    <label class="form-label" for="moneda">Moneda <span class="required">*</span></label>
                    <select id="moneda" name="moneda" class="form-select" required>
                        <option value="">Seleccionar moneda</option>
                        <option value="PEN">PEN - Soles Peruanos</option>
                        <option value="USD">USD - Dólares Americanos</option>
                        <option value="EUR">EUR - Euros</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="monto">Monto a Pagar (Incluye IGV) <span class="required">*</span></label>
                    <input type="number" id="monto" name="monto" class="form-input" step="0.01" min="0" placeholder="1330.33" required>
                    <div class="form-helper">Ingresar decimales con punto (.)</div>
                </div>
 
                <button type="button" id="submitBtn"  onclick="senddata()" class="submit-button" disabled>Enviar Solicitud</button>
            </form>
        </div>

        <div id="resultsContainer" class="results-container">
            <h3 class="results-title">Resultados de Búsqueda</h3>
            
            <div id="loadingSpinner" class="loading-spinner">
                <div class="spinner"></div>
                <p>Buscando orden...</p>
            </div>

            <div id="searchResults"></div>
        </div>
    </div>

    <script src="getData.js"></script>
</body>
</html>
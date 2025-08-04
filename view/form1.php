<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Formulario de Solicitud");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Solicitudes</title>
    <link rel="stylesheet" href="/local/implements/forms2/assets/style.css">
    <link rel="icon" href="https://vitain.pe/wp-content/uploads/2025/02/Logo-VITAIN-verde.svg" type="image/svg+xml">
</head>

<body>
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <script>
            alert("La solicitud se registró correctamente");
            const url = new URL(window.location.href);
            url.searchParams.delete('success');
            window.history.replaceState({}, document.title, url.pathname + url.search);
        </script>
    <?php endif; ?>

    <div class="form-container">
        <div class="logo-container">
            <div class="logo-vitain">
                <div class="main-text">vita</div>
                <div class="sub-text">inmobiliaria</div>
            </div>
        </div>

        <h2 class="form-title">Formulario de Solicitud</h2>

        <div class="form-content">
            <!-- Botón para solicitudes vinculadas -->
            <div
                style="background: rgba(26, 95, 95, 0.1); border: 2px solid #1a5f5f; border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 20px;">
                <p style="color: #1a5f5f; font-size: 14px; margin-bottom: 15px; font-weight: 500;">
                    ¿Quieres ver tus solicitudes?
                </p>
                <p style="color: #6c757d; font-size: 12px; margin-bottom: 15px; font-style: italic;">
                    Ingresar aquí si su solicitud está vinculada a un nro de orden
                </p>
                <a href="?form=detalle" class="link-button">
                    Ir a Solicitud Vinculada
                </a>
            </div>

            <form method="POST" action="index.php">

                <!-- Sección 1: Datos del Pedido -->
                <div class="section">
                    <div class="section-header">Datos del Pedido</div>
                    <div class="section-content">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Solicitante</label>
                                <input type="text" class="form-input" value="<?= $usuario['nombre'] ?>" readonly>
                                <input type="hidden" name="solicitante" value="<?= $usuario['nombre'] ?>">
                                <input type="hidden" name="id_usuario" value="<?= $usuario['id'] ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tipo Servicio</label>
                                <select name="tipo" id="tipo" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="Orden Servicio">OS → Orden Servicio</option>
                                    <option value="Orden de Compra">OC → Orden de Compra</option>
                                    /**
                                    * Option element for the "Recibo Interno" (Internal Receipt) selection.
                                    *
                                    * Value: "RI"
                                    * Label: "RI → Recibo Interno"
                                    * Used in a form dropdown to allow users to select the internal receipt option.
                                    */
                                    <!-- <option value="RI">RI → Recibo Interno</option> -->

                                </select>
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Proyecto</label>
                                <select name="proyecto" id="proyecto" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="Calamo">Calamo</option>
                                    <option value="Vitain">Vitain</option>
                                    <option value="Intower">Intower</option>
                                    <option value="Libitum">Libitum</option>
                                    <option value="Nitoa 2">Nitoa 2</option>
                                    <option value="Nitoa 3">Nitoa 3</option>
                                    <option value="Nitoa 4">Nitoa 4</option>
                                    <option value="Nitoa 5">Nitoa 5</option>
                                    <option value="Orizzon">Orizzon</option>
                                    <option value="Orizzon 2">Orizzon 2</option>
                                    <option value="Safety">Safety</option>
                                    <option value="Veta">Veta</option>
                                    <option value="Casuarinas">Casuarinas</option>
                                    <option value="Domingo Ponte">Domingo Ponte</option>
                                    <option value="Incentric">Incentric</option>
                                </select>
                            </div>
                      
                            <div class="form-group">
                                <label class="form-label">Etapa de Proyecto</label>
                                <select name="etapa" id="etapa" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="Pre-Operativo">Pre-Operativo</option>
                                    <option value="Operativo">Operativo</option>
                                    <option value="Post-Operativo">Post-Operativo</option>
                                </select>
                            </div>
                             <div class="form-group">
                                <label class="form-label">Sub Etapa</label>
                                <select name="sub" id="sub" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="Terreno">Terreno</option>
                                    <option value="Post Venta">Post Venta</option>
                                </select>
                            </div>

                        </div>
                        <div class="form-grid">
                                 <div class="form-group">
                                <label class="form-label">Área</label>
                                <select name="area" id="area" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="Proyectos">Proyectos</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Postventa">Postventa</option>
                                    <option value="Oficina">Oficina</option>
                                    <option value="Contabilidad">Contabilidad</option>
                                    <option value="Legal">Legal</option>
                                    <option value="Finanzas">Finanzas</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Autoriza</label>
                                <select name="auth" id="auth" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="GeanLopez">GLopez</option>
                                    <option value="KLopez">KLopez</option>
                                    <option value="KOriuela">KOriuela</option>
                                    <option value="FPacheco">FPacheco</option>
                                    <option value="GTorres">GTorres</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección 2: Proveedor -->
                <div class="section">
                    <div class="section-header">Proveedor</div>
                    <div class="section-content">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Tipo de Documento</label>
                                <select name="Elegir RUC/DNI" id="elegir_doc" class="form-input" required>
                                    <option value="RUC">RUC</option>
                                    <option value="DNI">DNI</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">N° Documento</label>
                                <input type="number" name="nro_ruc_dni" id="nro_ruc_dni" onblur="validarDocumento()"
                                    class="form-input" placeholder="Ingresar dni/ruc válido por SUNAT" required>
                            </div>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label">Nombre Documento</label>
                                <input type="text" class="form-input" id="socioBox" value="No validado" readonly>
                                <input type="hidden" name="socio" id="socio" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Moneda</label>
                                <select name="moneda" id="moneda" class="form-input" required>
                                    <option value="">Elegir</option>
                                    <option value="PEN">PEN</option>
                                    <option value="USD">USD</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Monto Total Cotizado</label>
                                <input type="number" name="monto_cotizado" id="monto_cotizado" class="form-input"
                                    placeholder="Ejemplo: 1330.33" step="0.01" min="0" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Monto a Pagar</label>
                                <input type="number" name="monto_pagar" id="monto_pagar" class="form-input"
                                    placeholder="Ejemplo: 1330.33" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sección 3: Recursos -->
                <div class="section" id="recurso-section">
                    <div class="section-header">Recursos</div>
                    <div class="recursos-section-content">
                        <div class="form-group">
                            <label class="form-label">Recursos</label>
                            <table class="form-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Código S10</th>
                                        <th>Recurso</th>
                                        <th>UND</th>
                                        <th id="columna-cantidad">CANT.</th>
                                        <th>Precio</th>
                                        <th>Importe</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaRecursosSeleccionados">
                                    <!-- Dinámicamente cargado -->
                                </tbody>
                            </table>
                            <input type="hidden" name="RECURSO" id="recursosHidden" required>
                            <button type="button" class="btn-buscar-recurso"
                                onclick="abrirPopupRecursos()">Insertar</button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-button">Enviar Solicitud</button>
            </form>

        </div>
    </div>

    <!-- Popup de Recursos -->
    <div id="popupRecursos" class="popup-overlay">
        <div class="popup-container">
            <div class="popup-header">
                <h3 class="popup-title">Seleccionar Recurso</h3>
                <button class="popup-close" onclick="cerrarPopupRecursos()">&times;</button>
            </div>
            <div class="search-container">
                <input type="text" id="searchRecurso" class="search-input" placeholder="Buscar recurso..."
                    onkeyup="filtrarRecursos()">
                <span class="search-icon">🔍</span>
            </div>
            <div class="recursos-list" id="recursosList">
                <!-- Los recursos se cargarán dinámicamente aquí -->
            </div>
        </div>
    </div>

</body>

</html>
<script src="/local/implements/forms2/assets/script.js"></script>
<script>
    function validarDocumento() {
        const tipo = document.getElementById('elegir_doc').value;
        const numero = document.getElementById('nro_ruc_dni').value.trim();

        if ((tipo === 'DNI' && numero.length !== 8) || (tipo === 'RUC' && numero.length !== 11)) {
            document.getElementById('socioBox').value = 'Número inválido';
            document.getElementById('socio').value = '';
            return;
        }

        fetch(`/local/implements/forms2/ajax/consulta-dni.php?tipo=${tipo}&numero=${numero}`)
            .then(res => res.json())
            .then(data => {
                const result = data?.data || {};
                if (tipo === 'DNI' && result?.nombre_completo) {
                    document.getElementById('socioBox').value = result.nombre_completo;
                    document.getElementById('socio').value = result.nombre_completo;
                } else if (tipo === 'RUC' && result?.nombre_o_razon_social) {
                    document.getElementById('socioBox').value = result.nombre_o_razon_social;
                    document.getElementById('socio').value = result.nombre_o_razon_social;
                } else {
                    document.getElementById('socioBox').value = 'No encontrado';
                    document.getElementById('socio').value = '';
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('socioBox').value = 'Error al consultar';
                document.getElementById('socio').value = '';
            });
    }

    function abrirPopupRecursos() {
        document.getElementById('popupRecursos').style.display = 'block';
        document.getElementById('searchRecurso').value = '';
        document.getElementById('searchRecurso').focus();

        fetch('/local/implements/forms2/ajax/recursos.php')
            .then(res => res.json())
            .then(data => {
                console.log(data);
                recursosData = data;
                recursosFiltrados = [...recursosData];
                cargarRecursos();
            })
            .catch(err => {
                console.error('Error al cargar recursos:', err);
            });
    }

    function cerrarPopupRecursos() {
        document.getElementById('popupRecursos').style.display = 'none';
        document.getElementById('searchRecurso').value = '';
        recursosFiltrados = [...recursosData];
    }

    function cargarRecursos() {
        const lista = document.getElementById('recursosList');
        if (recursosFiltrados.length === 0) {
            lista.innerHTML = '<div class="no-results">No se encontraron recursos</div>';
            return;
        }
        lista.innerHTML = recursosFiltrados.map((recurso, index) => `
            <div class="recurso-item" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div class="recurso-nombre">${recurso.nombre}</div>
                    <div class="recurso-categoria">${recurso.unidad}</div>
                    <div class="recurso-codigo_s10">${recurso.codigo_s10}</div>
                </div>
                <button onclick="seleccionarRecurso(${index})" class="btn-buscar-recurso">Agregar</button>
            </div>
        `).join('');
    }

    function filtrarRecursos() {
        const searchTerm = document.getElementById('searchRecurso').value.toLowerCase();
        recursosFiltrados = recursosData.filter(recurso =>
            recurso.nombre.toLowerCase().includes(searchTerm) ||
            recurso.unidad.toLowerCase().includes(searchTerm)
        );
        cargarRecursos();
    }

    let recursosSeleccionados = [];
    function seleccionarRecurso(index) {
        const tipo = document.getElementById('tipo').value;
        const esCompra = tipo === 'Orden de Compra';

        const recurso = recursosFiltrados[index];

        // Evitar duplicados
        if (!recursosSeleccionados.find(r => r.nombre === recurso.nombre)) {
            const recursoCopia = { ...recurso };

            // Solo agregar cantidad si es compra
            if (esCompra) {
                recursoCopia.cantidad = 1;
            }

            recursosSeleccionados.push(recursoCopia);
            actualizarRecursosSeleccionados();
        }
    }

    function eliminarRecurso(nombre) {
        recursosSeleccionados = recursosSeleccionados.filter(r => r.nombre !== nombre);
        actualizarRecursosSeleccionados();
    }





    function actualizarRecursosSeleccionados() {
        const tipo = document.getElementById('tipo').value;
        const esCompra = tipo === 'Orden de Compra';
        
        const tbody = document.querySelector('#tablaRecursosSeleccionados');
        tbody.innerHTML = recursosSeleccionados.map((r, index) => {
            const cantidad = parseFloat(r.cantidad || 1);
            const precio = parseFloat(r.precio || 0);
            const importe = (cantidad * precio).toFixed(2);
            r.importe = importe;

            return `
            <tr>
                <td align="center">${index + 1}</td>
                <td align="center">${r.codigo_s10}</td>
                <td align="center">${r.nombre}</td>
                <td align="center">${r.unidad}</td>
                <td align="center" class="celda-cantidad"><input type="number" min="1" value="${cantidad}" onchange="actualizarCantidad(${index}, this.value, 'cantidad')" style="width: 70px; padding: 4px;"></td>
                <td align="center"><input type="number" min="0" value="${precio}" onchange="actualizarCantidad(${index}, this.value, 'precio')" style="width: 70px; padding: 4px;"></td>
                <td align="center">${importe}</td>
                <td align="center"><button onclick="eliminarRecurso('${r.nombre}')" class="btn-buscar-recurso" style="background:#e74c3c;">X</button></td>
            </tr>
        `;
        }).join('');

        // Crear nuevo array filtrado para guardar solo lo que corresponde
        const recursosParaGuardar = recursosSeleccionados.map(r => {
            const recurso = { ...r };
            if (!esCompra) {
                delete recurso.cantidad;
            }
            return recurso;
        });
        console.log("JSON original:", JSON.stringify(recursosSeleccionados));
        console.log("JSON filtrado:", JSON.stringify(recursosParaGuardar));
        // Guardar el array limpio en el input hidden
        document.getElementById('recursosHidden').value = JSON.stringify(recursosParaGuardar);

        actualizarVisibilidadRecurso();
    }



    function actualizarCantidad(index, valor, campo) {
        recursosSeleccionados[index][campo] = parseFloat(valor) || 0;
        actualizarRecursosSeleccionados(); // vuelve a renderizar con importe actualizado
    }


    // Cerrar popup al hacer clic fuera
    document.getElementById('popupRecursos').addEventListener('click', function (e) {
        if (e.target === this) {
            cerrarPopupRecursos();
        }
    });

    // Navegación con teclado
    document.getElementById('searchRecurso').addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            cerrarPopupRecursos();
        }
    });

    // Mostrar/ocultar sección de recursos
    function actualizarVisibilidadRecurso() {
        const tipo = document.getElementById('tipo').value;

        const mostrarCantidad = (tipo === 'OC'); // solo mostrar si es OC

        // Mostrar u ocultar encabezado de columna
        const thCantidad = document.getElementById('columna-cantidad');
        if (thCantidad) {
            thCantidad.style.display = mostrarCantidad ? '' : 'none';
        }

        // Mostrar u ocultar todas las celdas de cantidad
        const celdasCantidad = document.querySelectorAll('.celda-cantidad');
        celdasCantidad.forEach(td => {
            td.style.display = mostrarCantidad ? '' : 'none';
        });
    }

    window.addEventListener('DOMContentLoaded', actualizarVisibilidadRecurso);
    document.getElementById('tipo').addEventListener('change', actualizarVisibilidadRecurso);
</script>

<script>
    // Relación área → autorizador por defecto
    // esto es pa realacionar las areas con autorizador
    const areaToAutorizador = {
        "Proyectos": "GLopez",
        "Marketing": "KLopez",
        "Postventa": "KOriuela",
        "Oficina": "FPacheco",
        "Contabilidad": "GTorres",
        "Legal": "KLopez",
        "Finanzas": "GLopez"
    };

    document.getElementById('area').addEventListener('change', function () {
        const areaSeleccionada = this.value;
        const autorizador = areaToAutorizador[areaSeleccionada] || "";

        document.getElementById('auth').value = autorizador;
    });
</script>
<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
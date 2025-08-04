/* getData.js */

const api = 'https://script.google.com/macros/s/AKfycbyYFCxasII7SAeVSLA_yeBwgBJiPMk_bK6N8y_AIhKNu6OSfFEs8goua3HbC3KK4Lk/exec';

/* --- variables de control --- */
let montoRestanteActual = null;          // se llenará tras la búsqueda
const montoInput    = document.getElementById('monto');
const submitBtn     = document.getElementById('submitBtn');

/* deshabilitamos “monto” y botón al cargar  */
montoInput.disabled = true;
submitBtn.disabled  = true;
submitBtn.style.opacity = '0.6';

/* validación en tiempo real de “monto”  */
montoInput.addEventListener('input', () => {
  const monto = parseFloat(montoInput.value) || 0;

  if (montoRestanteActual === null) return;

  if (monto > montoRestanteActual) {
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0.6';
    montoInput.setCustomValidity(`El monto no puede superar el monto restante: ${montoRestanteActual}`);
    montoInput.reportValidity();
  } else {
    submitBtn.disabled = false;
    submitBtn.style.opacity = '1';
    montoInput.setCustomValidity('');
  }
});

/* ------------------ BÚSQUEDA ------------------ */
function getdata() {
  const nroOrden = document.getElementById('orden').value.trim();
  if (!nroOrden) {
    alert("Por favor, ingresa un número de orden.");
    return;
  }

  const url = `${api}?orden=${encodeURIComponent(nroOrden)}`;

  // UI: mostrar spinner y limpiar
  const resultsContainer = document.getElementById('resultsContainer');
  const loadingSpinner   = document.getElementById('loadingSpinner');
  const searchResults    = document.getElementById('searchResults');
  resultsContainer.classList.add('show');
  loadingSpinner.style.display = 'block';
  searchResults.innerHTML = '';

  fetch(url)
    .then(r => { if (!r.ok) throw new Error("Error en el servidor"); return r.text(); })
    .then(text => {
      const responseData = JSON.parse(text);
      const registro = responseData.data;

      if (!registro) {
        throw new Error(`No se encontraron datos para la orden ${nroOrden}`);
      }

      /* ---- guardar monto restante y actualizar UI ---- */
      montoRestanteActual = parseFloat(registro.monto_restante || '0');

      // Si no hay saldo, bloqueamos campos y botón
      if (montoRestanteActual <= 0) {
        montoInput.disabled = true;
        submitBtn.disabled  = true;
        submitBtn.style.opacity = '0.6';
        alert("Esta orden ya está cancelada: el monto restante es 0. No se pueden realizar más pagos.");
      } else {
        montoInput.disabled = false;
        submitBtn.disabled  = false;
        submitBtn.style.opacity = '1';
      }

      /* ---- construir tabla ---- */
      const estadoClass  = montoRestanteActual === 0 ? 'status-activo' : 'status-pendiente';
      const estadoTexto  = montoRestanteActual === 0 ? 'Completado'    : 'Pendiente';

      searchResults.innerHTML = `
        <table class="search-results-table">
          <thead><tr><th>Campo</th><th>Valor</th></tr></thead>
          <tbody>
            <tr><td><strong>Número de Orden</strong></td><td>${nroOrden}</td></tr>
            <tr><td><strong>Socio Negocio</strong></td><td>${registro.socioNegocio || ''}</td></tr>
            <tr><td><strong>Recurso</strong></td><td>${registro.recurso || ''}</td></tr>
            <tr><td><strong>Estado</strong></td>
                <td><span class="status-badge ${estadoClass}">${estadoTexto}</span></td></tr>
            <tr><td><strong>Monto Total</strong></td><td>${registro.montoCotizacion || ''}</td></tr>
            <tr><td><strong>Monto Pagado</strong></td><td>${registro.monto_pagado || ''}</td></tr>
            <tr><td><strong>Monto Restante</strong></td><td>${registro.monto_restante || ''}</td></tr>
          </tbody>
        </table>`;
    })
    .catch(err => { alert(err.message); console.error(err); })
    .finally(() => { loadingSpinner.style.display = 'none'; });
}

/* ------------------ ENVÍO ------------------ */
function senddata() {
  const orden       = document.getElementById('orden').value.trim();
  const moneda      = document.getElementById('moneda').value.trim();
  const monto       = parseFloat(montoInput.value) || 0;
  const solicitante = document.getElementById('solicitante').value.trim();

  // Validaciones finales
  if (!orden || !moneda || !monto || !solicitante) {
    alert("Por favor, completa todos los campos requeridos.");
    return;
  }
  if (montoRestanteActual === null) {
    alert("Debes buscar la orden antes de enviar la solicitud.");
    return;
  }
  if (montoRestanteActual <= 0) {
    alert("La orden ya no tiene saldo disponible.");
    return;
  }
  if (monto > montoRestanteActual) {
    alert(`El monto a pagar (${monto}) supera el monto restante (${montoRestanteActual}).`);
    return;
  }

  const payload = new URLSearchParams({ orden, moneda, monto, solicitante });

  fetch(api, { method: 'POST', body: payload })
    .then(r => { if (!r.ok) throw new Error("Error en el servidor"); return r.text(); })
    .then(text => {
      console.log("Respuesta del servidor:", text);
      alert("Datos enviados correctamente.");
      // Opcional: resetear formulario
      document.getElementById('solicitudForm').reset();
      montoInput.disabled = true;
      submitBtn.disabled  = true;
      submitBtn.style.opacity = '0.6';
      montoRestanteActual = null;
      document.getElementById('resultsContainer').classList.remove('show');
    })
    .catch(err => { console.error(err); alert("Ocurrió un error al enviar los datos."); });
}

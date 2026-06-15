// ══════════════════════════════════════════════
//  SOPA DE LETRAS BÍBLICA — Lógica de interacción
// ══════════════════════════════════════════════

(function () {
  const grilla    = document.getElementById('grilla');
  const listaEl   = document.getElementById('lista');
  const marcador  = document.getElementById('marcador');
  const mensajeEl = document.getElementById('mensaje');
  const victoriaEl= document.getElementById('victoria');

  let arrastrandO  = false;
  let celdasSel    = [];
  let encontradas  = 0;
  const totalPal   = document.querySelectorAll('.palabra-item').length;

  // ── Helpers ───────────────────────────────────
  function celdaKey(r, c) { return `${r}-${c}`; }

  function celdasEnLinea(a, b) {
    // Solo permite selecciones en línea recta (8 direcciones)
    const dr = b.r - a.r;
    const dc = b.c - a.c;
    if (dr === 0 && dc === 0) return [a];
    if (dr !== 0 && dc !== 0 && Math.abs(dr) !== Math.abs(dc)) return null;

    const stepR = dr === 0 ? 0 : dr / Math.abs(dr);
    const stepC = dc === 0 ? 0 : dc / Math.abs(dc);
    const steps = Math.max(Math.abs(dr), Math.abs(dc));
    const celdas = [];
    for (let i = 0; i <= steps; i++) {
      celdas.push({ r: a.r + stepR * i, c: a.c + stepC * i });
    }
    return celdas;
  }

  function getCelda(r, c) {
    return grilla.querySelector(`.celda[data-r="${r}"][data-c="${c}"]`);
  }

  function limpiarSeleccion() {
    document.querySelectorAll('.celda.seleccionada').forEach(el => el.classList.remove('seleccionada'));
    celdasSel = [];
  }

  function mostrarMensaje(txt, color = 'var(--rojo-bib)') {
    mensajeEl.style.color = color;
    mensajeEl.textContent = txt;
    clearTimeout(mensajeEl._t);
    mensajeEl._t = setTimeout(() => { mensajeEl.textContent = ''; }, 1800);
  }

  // ── Highlight selección en tiempo real ────────
  function actualizarSeleccion(inicio, fin) {
    limpiarSeleccion();
    const linea = celdasEnLinea(inicio, fin);
    if (!linea) return;
    celdasSel = linea;
    linea.forEach(({ r, c }) => {
      const el = getCelda(r, c);
      if (el && !el.classList.contains('encontrada')) el.classList.add('seleccionada');
    });
  }

  // ── Enviar selección al servidor ───────────────
  async function verificarSeleccion() {
    if (celdasSel.length < 2) { limpiarSeleccion(); return; }

    const body = new URLSearchParams({ celdas: JSON.stringify(celdasSel) });
    const res  = await fetch(window.location.href, { method: 'POST', body });
    const data = await res.json();

    if (data.encontrada) {
      // Marcar celdas como encontradas
      data.encontrada.celdas.forEach(({ r, c }) => {
        const el = getCelda(r, c);
        if (el) { el.classList.remove('seleccionada'); el.classList.add('encontrada'); }
      });

      // Marcar palabra en la lista
      const itemEl = listaEl.querySelector(`[data-palabra="${data.encontrada.palabra}"]`);
      if (itemEl && !itemEl.classList.contains('hallada')) {
        itemEl.classList.add('hallada');
        encontradas++;
        marcador.textContent = encontradas;
        mostrarMensaje(`✦ ¡${data.encontrada.palabra}! ✦`, '#3A8010');

        if (encontradas >= totalPal) {
          setTimeout(() => victoriaEl.classList.remove('hidden'), 600);
        }
      }
    } else {
      mostrarMensaje('Sigue buscando...');
    }

    limpiarSeleccion();
  }

  // ── Eventos de ratón ───────────────────────────
  let inicio = null;

  grilla.addEventListener('mousedown', e => {
    const c = e.target.closest('.celda');
    if (!c) return;
    e.preventDefault();
    arrastrandO = true;
    inicio = { r: +c.dataset.r, c: +c.dataset.c };
    limpiarSeleccion();
    c.classList.add('seleccionada');
    celdasSel = [inicio];
  });

  grilla.addEventListener('mousemove', e => {
    if (!arrastrandO || !inicio) return;
    const c = e.target.closest('.celda');
    if (!c) return;
    const fin = { r: +c.dataset.r, c: +c.dataset.c };
    actualizarSeleccion(inicio, fin);
  });

  document.addEventListener('mouseup', () => {
    if (arrastrandO) { arrastrandO = false; verificarSeleccion(); inicio = null; }
  });

  // ── Eventos táctiles ───────────────────────────
  grilla.addEventListener('touchstart', e => {
    const t = e.touches[0];
    const el = document.elementFromPoint(t.clientX, t.clientY)?.closest('.celda');
    if (!el) return;
    e.preventDefault();
    arrastrandO = true;
    inicio = { r: +el.dataset.r, c: +el.dataset.c };
    limpiarSeleccion();
    el.classList.add('seleccionada');
    celdasSel = [inicio];
  }, { passive: false });

  grilla.addEventListener('touchmove', e => {
    if (!arrastrandO || !inicio) return;
    e.preventDefault();
    const t = e.touches[0];
    const el = document.elementFromPoint(t.clientX, t.clientY)?.closest('.celda');
    if (!el) return;
    const fin = { r: +el.dataset.r, c: +el.dataset.c };
    actualizarSeleccion(inicio, fin);
  }, { passive: false });

  grilla.addEventListener('touchend', () => {
    if (arrastrandO) { arrastrandO = false; verificarSeleccion(); inicio = null; }
  });

})();

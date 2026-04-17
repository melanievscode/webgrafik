document.addEventListener('DOMContentLoaded', () => {
  if (window.AOS) AOS.init({ once: true, duration: 700 });

  const calcForm = document.querySelector('#calc-form');
  if (calcForm) {
    const metros = document.querySelector('#metros');
    const material = document.querySelector('#material');
    const complejidad = document.querySelector('#complejidad');
    const totalEl = document.querySelector('#calc-total');
    const recommendationEl = document.querySelector('#ia-recomendacion');

    const recs = {
      premium: 'Material premium recomendado para máxima durabilidad.',
      estandar: 'Material estándar ideal para equilibrio costo/calidad.',
      eco: 'Material eco recomendado para campañas sostenibles.'
    };

    const factors = {
      premium: 30,
      estandar: 20,
      eco: 24,
      baja: 1,
      media: 1.25,
      alta: 1.6
    };

    const updateTotal = () => {
      const m = parseFloat(metros.value || '0');
      const materialPrice = factors[material.value] ?? 20;
      const complexityFactor = factors[complejidad.value] ?? 1;
      const total = m * materialPrice * complexityFactor;
      totalEl.textContent = `$${total.toFixed(2)}`;

      if (m > 50) {
        recommendationEl.textContent = 'IA: por volumen alto, sugerimos producir en lotes para ahorro.';
      } else if (complejidad.value === 'alta') {
        recommendationEl.textContent = 'IA: diseño complejo, considera prueba de impresión previa.';
      } else {
        recommendationEl.textContent = `IA: ${recs[material.value]}`;
      }
    };

    ['input', 'change'].forEach(evt => calcForm.addEventListener(evt, updateTotal));
    updateTotal();
  }

  const sublimacionToggle = document.querySelector('#servicio_tipo');
  const metroGroup = document.querySelector('#metros_group');
  if (sublimacionToggle && metroGroup) {
    const toggle = () => {
      const selected = sublimacionToggle.options[sublimacionToggle.selectedIndex];
      const type = (selected?.dataset?.type || '').toLowerCase();
      metroGroup.classList.toggle('d-none', type !== 'sublimación');
    };
    sublimacionToggle.addEventListener('change', toggle);
    toggle();
  }
});

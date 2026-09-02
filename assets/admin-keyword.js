(function () {
  const admin = window.BALOA_Admin;

  admin.updateKeywordPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'keyword' || !admin.state.lastDashboardResult) return;

    const details = admin.state.lastDashboardResult.keyword?.details || {};
    const target = details.keyword || '—';
    const density = typeof details.density !== 'undefined' ? parseFloat(details.density) : 0;

    state.keywordDensity = density;
    state.keywordDensityStroke = Math.min(100, Math.max(0, (density / 3.0) * 100));

    admin.mapKeywordDensityStatus(state, density, target);
    admin.mapKeywordPlacements(state);
  };

  admin.mapKeywordDensityStatus = function (state, density, target) {
    if (density < 0.5) {
      state.keywordDensityColor = 'var(--orange)';
      state.keywordDensityStatus = 'Suboptimizada (Baja)';
      state.keywordDensityDesc = `La densidad es menor al mínimo (0.5%). Intenta mencionar <strong>"${admin.escHtml(target)}"</strong> más veces de forma natural.`;
    } else if (density <= 2.8) {
      state.keywordDensityColor = 'var(--green)';
      state.keywordDensityStatus = 'Óptima (Saludable)';
      state.keywordDensityDesc = `¡Excelente! La proporción de uso para <strong>"${admin.escHtml(target)}"</strong> está en el rango recomendado (0.5% - 2.8%).`;
    } else {
      state.keywordDensityColor = 'var(--red)';
      state.keywordDensityStatus = 'Sobreoptimizada (Exceso)';
      state.keywordDensityDesc = `<strong>¡Cuidado!</strong> Has repetido demasiado la palabra clave <strong>"${admin.escHtml(target)}"</strong>. Sugerimos usar sinónimos.`;
    }
  };

  admin.mapKeywordPlacements = function (state) {
    const failedCheckIds = (state.globalProblems || []).map(c => c.id);
    const placements = [
      { id: 'kw_title', name: 'Título SEO (<title>)', desc: 'Presencia en la etiqueta de título principal de la pestaña.' },
      { id: 'kw_h1', name: 'Encabezado Principal (H1)', desc: 'Presencia en el título de la página visible en el post.' },
      { id: 'kw_meta_description', name: 'Meta Descripción', desc: 'Presencia en la descripción del fragmento SERP.' },
      { id: 'kw_first_paragraph', name: 'Primer Párrafo (Introducción)', desc: 'Presencia dentro de los primeros 100 caracteres del texto.' },
      { id: 'kw_h2', name: 'Subencabezados (H2)', desc: 'Mención en al menos una sección intermedia del post.' },
      { id: 'kw_url', name: 'Dirección URL (Slug)', desc: 'Presencia en la ruta web permanente de la página.' }
    ];
    state.keywordPlacements = placements.map(item => ({
      ...item,
      failed: failedCheckIds.includes(item.id)
    }));
  };
})();

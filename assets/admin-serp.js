(function () {
  const admin = window.BALOA_Admin;

  admin.updateSerpPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'metatags' || !admin.state.lastDashboardResult) return;

    const d = admin.state.lastDashboardResult;
    const meta = d.metatags || {};
    const details = meta.details || {};
    const checks = meta.checks || [];

    let domain = 'tudominio.com';
    let path = '/';
    try {
      if (d.url) {
        const parsed = new URL(d.url);
        domain = parsed.hostname;
        path = parsed.pathname + parsed.search;
      }
    } catch(e) {}

    let hasViewport = true;
    let isIndexable = true;
    let canonicalMatches = true;

    checks.forEach(c => {
      if (c.id === 'meta_viewport' && c.severity === 'error') hasViewport = false;
      if (c.id === 'meta_robots' && c.severity === 'error') isIndexable = false;
      if (c.id === 'meta_canonical' && c.severity === 'error') canonicalMatches = false;
    });

    state.serpDomain = domain;
    state.serpSlug = path !== '/' ? ' › ' + path.replace(/^\/|\/$/g, '') : '';
    state.serpTitle = details.title || 'Falta etiqueta <title>';
    state.serpDesc = details.desc || 'Falta etiqueta Meta Description.';
    
    state.indexabilityItems = [
      {
        label: 'Meta Robots (Indexabilidad)',
        success: isIndexable,
        msgSuccess: '✓ Rastreo Permitido (index)',
        msgFail: '✗ Bloqueado por robots (noindex)'
      },
      {
        label: 'Enlace Canónico (Canonical)',
        success: canonicalMatches,
        msgSuccess: '✓ Canonical configurado correctamente',
        msgFail: '⚠️ Canonical ausente o no coincide con la URL'
      },
      {
        label: 'Vista Adaptativa (Viewport)',
        success: hasViewport,
        msgSuccess: '✓ Adaptable a móviles (viewport activo)',
        msgFail: '✗ Falta meta viewport (no amigable a móviles)'
      }
    ];
  };
})();

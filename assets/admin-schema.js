(function () {
  const admin = window.BALOA_Admin;

  admin.formatJSONNode = function (obj, indent) {
    if (typeof obj !== 'object' || obj === null) {
      return typeof obj === 'string'
        ? `<span style="color:#4ade80;">"${admin.escHtml(obj)}"</span>`
        : `<span style="color:#fb923c;">${admin.escHtml(obj)}</span>`;
    }
    const space = '&nbsp;'.repeat(indent * 2);
    if (Array.isArray(obj)) {
      if (obj.length === 0) return '[]';
      const items = obj.map(item => space + '&nbsp;&nbsp;' + admin.formatJSONNode(item, indent + 1));
      return `[\n${items.join(',\n')}\n${space}]`;
    }
    const keys = Object.keys(obj);
    if (keys.length === 0) return '{}';
    const fields = keys.map(key => {
      const color = key.startsWith('@') ? '#c084fc' : '#38bdf8';
      const keyHtml = `<span style="color:${color}; font-weight:bold;">"${admin.escHtml(key)}"</span>`;
      return `${space}&nbsp;&nbsp;${keyHtml}: ${admin.formatJSONNode(obj[key], indent + 1)}`;
    });
    return `{\n${fields.join(',\n')}\n${space}}`;
  };

  admin.updateSchemaPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'schema' || !admin.state.lastDashboardResult) return;

    const schemas = admin.state.lastDashboardResult.schema?.details?.schemas || [];
    state.schemasList = schemas;

    const map = {
      Article: { label: 'Artículo (Google Article)', found: false, missing: [] },
      WebSite: { label: 'Cuadro de búsqueda (Sitelinks Searchbox)', found: false, missing: [] },
      LocalBusiness: { label: 'Negocio Local (Local Business)', found: false, missing: [] },
      FAQPage: { label: 'Preguntas Frecuentes (FAQ Rich Snippet)', found: false, missing: [] }
    };

    schemas.forEach(s => {
      if (map[s.type]) {
        map[s.type].found = true;
        map[s.type].missing = s.missing || [];
      }
    });

    state.schemaEligibility = Object.values(map).filter(item => item.found);
  };
})();

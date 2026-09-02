window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateSchemaPreview = function () {
    const $panel = $('#baloa-schema-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'schema' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const schemaData = d.schema || {};
    const details = schemaData.details || {};
    const schemas = details.schemas || [];

    // 1. Renderizar Visor JSON-LD Interactivo
    const $visualizer = $('#baloa-schema-entities-tree');
    $visualizer.empty();

    if (schemas.length === 0) {
      $visualizer.html('<div style="color:var(--text-muted); font-size:12px; font-style:italic; padding:12px;">No se detectó marcado estructurado JSON-LD en esta página.</div>');
    } else {
      schemas.forEach(function(schema, idx) {
        const rawData = schema.raw || {};
        const type = schema.type || 'Desconocido';
        
        let schemaHtml = '<div style="margin-bottom:14px; border-bottom:1px dashed var(--border); padding-bottom:10px;">' +
          '<div style="font-weight:bold; color:#38bdf8; margin-bottom:6px;">Entidad #' + (idx + 1) + ': ' + admin.escHtml(type) + '</div>' +
          '<div style="padding-left:12px; font-family:monospace; line-height:1.4;">' +
            formatJSONNode(rawData, 0) +
          '</div>' +
        '</div>';
        
        $visualizer.append(schemaHtml);
      });
    }

    // Helper para formatear nodos JSON de forma bonita
    function formatJSONNode(obj, indent) {
      let html = '';
      const space = '&nbsp;'.repeat(indent * 2);
      
      if (typeof obj !== 'object' || obj === null) {
        if (typeof obj === 'string') {
          return '<span style="color:#4ade80;">"' + admin.escHtml(obj) + '"</span>';
        } else {
          return '<span style="color:#fb923c;">' + admin.escHtml(obj) + '</span>';
        }
      }

      if (Array.isArray(obj)) {
        if (obj.length === 0) return '[]';
        html += '[\n';
        obj.forEach(function(item, idx) {
          html += space + '&nbsp;&nbsp;' + formatJSONNode(item, indent + 1) + (idx < obj.length - 1 ? ',' : '') + '\n';
        });
        html += space + ']';
        return html;
      }

      // Objeto asociativo
      const keys = Object.keys(obj);
      if (keys.length === 0) return '{}';
      
      html += '{\n';
      keys.forEach(function(key, idx) {
        const val = obj[key];
        const colorKey = key.startsWith('@') ? '#c084fc' : '#38bdf8';
        html += space + '&nbsp;&nbsp;<span style="color:' + colorKey + '; font-weight:bold;">"' + admin.escHtml(key) + '"</span>: ' + formatJSONNode(val, indent + 1) + (idx < keys.length - 1 ? ',' : '') + '\n';
      });
      html += space + '}';
      return html;
    }

    // 2. Renderizar Elegibilidad de Google Rich Results
    const $eligibilityList = $('#baloa-schema-eligibility-list');
    $eligibilityList.empty();

    // Mapear elegibilidades encontradas en base a los schemas analizados
    const eligibilityMap = {
      'Article': { label: 'Artículo (Google Article)', found: false, missing: [] },
      'WebSite': { label: 'Cuadro de búsqueda (Sitelinks Searchbox)', found: false, missing: [] },
      'LocalBusiness': { label: 'Negocio Local (Local Business)', found: false, missing: [] },
      'FAQPage': { label: 'Preguntas Frecuentes (FAQ Rich Snippet)', found: false, missing: [] }
    };

    schemas.forEach(function(schema) {
      const type = schema.type;
      if (eligibilityMap[type]) {
        eligibilityMap[type].found = true;
        eligibilityMap[type].missing = schema.missing || [];
      }
    });

    let renderedAny = false;
    Object.keys(eligibilityMap).forEach(function(type) {
      const item = eligibilityMap[type];
      if (item.found) {
        renderedAny = true;
        const isEligible = item.missing.length === 0;
        const color = isEligible ? 'color:var(--green);' : 'color:var(--red);';
        const icon = isEligible ? '🟢' : '🟡';
        const statusText = isEligible 
          ? '✓ Elegible para Snippet Enriquecido' 
          : '⚠️ Campos omitidos: ' + admin.escHtml(item.missing.join(', '));

        const html = '<div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:10px 12px; display:flex; flex-direction:column; gap:4px;">' +
          '<span style="font-size:11px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">' + admin.escHtml(item.label) + '</span>' +
          '<span style="font-size:12px; ' + color + '">' + icon + ' ' + statusText + '</span>' +
        '</div>';
        $eligibilityList.append(html);
      }
    });

    if (!renderedAny) {
      $eligibilityList.html(
        '<div style="background:var(--bg-primary); border:1px dashed var(--border); border-radius:6px; padding:16px; text-align:center; color:var(--text-muted); font-size:12px;">' +
          'No se detectaron entidades compatibles con Rich Results comunes (Article, LocalBusiness, FAQ). Agrega el esquema adecuado.' +
        '</div>'
      );
    }
  };
});

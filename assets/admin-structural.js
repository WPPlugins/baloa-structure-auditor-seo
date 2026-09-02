window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateStructuralPreview = function () {
    const $panel = $('#baloa-structural-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'html' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const htmlData = d.html || {};
    const details = htmlData.details || {};

    // 1. Actualizar Densidad Semántica (Gauge)
    const ratio = typeof details.semantic_ratio !== 'undefined' ? parseFloat(details.semantic_ratio) : 100;
    const divs = details.div_count || 0;
    const spans = details.span_count || 0;
    
    // El stroke-dasharray del circulo SVG va de 0 a 100
    $('#baloa-semantic-gauge-path').css('stroke-dasharray', ratio + ', 100');
    $('#baloa-semantic-ratio-val').text(Math.round(ratio));

    // Determinar color de barra según ratio
    let strokeColor = '#06b6d4'; // Cyan por defecto (óptimo)
    if (ratio < 15) {
      strokeColor = '#ef4444'; // Rojo (crítico)
    } else if (ratio < 40) {
      strokeColor = '#f59e0b'; // Naranja (advertencia)
    }
    $('#baloa-semantic-gauge-path').attr('stroke', strokeColor);

    let semanticCount = 0;
    ['header', 'main', 'footer', 'section', 'article'].forEach(function(tag) {
      if (details[tag]) semanticCount += details[tag].count;
    });

    $('#baloa-semantic-ratio-desc').html(
      '<strong>' + semanticCount + '</strong> etiquetas semánticas frente a ' +
      '<strong>' + divs + '</strong> divs y ' +
      '<strong>' + spans + '</strong> spans.'
    );

    // 2. Renderizar Esquema de Encabezados (Outline Tree)
    const $treeContainer = $('#baloa-headings-tree-container');
    $treeContainer.empty();

    const headingOrder = details.heading_order || [];
    if (headingOrder.length === 0) {
      $treeContainer.html('<div style="color:var(--text-muted); font-size:12px; font-style:italic; padding:12px;">Esta página no tiene etiquetas de encabezado.</div>');
      return;
    }

    const levelMap = { 'h1': 1, 'h2': 2, 'h3': 3, 'h4': 4, 'h5': 5, 'h6': 6 };
    let prevLevel = 0;

    headingOrder.forEach(function (h) {
      const tag = (h.tag || '').toLowerCase();
      const text = h.text ? h.text.trim() : '';
      const level = levelMap[tag] || 2;
      const indent = (level - 1) * 20;

      let isJump = false;
      if (prevLevel > 0 && level > prevLevel + 1) {
        isJump = true;
      }

      let headingHtml = '';
      const isEmpty = text === '';
      const displayTag = tag.toUpperCase();
      const displayText = isEmpty ? '[Encabezado vacío]' : admin.escHtml(text);

      let cardStyles = 'display:flex; align-items:center; gap:8px; padding:6px 12px; border-radius:6px; border:1px solid var(--border); background:var(--bg-primary); font-size:12px;';
      let tagBadgeStyles = 'background:var(--bg-secondary); border:1px solid var(--border); border-radius:4px; padding:2px 6px; font-weight:800; color:var(--text-secondary);';
      let textStyles = 'color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; flex-grow:1;';

      if (isEmpty) {
        cardStyles += ' border-color:rgba(239, 68, 68, 0.4); background:rgba(239, 68, 68, 0.05);';
        textStyles += ' color:#ef4444; font-style:italic;';
      }

      if (isJump) {
        cardStyles += ' border-color:#ef4444; background:rgba(239, 68, 68, 0.1);';
      }

      headingHtml += '<div style="margin-left:' + indent + 'px; ' + cardStyles + '">';
      headingHtml += '<span style="' + tagBadgeStyles + '">' + displayTag + '</span>';
      headingHtml += '<span style="' + textStyles + '" title="' + (isEmpty ? '' : admin.escHtml(text)) + '">' + displayText + '</span>';
      
      if (isJump) {
        headingHtml += '<span style="color:#ef4444; font-weight:bold; font-size:10px; text-transform:uppercase; display:inline-flex; align-items:center; gap:3px;">⚠️ Salto</span>';
      }
      if (isEmpty) {
        headingHtml += '<span style="color:#ef4444; font-weight:bold; font-size:10px; text-transform:uppercase; display:inline-flex; align-items:center; gap:3px;">⚠️ Vacío</span>';
      }

      headingHtml += '</div>';

      $treeContainer.append(headingHtml);
      prevLevel = level;
    });
  };
});

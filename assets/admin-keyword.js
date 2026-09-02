window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateKeywordPreview = function () {
    const $panel = $('#baloa-keyword-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'keyword' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const kwData = d.keyword || {};
    const details = kwData.details || {};
    const targetKeyword = details.keyword || '—';
    const density = typeof details.density !== 'undefined' ? parseFloat(details.density) : 0;

    // 1. Density Gauge update
    $('#baloa-keyword-density-val').text(density.toFixed(2));
    
    // SVG stroke-dasharray (scale 3% density to 100% stroke)
    const strokeDash = Math.min(100, Math.max(0, (density / 3.0) * 100));
    $('#baloa-keyword-density-circle').css('stroke-dasharray', strokeDash + ', 100');

    const $status = $('#baloa-keyword-density-status');
    const $desc = $('#baloa-keyword-density-desc');
    let strokeColor = '#eab308'; // Amarillo

    if (density < 0.5) {
      strokeColor = '#f59e0b'; // Naranja
      $status.text('Suboptimizada (Baja)').css('color', 'var(--orange)');
      $desc.html('La densidad de palabra clave es menor al mínimo recomendado (0.5%). Intenta mencionar <strong>"' + admin.escHtml(targetKeyword) + '"</strong> de forma natural más veces en el cuerpo del texto.');
    } else if (density <= 2.8) {
      strokeColor = '#10b981'; // Verde
      $status.text('Óptima (Saludable)').css('color', 'var(--green)');
      $desc.html('¡Excelente! La proporción de uso para <strong>"' + admin.escHtml(targetKeyword) + '"</strong> está en el rango recomendado (0.5% - 2.8%) para evitar penalizaciones.');
    } else {
      strokeColor = '#ef4444'; // Rojo
      $status.text('Sobreoptimizada (Peligro CLS/Stuffing)').css('color', 'var(--red)');
      $desc.html('<strong>¡Cuidado!</strong> Has repetido demasiado la palabra clave <strong>"' + admin.escHtml(targetKeyword) + '"</strong>. Te sugerimos reescribir algunos párrafos utilizando sinónimos.');
    }
    $('#baloa-keyword-density-circle').attr('stroke', strokeColor);

    // 2. Placements Checklist Update
    const failedChecks = admin.state.globalProblems || [];
    const failedCheckIds = failedChecks.map(c => c.id);

    const placements = [
      { id: 'kw_title', name: 'Título SEO (<title>)', desc: 'Presencia en la etiqueta de título principal de la pestaña.' },
      { id: 'kw_h1', name: 'Encabezado Principal (H1)', desc: 'Presencia en el título de la página visible en el post.' },
      { id: 'kw_meta_description', name: 'Meta Descripción', desc: 'Presencia en la descripción del fragmento SERP.' },
      { id: 'kw_first_paragraph', name: 'Primer Párrafo (Introducción)', desc: 'Presencia dentro de los primeros 100 caracteres del texto.' },
      { id: 'kw_h2', name: 'Subencabezados (H2)', desc: 'Mención en al menos una sección intermedia del post.' },
      { id: 'kw_url', name: 'Dirección URL (Slug)', desc: 'Presencia en la ruta web permanente de la página.' }
    ];

    const $list = $('#baloa-keyword-placements-list');
    $list.empty();

    placements.forEach(item => {
      const isFailed = failedCheckIds.includes(item.id);
      const row = $('<div>').css({
        'display': 'flex',
        'align-items': 'center',
        'justify-content': 'space-between',
        'padding': '10px 12px',
        'background': 'var(--bg-primary)',
        'border': '1px solid var(--border)',
        'border-radius': '6px',
        'font-size': '12px'
      });

      const left = $('<div>').css('display', 'flex').css('flex-direction', 'column').html(
        '<span style="font-weight:700; color:var(--text-primary);">' + item.name + '</span>' +
        '<span style="font-size:10px; color:var(--text-muted);">' + item.desc + '</span>'
      );

      let statusBadge = '';
      if (isFailed) {
        statusBadge = '<span style="background:rgba(239,68,68,0.1); color:var(--red); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">⚠️ No Encontrada</span>';
      } else {
        statusBadge = '<span style="background:rgba(16,185,129,0.1); color:var(--green); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">✓ Presente</span>';
      }

      const right = $('<div>').html(statusBadge);

      row.append(left).append(right);
      $list.append(row);
    });
  };
});

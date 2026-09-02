window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateSerpPreview = function () {
    const $panel = $('#baloa-serp-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'metatags' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const meta = d.metatags || {};
    const details = meta.details || {};

    const title = details.title || '';
    const desc = details.desc || '';
    const rawUrl = d.url || '';

    let domain = 'tudominio.com';
    let path = '/';
    try {
      if (rawUrl) {
        const parsed = new URL(rawUrl);
        domain = parsed.hostname;
        path = parsed.pathname + parsed.search;
      }
    } catch(e) {}

    // Actualizar campos
    $('.google-domain').text(domain);
    $('.google-slug').text(path !== '/' ? ' › ' + path.replace(/^\/|\/$/g, '') : '');
    $('.google-title-line').text(title || 'Falta etiqueta <title>');
    $('.google-desc-line').text(desc || 'Falta etiqueta Meta Description.');

    // 2. Renderizar Salud de Indexación
    const $statusList = $('#baloa-indexability-status-list');
    $statusList.empty();

    const checks = meta.checks || [];
    
    // Buscar estados específicos en los checks de metatags
    let hasViewport = true;
    let isIndexable = true;
    let canonicalMatches = true;

    checks.forEach(function(c) {
      if (c.id === 'meta_viewport' && c.severity === 'error') {
        hasViewport = false;
      }
      if (c.id === 'meta_robots' && c.severity === 'error') {
        isIndexable = false;
      }
      if (c.id === 'meta_canonical' && c.severity === 'error') {
        canonicalMatches = false;
      }
    });

    const items = [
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

    items.forEach(function(item) {
      const cls = item.success ? 'color:var(--green); font-weight:bold;' : 'color:var(--red); font-weight:bold;';
      const icon = item.success ? '🟢' : '🔴';
      const statusHtml = '<div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:10px 12px; display:flex; flex-direction:column; gap:4px;">' +
        '<span style="font-size:11px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">' + admin.escHtml(item.label) + '</span>' +
        '<span style="font-size:13px; ' + cls + '">' + icon + ' ' + admin.escHtml(item.success ? item.msgSuccess : item.msgFail) + '</span>' +
      '</div>';
      $statusList.append(statusHtml);
    });
  };

  // Manejador para cambiar de dispositivo en el simulador
  $(document).on('click', '.serp-tab', function() {
    $('.serp-tab').removeClass('active').css('color', 'var(--text-muted)');
    $(this).addClass('active').css('color', 'var(--text-primary)');

    const device = $(this).data('device');
    const $box = $('#baloa-google-snippet-box');

    if (device === 'mobile') {
      $box.removeClass('google-desktop-view').css({
        'max-width': '360px',
        'padding': '12px',
        'border-radius': '8px',
        'box-shadow': '0 2px 8px rgba(0,0,0,0.1)'
      });
      $('.google-title-line').css('font-size', '17px');
      $('.google-url-line').css('font-size', '11px');
      $('.google-desc-line').css('font-size', '13px');
    } else {
      $box.addClass('google-desktop-view').css({
        'max-width': '600px',
        'padding': '16px',
        'border-radius': '6px',
        'box-shadow': 'none'
      });
      $('.google-title-line').css('font-size', '20px');
      $('.google-url-line').css('font-size', '12px');
      $('.google-desc-line').css('font-size', '14px');
    }
  });
});

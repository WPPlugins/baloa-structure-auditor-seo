/* global BALOA, jQuery */
window.BALOA_Admin = window.BALOA_Admin || {};
jQuery(function ($) {
  const admin = window.BALOA_Admin;

  admin.renderEntitiesMap = function () {
    const $container = $('#baloa-entities-map-container');
    if (!$container.length) return;

    const res = admin.state.lastDashboardResult;
    if (!res) {
      $container.html('<div style="grid-column: span 2; text-align:center; padding:40px; color:var(--text-muted);">Realiza un análisis primero para ver el mapa de autoridad temática.</div>');
      return;
    }

    // Grab entities details from the Pro entities analyzer key
    const entities = res.entities || {};
    const details = entities.details || {};

    if (!details.niche) {
      $container.html('<div style="grid-column: span 2; text-align:center; padding:40px; color:var(--text-muted);">No se detectaron datos de entidades semánticas para esta página.</div>');
      return;
    }

    const present = details.present || [];
    const missing = details.missing || [];
    const nicheName = details.niche_name || 'Nicho General';
    const coveragePct = Math.round((details.coverage || 0) * 100);
    const owlTips = details.all_owl_tips || {};

    // 1. Update Niche Header
    $('#baloa-entities-niche-badge').text('Nicho: ' + nicheName);

    // 2. Update stability circle and score
    $('#baloa-entities-stability-val').text(coveragePct);
    $('#baloa-entities-stability-circle').attr('stroke-dasharray', coveragePct + ', 100');

    let stabilityColor = 'var(--red)';
    let stabilityText = 'Muro Críticamente Inestable ⚠️';
    if (coveragePct >= 80) {
      stabilityColor = 'var(--green)';
      stabilityText = 'Muro Sólido & Estable ✓';
    } else if (coveragePct >= 40) {
      stabilityColor = 'var(--orange)';
      stabilityText = 'Estabilidad Aceptable (Mejorable)';
    }

    $('#baloa-entities-stability-circle').attr('stroke', stabilityColor);
    $('#baloa-entities-stability-status').text(stabilityText).css('color', stabilityColor);

    // 3. Render Wall Grid
    const $grid = $('#baloa-entities-wall-grid');
    $grid.empty();

    const renderBrick = (name, isPresent) => {
      const brick = $('<div>').text(name).css({
        'padding': '14px 10px',
        'border-radius': '6px',
        'font-size': '11px',
        'font-weight': 'bold',
        'text-align': 'center',
        'cursor': 'pointer',
        'transition': 'all 0.2s ease',
        'user-select': 'none'
      });

      if (isPresent) {
        brick.css({
          'background': 'linear-gradient(135deg, #10b981, #059669)',
          'color': '#ffffff',
          'border': '1px solid #047857',
          'box-shadow': '0 2px 4px rgba(16, 185, 129, 0.2)'
        });
      } else {
        brick.css({
          'background': 'rgba(239, 68, 68, 0.05)',
          'color': 'var(--text-muted)',
          'border': '1px dashed rgba(239, 68, 68, 0.4)',
        });
      }

      // Hover dynamic states
      brick.hover(
        function() {
          $(this).css({
            'transform': 'translateY(-2px)',
            'box-shadow': isPresent ? '0 4px 8px rgba(16, 185, 129, 0.3)' : '0 4px 8px rgba(239, 68, 68, 0.15)'
          });
        },
        function() {
          $(this).css({
            'transform': 'none',
            'box-shadow': isPresent ? '0 2px 4px rgba(16, 185, 129, 0.2)' : 'none'
          });
        }
      );

      // Onclick event inside grid
      brick.on('click', function() {
        $grid.children().css('outline', 'none');
        $(this).css('outline', '2px solid var(--accent-purple)');

        const $detail = $('#baloa-entities-brick-detail');
        $detail.empty();

        if (isPresent) {
          $detail.html(
            '<div style="text-align:center; padding:12px;">' +
              '<span style="font-size:24px; display:block; margin-bottom:8px;">🧱</span>' +
              '<strong style="color:var(--green); font-size:14px; display:block; margin-bottom:6px;">Ladrillo Colocado: ' + admin.escHtml(name.toUpperCase()) + '</strong>' +
              '<p style="color:var(--text-secondary); margin:0;">Este concepto ya está presente en tu artículo. Aporta solidez semántica al nicho.</p>' +
            '</div>'
          );
        } else {
          const tip = owlTips[name] || 'Integra este concepto en tu post para mejorar la relevancia temática general.';
          $detail.html(
            '<div>' +
              '<strong style="color:var(--red); font-size:13px; display:block; margin-bottom:6px;">Ladrillo Faltante: ' + admin.escHtml(name.toUpperCase()) + '</strong>' +
              '<p style="color:var(--text-secondary); line-height:1.4; margin-bottom:12px;">Google espera ver este término en una guía experta sobre el tema. Agrega este ladrillo para cerrar brechas de conocimiento.</p>' +
              '<div style="padding:10px; background:rgba(245,158,11,0.08); border-left:3px solid var(--orange); border-radius:4px; font-style:italic; font-size:11px; color:var(--text-primary);">' +
                admin.escHtml(tip) +
              '</div>' +
            '</div>'
          );
        }
      });

      $grid.append(brick);
    };

    // Render present bricks first
    present.forEach(term => renderBrick(term, true));
    // Render missing bricks next
    missing.forEach(term => renderBrick(term, false));
  };
});

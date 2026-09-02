window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateLinksPreview = function () {
    const $panel = $('#baloa-links-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'links' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const linksData = d.links || {};
    const details = linksData.details || {};
    const linkDetails = details.links || {};

    const internalSample = linkDetails.internal_sample || [];
    const externalSample = linkDetails.external_sample || [];
    const notextSample = linkDetails.notext_sample || [];

    const totalCount = (linkDetails.internal_count || 0) + (linkDetails.external_count || 0);
    $('#baloa-links-total-summary').text(
      totalCount + ' enlace(s) detectado(s) (' + 
      (linkDetails.internal_count || 0) + ' internos, ' + 
      (linkDetails.external_count || 0) + ' externos)'
    );

    // Combine samples for inventory table
    const allLinks = [];
    internalSample.forEach(l => { allLinks.push({ ...l, origin: 'interno' }); });
    externalSample.forEach(l => { allLinks.push({ ...l, origin: 'externo' }); });

    // Populate inventory table
    const $tbody = $('#baloa-links-inventory-tbody');
    $tbody.empty();

    const brokenResults = (details.broken_links && details.broken_links.results) || {};

    if (allLinks.length === 0) {
      $tbody.html('<tr><td colspan="4" style="text-align:center; padding:20px; color:var(--text-muted);">No se encontraron enlaces en esta página.</td></tr>');
    } else {
      allLinks.forEach(link => {
        const tr = $('<tr>').css('border-bottom', '1px solid var(--border)');
        
        // Anchor text
        const anchorText = link.text ? admin.escHtml(link.text) : '<span style="color:var(--red); font-style:italic;">[Sin texto / Imagen]</span>';
        const tdAnchor = $('<td>').html(anchorText).css('padding', '10px 4px');
        
        // Type Badge
        const isInternal = link.origin === 'interno';
        const badgeStyle = isInternal
          ? 'background:rgba(59,130,246,0.1); color:#3b82f6; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;'
          : 'background:rgba(168,85,247,0.1); color:#a855f7; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;';
        const tdType = $('<td>').css('padding', '10px 4px').html(
          '<span style="' + badgeStyle + '">' + (isInternal ? 'Interno' : 'Externo') + '</span>'
        );

        // Destination URL
        const truncatedHref = link.href.length > 40 ? link.href.substring(0, 37) + '...' : link.href;
        const tdDest = $('<td>').css('padding', '10px 4px').html(
          '<a href="' + admin.escHtml(link.href) + '" target="_blank" style="color:var(--text-secondary); text-decoration:underline;" title="' + admin.escHtml(link.href) + '">' + admin.escHtml(truncatedHref) + '</a>'
        );

        // HTTP Status Badge
        let statusBadge = '<span style="color:var(--text-muted); font-size:11px;">—</span>';
        if (typeof brokenResults[link.href] !== 'undefined') {
          const status = parseInt(brokenResults[link.href]);
          if (status >= 200 && status < 300) {
            statusBadge = '<span style="background:rgba(16,185,129,0.1); color:var(--green); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">' + status + ' OK</span>';
          } else {
            statusBadge = '<span style="background:rgba(239,68,68,0.1); color:var(--red); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">' + status + '</span>';
          }
        }
        const tdStatus = $('<td>').css({ 'padding': '10px 4px', 'text-align': 'center' }).html(statusBadge);

        tr.append(tdAnchor).append(tdType).append(tdDest).append(tdStatus);
        $tbody.append(tr);
      });
    }

    // --- Health Auditor ---
    const $healthList = $('#baloa-links-health-list');
    $healthList.empty();

    const genericKeywords = [
      'click', 'clic', 'aquí', 'aqui', 'leer más', 'leer mas', 'enlace', 'link', 
      'ir', 'ver', 'más', 'mas', 'here', 'click here', 'read more', 'saber más', 
      'saber mas', 'info', 'información', 'informacion', 'este artículo', 'este articulo'
    ];

    const weakLinks = [];

    // Check all links for weak/generic text
    allLinks.forEach(link => {
      const textClean = (link.text || '').trim().toLowerCase();
      if (!textClean) {
        weakLinks.push({
          link: link,
          reason: 'Falta texto ancla (el enlace está vacío o contiene solo una imagen sin atributo alt).'
        });
      } else {
        const isGeneric = genericKeywords.some(kw => textClean === kw || textClean.replace(/[^a-z0-9áéíóúñ]/g, '') === kw);
        if (isGeneric) {
          weakLinks.push({
            link: link,
            reason: 'Usa un texto de anclaje muy genérico ("' + link.text + '") que no aporta contexto semántico a los buscadores.'
          });
        }
      }
    });

    if (weakLinks.length === 0) {
      $healthList.html(
        '<div style="background:rgba(16,185,129,0.08); border-left:3px solid var(--green); border-radius:4px; padding:12px; display:flex; align-items:center; gap:8px;">' +
          '<span style="font-size:18px;">✅</span>' +
          '<span style="font-size:12px; color:var(--text-primary);">Todos los textos de anclaje son específicos, descriptivos y de buena calidad.</span>' +
        '</div>'
      );
    } else {
      weakLinks.forEach(item => {
        const link = item.link;
        const suggestion = link.text 
          ? 'Reemplaza "' + admin.escHtml(link.text) + '" por una frase que describa el destino (ej: "consultar nuestra guía de SEO").'
          : 'Añade un texto descriptivo o un atributo `alt` a la imagen interna del enlace.';

        const itemHtml = 
          '<div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:12px; display:flex; flex-direction:column; gap:6px;">' +
            '<div style="display:flex; align-items:center; gap:6px; font-weight:700; color:var(--red); font-size:12px;">' +
              '<span>⚠️ Enlace optimizable</span>' +
            '</div>' +
            '<div style="font-size:11px; color:var(--text-secondary);">' +
              '<strong>Destino:</strong> <a href="' + admin.escHtml(link.href) + '" target="_blank" style="color:var(--text-muted); text-decoration:underline;">' + admin.escHtml(link.href) + '</a>' +
            '</div>' +
            '<div style="font-size:11px; color:var(--text-secondary);">' +
              '<strong>Problema:</strong> ' + item.reason +
            '</div>' +
            '<div style="font-size:11px; color:var(--green); font-weight:600; margin-top:2px;">' +
              '💡 Alternativa: ' + suggestion +
            '</div>' +
          '</div>';

        $healthList.append(itemHtml);
      });
    }
  };
});

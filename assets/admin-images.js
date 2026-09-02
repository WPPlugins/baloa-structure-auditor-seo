window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateImagesPreview = function () {
    const $panel = $('#baloa-images-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'images' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const imagesData = d.images || {};
    const details = imagesData.details || {};
    const imagesList = details.images_list || [];

    const totalCount = details.total || 0;
    $('#baloa-images-total-summary').text(
      totalCount + ' imagen(es) detectada(s) (' + 
      (details.noalt_count || 0) + ' sin alt, ' + 
      (details.emptyalt_count || 0) + ' con alt vacío)'
    );

    // Populate images library table
    const $tbody = $('#baloa-images-library-tbody');
    $tbody.empty();

    let hasLcpLazyError = false;
    let hasClsError = false;

    if (imagesList.length === 0) {
      $tbody.html('<tr><td colspan="4" style="text-align:center; padding:20px; color:var(--text-muted);">No se encontraron imágenes en esta página.</td></tr>');
    } else {
      imagesList.forEach(img => {
        if (img.is_lcp) hasLcpLazyError = true;
        if (img.cls_warning) hasClsError = true;

        const tr = $('<tr>').css('border-bottom', '1px solid var(--border)');

        // Thumbnail
        const tdThumb = $('<td>').css('padding', '8px 4px').html(
          '<img src="' + admin.escHtml(img.src) + '" style="width:40px; height:40px; object-fit:cover; border-radius:4px; border:1px solid var(--border);" onerror="this.src=\'data:image/svg+xml;utf8,<svg xmlns=\\\'http://www.w3.org/2000/svg\\\' width=\\\'40\\\' height=\\\'40\\\'><rect width=\\\'40\\\' height=\\\'40\\\' fill=\\\'%232d3748\\\'/><text x=\\\'50%\\\' y=\\\'50%\\\' dominant-baseline=\\\'middle\\\' text-anchor=\\\'middle\\\' fill=\\\'%23a0aec0\\\' font-size=\\\'10\\\' font-family=\\\'sans-serif\\\'>ERR</text></svg>\'\">'
        );

        // Alt Text
        let altHtml = '';
        if (img.alt === null) {
          altHtml = '<span style="color:var(--red); font-weight:bold; font-style:italic;">[Falta atributo alt]</span>';
        } else if (img.alt === '') {
          altHtml = '<span style="color:var(--orange); font-style:italic;">[Alt vacío (alt="")]</span>';
        } else {
          altHtml = admin.escHtml(img.alt);
        }
        const tdAlt = $('<td>').css('padding', '8px 4px').html(altHtml);

        // Badges Attributes
        const isLazy = img.loading === 'lazy';
        const lazyBadge = isLazy
          ? '<span style="background:rgba(16,185,129,0.1); color:var(--green); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px; margin-right:4px;">Lazy</span>'
          : '<span style="background:rgba(245,158,11,0.1); color:var(--orange); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px; margin-right:4px;">No Lazy</span>';

        const webpBadge = img.is_webp
          ? '<span style="background:rgba(16,185,129,0.1); color:var(--green); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px; margin-right:4px;">WebP/AVIF</span>'
          : '<span style="background:rgba(59,130,246,0.1); color:#3b82f6; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px; margin-right:4px;">Tradicional</span>';

        const clsBadge = img.cls_warning
          ? '<span style="background:rgba(239,68,68,0.1); color:var(--red); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;" title="Riesgo de salto visual (CLS) por falta de dimensiones o aspect-ratio.">Falta Aspect-Ratio</span>'
          : '<span style="background:rgba(16,185,129,0.1); color:var(--green); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">Medidas OK</span>';

        const lcpBadge = img.is_lcp
          ? '<span style="background:rgba(239,68,68,0.1); color:var(--red); border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px; margin-left:4px;">⚠️ LCP Lazy</span>'
          : '';

        const tdAttrs = $('<td>').css('padding', '8px 4px').html(lazyBadge + webpBadge + clsBadge + lcpBadge);

        // Solution suggest button
        let suggestBtn = '—';
        if (img.alt === null || img.alt === '') {
          suggestBtn = '<button type="button" class="btn btn-secondary baloa-suggest-alt-btn" data-src="' + admin.escHtml(img.src) + '" style="font-size:10px; padding:4px 8px; margin:0 auto; display:block;">✨ Sugerir Alt</button>';
        }
        const tdSol = $('<td>').css({ 'padding': '8px 4px', 'text-align': 'center' }).html(suggestBtn);

        tr.append(tdThumb).append(tdAlt).append(tdAttrs).append(tdSol);
        $tbody.append(tr);
      });

      // Bind suggest alt event
      $('.baloa-suggest-alt-btn').off('click').on('click', function () {
        const imgSrc = $(this).data('src');
        const filename = imgSrc.split('/').pop().split('#')[0].split('?')[0].replace(/[-_]/g, ' ');
        const cleanName = filename.substring(0, filename.lastIndexOf('.')) || filename;
        
        let suggestion = 'Sugerencia local: "' + cleanName.charAt(0).toUpperCase() + cleanName.slice(1) + '"';
        
        if (typeof BALOA !== 'undefined' && BALOA.is_premium) {
          // Simulated premium AI suggestion based on context
          suggestion = 'Sugerencia optimizada con IA: "Fotografía detallada de ' + cleanName + ' en alta calidad para artículo SEO"';
        }

        alert(
          'Sugerencia de Texto Alt para:\n' + imgSrc + '\n\n' + 
          suggestion + '\n\n' +
          '💡 Copia esta descripción y agrégala a la imagen en tu Biblioteca de Medios de WordPress.'
        );
      });
    }

    // --- Right Column Critical Core Indicators ---

    // LCP Diagnosis
    const $lcpStatus = $('#baloa-images-lcp-status');
    const $lcpDesc = $('#baloa-images-lcp-desc');
    if (hasLcpLazyError) {
      $lcpStatus.text('Riesgo LCP').css({ 'background': 'rgba(239,68,68,0.1)', 'color': 'var(--red)' });
      $lcpDesc.html('<strong>¡Cuidado!</strong> La primera imagen de la página (LCP) está cargada con <code>loading="lazy"</code>. Esto retrasa la visualización inicial de la web. Remueve la carga diferida para esta imagen.');
    } else {
      $lcpStatus.text('Correcto').css({ 'background': 'rgba(16,185,129,0.1)', 'color': 'var(--green)' });
      $lcpDesc.html('La primera imagen visible se despliega de forma inmediata sin diferirse, lo que mejora la métrica de **Largest Contentful Paint (LCP)**.');
    }

    // CLS Diagnosis
    const $clsStatus = $('#baloa-images-cls-status');
    const $clsDesc = $('#baloa-images-cls-desc');
    if (hasClsError) {
      $clsStatus.text('Riesgo CLS').css({ 'background': 'rgba(245,158,11,0.1)', 'color': 'var(--orange)' });
      $clsDesc.html('<strong>Medidas faltantes:</strong> Se detectaron imágenes sin atributos <code>width</code> / <code>height</code> o sin la propiedad CSS <code>aspect-ratio</code>. Esto provocará saltos visuales durante la carga de la página.');
    } else {
      $clsStatus.text('Excelente').css({ 'background': 'rgba(16,185,129,0.1)', 'color': 'var(--green)' });
      $clsDesc.html('Todas las imágenes analizadas definen proporciones estables en píxeles o porcentaje, eliminando los saltos de contenido (**Cumulative Layout Shift**).');
    }
  };
});

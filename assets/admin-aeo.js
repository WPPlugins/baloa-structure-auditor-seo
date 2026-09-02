window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateAeoPreview = function () {
    const $panel = $('#baloa-aeo-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'aeo' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const aeoData = d.aeo || {};
    const details = aeoData.details || {};

    // 1. Featured Snippet Simulator (Desktop vs Mobile Toggle)
    const definitions = details.definitions || [];
    const qaPairs = details.qa_pairs || [];
    const answerLists = details.answer_lists || 0;
    const snippetReady = details.snippet_ready || 0;
    const cleanUrl = admin.state.analyzedUrl || '';
    const domain = cleanUrl ? cleanUrl.split('/')[2] : 'tu-sitio.com';

    let snippetTitle = d.metatags && d.metatags.details && d.metatags.details.title ? d.metatags.details.title : 'Título de la página';
    let snippetDesc = 'Este es un fragmento destacado interactivo generado a partir del contenido de tu sitio.';

    if (definitions.length > 0) {
      snippetDesc = definitions[0];
    } else if (qaPairs.length > 0) {
      snippetDesc = qaPairs[0].answer;
    }

    const updateSnippetHTML = (device) => {
      const isMobile = device === 'mobile';
      const containerStyle = isMobile 
        ? 'background:#ffffff; color:#202124; font-family:arial, sans-serif; padding:12px; border-radius:12px; border:1px solid #dadce0; max-width:360px; box-shadow:0 1px 6px rgba(32,33,36,.28); margin: 0 auto;'
        : 'background:#ffffff; color:#202124; font-family:arial, sans-serif; padding:16px; border-radius:8px; border:1px solid #dadce0; max-width:650px;';

      const fontTitleSize = isMobile ? '16px' : '20px';
      const fontDescSize = isMobile ? '13px' : '15px';

      let snippetContentHtml = `
        <div style="${containerStyle}">
          <div style="font-size: 12px; color: #70757a; margin-bottom: 8px; display: flex; align-items: center; gap: 4px;">
            <span style="display:inline-block; width:16px; height:16px; background:#f1f3f4; border-radius:50%; text-align:center; line-height:16px; font-size:10px;">🌐</span>
            <span>${domain}</span>
          </div>
          <div style="font-size: ${fontDescSize}; color: #202124; line-height: 1.5; margin-bottom: 12px; background: rgba(241,243,244,0.5); padding: 12px; border-radius: 6px; border-left: 3px solid var(--accent-purple);">
            "${admin.escHtml(snippetDesc)}"
          </div>
          <h3 style="color:#1a0dab; font-size:${fontTitleSize}; font-weight:normal; margin:0 0 4px 0; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; cursor:pointer;">
            ${admin.escHtml(snippetTitle)}
          </h3>
          <div style="font-size: 11px; color: #70757a; margin-top: 4px;">
            About Featured Snippets • Feedback
          </div>
        </div>
      `;
      $('#baloa-aeo-snippet-box').html(snippetContentHtml);
    };

    // Initialize with desktop
    updateSnippetHTML('desktop');

    // Handler for device tabs
    $panel.off('click', '.aeo-serp-tab').on('click', '.aeo-serp-tab', function(e) {
      e.preventDefault();
      $panel.find('.aeo-serp-tab').removeClass('active').css({ 'background': 'var(--bg-primary)', 'color': 'var(--text-muted)' });
      $(this).addClass('active').css({ 'background': 'var(--bg-secondary)', 'color': 'var(--text-primary)' });
      updateSnippetHTML($(this).data('device'));
    });

    // 2. Q&A Mappings List
    const $qaList = $('#baloa-aeo-qa-list');
    $qaList.empty();

    if (qaPairs.length === 0) {
      $qaList.append('<div style="color:var(--text-muted); font-size:12px; font-style:italic;">No se detectaron pares de pregunta-respuesta explícitos en el DOM (H2-H4 seguidos de párrafo).</div>');
    } else {
      qaPairs.forEach((pair, idx) => {
        const item = $('<div>').css({
          'background': 'var(--bg-primary)',
          'border': '1px solid var(--border)',
          'border-radius': '6px',
          'padding': '10px',
          'margin-bottom': '8px',
          'font-size': '12px'
        });
        item.append('<div style="font-weight:bold; color:var(--text-primary); margin-bottom:4px;">Q: ' + admin.escHtml(pair.question) + '</div>');
        item.append('<div style="color:var(--text-muted);">A: ' + admin.escHtml(pair.answer) + '...</div>');
        $qaList.append(item);
      });
    }

    // 3. AEO Indicators/Checklist
    const $faqStatus = $('#baloa-aeo-faq-status');
    const $faqDesc = $('#baloa-aeo-faq-desc');
    const faqSchema = details.faq_schema || {};

    if (faqSchema.found) {
      $faqStatus.text('Elegible').css({ 'background': '#e2fcdb', 'color': '#1e5a14', 'border': '1px solid #c2f5b5' });
      $faqDesc.text(`Schema FAQPage detectado con ${faqSchema.count} preguntas. Google puede mostrar resultados enriquecidos.`);
    } else {
      $faqStatus.text('No Elegible').css({ 'background': 'rgba(245,158,11,0.1)', 'color': 'var(--orange)', 'border': '1px solid rgba(245,158,11,0.2)' });
      $faqDesc.text('Sin Schema FAQPage o QAPage en el JSON-LD. Añade Schema FAQ para habilitar acordeones en las SERPs.');
    }

    const $defStatus = $('#baloa-aeo-def-status');
    const $defDesc = $('#baloa-aeo-def-desc');

    if (definitions.length > 0) {
      $defStatus.text('Óptimo').css({ 'background': '#e2fcdb', 'color': '#1e5a14', 'border': '1px solid #c2f5b5' });
      $defDesc.text(`Se detectaron ${definitions.length} oraciones de definición directa ("es...", "se define como...").`);
    } else {
      $defStatus.text('Mejorable').css({ 'background': '#fee2e2', 'color': '#991b1b', 'border': '1px solid #fecaca' });
      $defDesc.text('No se detectaron definiciones explícitas en el texto. Redacta una oración definitoria clara para la consulta principal.');
    }

    const $listStatus = $('#baloa-aeo-list-status');
    const $listDesc = $('#baloa-aeo-list-desc');

    if (answerLists > 0) {
      $listStatus.text('Detectado').css({ 'background': '#e2fcdb', 'color': '#1e5a14', 'border': '1px solid #c2f5b5' });
      $listDesc.text(`Se detectaron ${answerLists} listas (ul/ol) ubicadas inmediatamente después de un encabezado.`);
    } else {
      $listStatus.text('Sin Listas').css({ 'background': 'rgba(245,158,11,0.1)', 'color': 'var(--orange)', 'border': '1px solid rgba(245,158,11,0.2)' });
      $listDesc.text('No hay listas ordenadas/desordenadas bajo encabezados. Ideal para list-featured snippets.');
    }
  };
});

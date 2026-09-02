(function () {
  const admin = window.BALOA_Admin;

  admin.updateAeoPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'aeo' || !admin.state.lastDashboardResult) return;

    const details = admin.state.lastDashboardResult.aeo?.details || {};
    const metaDetails = admin.state.lastDashboardResult.metatags?.details || {};

    admin.mapAeoSnippet(state, details, metaDetails);
    admin.mapAeoIndicators(state, details);
    admin.mapAeoQaPairs(state, details);
  };

  admin.mapAeoSnippet = function (state, details, metaDetails) {
    const cleanUrl = admin.state.analyzedUrl || '';
    const domain = cleanUrl ? cleanUrl.split('/')[2] : 'tu-sitio.com';
    const isMobile = state.aeoDevice === 'mobile';

    const title = metaDetails.title || 'Título de la página';
    const definitions = details.definitions || [];
    const qaPairs = details.qa_pairs || [];
    const desc = definitions.length > 0 ? definitions[0] : (qaPairs.length > 0 ? qaPairs[0].answer : 'Este es un fragmento destacado interactivo generado a partir del contenido de tu sitio.');

    const containerStyle = isMobile 
      ? 'background:#ffffff; color:#202124; font-family:arial, sans-serif; padding:12px; border-radius:12px; border:1px solid #dadce0; max-width:360px; box-shadow:0 1px 6px rgba(32,33,36,.28); margin: 0 auto;'
      : 'background:#ffffff; color:#202124; font-family:arial, sans-serif; padding:16px; border-radius:8px; border:1px solid #dadce0; max-width:650px;';

    const fontTitleSize = isMobile ? '16px' : '20px';
    const fontDescSize = isMobile ? '13px' : '15px';

    state.aeoSnippetHtml = `
      <div style="${containerStyle}">
        <div style="font-size: 12px; color: #70757a; margin-bottom: 8px; display: flex; align-items: center; gap: 4px;">
          <span style="display:inline-block; width:16px; height:16px; background:#f1f3f4; border-radius:50%; text-align:center; line-height:16px; font-size:10px;">🌐</span>
          <span>${domain}</span>
        </div>
        <div style="font-size: ${fontDescSize}; color: #202124; line-height: 1.5; margin-bottom: 12px; background: rgba(241,243,244,0.5); padding: 12px; border-radius: 6px; border-left: 3px solid var(--accent-purple);">
          "${admin.escHtml(desc)}"
        </div>
        <h3 style="color:#1a0dab; font-size:${fontTitleSize}; font-weight:normal; margin:0 0 4px 0; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; cursor:pointer;">
          ${admin.escHtml(title)}
        </h3>
        <div style="font-size: 11px; color: #70757a; margin-top: 4px;">
          About Featured Snippets • Feedback
        </div>
      </div>
    `;
  };

  admin.mapAeoIndicators = function (state, details) {
    const faqSchema = details.faq_schema || {};
    const definitions = details.definitions || [];
    const answerLists = details.answer_lists || 0;

    state.aeoFaqStatus = faqSchema.found
      ? { label: 'Elegible', style: 'background: #e2fcdb; color: #1e5a14; border: 1px solid #c2f5b5' }
      : { label: 'No Elegible', style: 'background: rgba(245,158,11,0.1); color: var(--orange); border: 1px solid rgba(245,158,11,0.2)' };
    state.aeoFaqDesc = faqSchema.found
      ? `Schema FAQPage detectado con ${faqSchema.count} preguntas. Google puede mostrar resultados enriquecidos.`
      : 'Sin Schema FAQPage o QAPage en el JSON-LD. Añade Schema FAQ para habilitar acordeones en las SERPs.';

    state.aeoDefStatus = definitions.length > 0
      ? { label: 'Óptimo', style: 'background: #e2fcdb; color: #1e5a14; border: 1px solid #c2f5b5' }
      : { label: 'Mejorable', style: 'background: #fee2e2; color: #991b1b; border: 1px solid #fecaca' };
    state.aeoDefDesc = definitions.length > 0
      ? `Se detectaron ${definitions.length} oraciones de definición directa ("es...", "se define como...").`
      : 'No se detectaron definiciones explícitas en el texto. Redacta una oración definitoria clara para la consulta principal.';

    state.aeoListStatus = answerLists > 0
      ? { label: 'Detectado', style: 'background: #e2fcdb; color: #1e5a14; border: 1px solid #c2f5b5' }
      : { label: 'Sin Listas', style: 'background: rgba(245,158,11,0.1); color: var(--orange); border: 1px solid rgba(245,158,11,0.2)' };
    state.aeoListDesc = answerLists > 0
      ? `Se detectaron ${answerLists} listas (ul/ol) ubicadas inmediatamente después de un encabezado.`
      : 'No hay listas ordenadas/desordenadas bajo encabezados. Ideal para list-featured snippets.';
  };

  admin.mapAeoQaPairs = function (state, details) {
    state.aeoQaPairs = details.qa_pairs || [];
  };
})();

(function () {
  const admin = window.BALOA_Admin;

  admin.updateLlmsPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'llms' || !admin.state.lastDashboardResult) return;

    const details = admin.state.lastDashboardResult.llms?.details || {};
    state.llmsTxtFound = details.llms_found || false;
    state.llmsFullTxtFound = details.llms_full_found || false;

    admin.mapLlmsCrawlers(state, details.crawler_status || {});
    admin.mapLlmsSimulation(state);
  };

  admin.mapLlmsCrawlers = function (state, status) {
    const allowed = status.allowed || [];
    const explicit = status.explicit_blocked || [];
    const wildcard = status.wildcard_blocked || [];
    const bots = [
      { id: 'GPTBot', name: 'GPTBot (OpenAI)' },
      { id: 'ClaudeBot', name: 'ClaudeBot (Anthropic)' },
      { id: 'Google-Extended', name: 'Google-Extended (Gemini)' },
      { id: 'PerplexityBot', name: 'PerplexityBot (Perplexity)' }
    ];
    state.llmsBots = bots.map(b => {
      const isOk = allowed.includes(b.id);
      const isBlocked = explicit.includes(b.id) || wildcard.includes(b.id);
      return {
        name: b.name,
        label: isOk ? 'Permitido' : (isBlocked ? (wildcard.includes(b.id) ? 'Bloqueado (Wildcard)' : 'Bloqueado') : 'Permitido (Por Defecto)'),
        style: isOk ? 'background:#e2fcdb; color:#1e5a14; border:1px solid #c2f5b5;' : (isBlocked ? 'background:#fee2e2; color:#991b1b; border:1px solid #fecaca;' : 'background:#f1f5f9; color:#475569; border:1px solid #cbd5e1;')
      };
    });
  };

  admin.mapLlmsSimulation = function (state) {
    const d = admin.state.lastDashboardResult;
    const metaDetails = d.metatags?.details || {};
    const title = metaDetails.title || 'esta página';
    const desc = metaDetails.description || '';
    const url = admin.state.analyzedUrl || '';
    const domain = url ? url.split('/')[2] : 'tu-sitio.com';
    const text = desc || `El contenido en <strong>"${admin.escHtml(title)}"</strong> proporciona explicaciones bien estructuradas ideales para que los motores de respuesta respondan con precisión.`;

    state.llmsSimulatedAnswer = `"${text}" <a href="${admin.escHtml(url)}" target="_blank" style="display:inline-flex; align-items:center; justify-content:center; width:16px; height:16px; background:var(--accent-purple); color:#fff; border-radius:50%; font-size:9px; font-weight:bold; text-decoration:none; margin-left:4px;" title="Citación oficial a ${admin.escHtml(domain)}">1</a>`;
    state.llmsCitations = `<strong>Fuentes citadas:</strong> <a href="${admin.escHtml(url)}" target="_blank" style="color:var(--accent-purple); font-weight:bold; text-decoration:none;">[1] ${admin.escHtml(domain)} (Citación verificada)</a>`;
  };
})();

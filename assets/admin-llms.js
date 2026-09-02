window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateLlmsPreview = function () {
    const $panel = $('#baloa-llms-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'llms' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    const llmsData = d.llms || {};
    const details = llmsData.details || {};

    // 1. Update llms.txt and llms-full.txt badges
    const $llmsBadge = $('#baloa-llms-txt-badge');
    if (details.llms_found) {
      $llmsBadge.text('Encontrado').css({ 'background': '#e2fcdb', 'color': '#1e5a14', 'border': '1px solid #c2f5b5' });
    } else {
      $llmsBadge.text('Ausente').css({ 'background': '#fee2e2', 'color': '#991b1b', 'border': '1px solid #fecaca' });
    }

    const $llmsFullBadge = $('#baloa-llms-full-badge');
    if (details.llms_full_found) {
      $llmsFullBadge.text('Encontrado').css({ 'background': '#e2fcdb', 'color': '#1e5a14', 'border': '1px solid #c2f5b5' });
    } else {
      $llmsFullBadge.text('Ausente (Opcional)').css({ 'background': 'rgba(245,158,11,0.1)', 'color': 'var(--orange)', 'border': '1px solid rgba(245,158,11,0.2)' });
    }

    // 2. Render AI Crawlers access status (Robots.txt)
    const crawlerStatus = details.crawler_status || {};
    const allowed = crawlerStatus.allowed || [];
    const explicitBlocked = crawlerStatus.explicit_blocked || [];
    const wildcardBlocked = crawlerStatus.wildcard_blocked || [];
    const unlisted = crawlerStatus.unlisted || [];

    const targetBots = [
      { id: 'GPTBot', name: 'GPTBot (OpenAI)' },
      { id: 'ClaudeBot', name: 'ClaudeBot (Anthropic)' },
      { id: 'Google-Extended', name: 'Google-Extended (Gemini)' },
      { id: 'PerplexityBot', name: 'PerplexityBot (Perplexity)' }
    ];

    const $botsList = $('#baloa-llms-bots-list');
    $botsList.empty();

    targetBots.forEach(bot => {
      let badgeHtml = '';
      if (allowed.includes(bot.id)) {
        badgeHtml = '<span style="background:#e2fcdb; color:#1e5a14; border:1px solid #c2f5b5; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">Permitido</span>';
      } else if (explicitBlocked.includes(bot.id)) {
        badgeHtml = '<span style="background:#fee2e2; color:#991b1b; border:1px solid #fecaca; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">Bloqueado</span>';
      } else if (wildcardBlocked.includes(bot.id)) {
        badgeHtml = '<span style="background:#fee2e2; color:#991b1b; border:1px solid #fecaca; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">Bloqueado (Wildcard)</span>';
      } else {
        badgeHtml = '<span style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; border-radius:4px; padding:2px 6px; font-weight:bold; font-size:10px;">Permitido (Por Defecto)</span>';
      }

      const row = $('<div>').css({
        'display': 'flex',
        'align-items': 'center',
        'justify-content': 'space-between',
        'padding': '6px 0',
        'border-bottom': '1px solid var(--border)',
        'font-size': '12px'
      });
      row.append('<span>' + bot.name + '</span>').append(badgeHtml);
      $botsList.append(row);
    });

    // 3. AI Citation and Summary Simulator
    // Attempt to generate a summary paragraph using title/description
    const metatags = d.metatags || {};
    const metaDetails = metatags.details || {};
    const pageTitle = metaDetails.title || 'esta página';
    const pageDesc = metaDetails.description || '';
    const cleanUrl = admin.state.analyzedUrl || '';
    const domain = cleanUrl ? cleanUrl.split('/')[2] : 'tu-sitio.com';

    let summaryText = 'El contenido analizado en <strong>"' + admin.escHtml(pageTitle) + '"</strong> proporciona explicaciones bien estructuradas ideales para que los motores de respuesta respondan con precisión sobre el tema.';
    if (pageDesc) {
      summaryText = pageDesc;
    }

    const $simulatedAnswer = $('#baloa-llms-simulated-answer');
    $simulatedAnswer.html(
      '"' + admin.escHtml(summaryText) + '" ' +
      '<a href="' + admin.escHtml(cleanUrl) + '" target="_blank" style="display:inline-flex; align-items:center; justify-content:center; width:16px; height:16px; background:var(--accent-purple); color:#fff; border-radius:50%; font-size:9px; font-weight:bold; text-decoration:none; margin-left:4px;" title="Citación oficial a ' + admin.escHtml(domain) + '">1</a>'
    );

    // Citations box
    const $citationsBox = $('#baloa-llms-citations-box');
    $citationsBox.html(
      '<strong>Fuentes citadas:</strong> ' +
      '<a href="' + admin.escHtml(cleanUrl) + '" target="_blank" style="color:var(--accent-purple); font-weight:bold; text-decoration:none;">' +
        '[1] ' + admin.escHtml(domain) + ' (Citación verificada)' +
      '</a>'
    );
  };
});

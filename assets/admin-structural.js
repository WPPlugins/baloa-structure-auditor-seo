(function () {
  const admin = window.BALOA_Admin;

  admin.updateStructuralPreview = function () {
    if (admin.state.activeModule !== 'html' || !admin.state.lastDashboardResult) return;
    const details = admin.state.lastDashboardResult.html?.details || {};
    const ratio = typeof details.semantic_ratio !== 'undefined' ? parseFloat(details.semantic_ratio) : 100;
    const divs = details.div_count || 0;
    const spans = details.span_count || 0;
    let semanticCount = 0;
    ['header', 'main', 'footer', 'section', 'article'].forEach(t => {
      if (details[t]) semanticCount += details[t].count;
    });

    const state = window.baloaDashboardState;
    if (!state) return;
    state.semanticRatio = Math.round(ratio);
    state.semanticRatioDesc = `<strong>${semanticCount}</strong> etiquetas semánticas frente a <strong>${divs}</strong> divs y <strong>${spans}</strong> spans.`;
    state.headingsTree = admin.mapHeadingsTree(details.heading_order || []);
  };

  admin.mapHeadingsTree = function (headingOrder) {
    let prev = 0;
    const levelMap = { h1: 1, h2: 2, h3: 3, h4: 4, h5: 5, h6: 6 };
    return headingOrder.map(h => {
      const tag = (h.tag || '').toLowerCase();
      const level = levelMap[tag] || 2;
      const isJump = prev > 0 && level > prev + 1;
      prev = level;
      return {
        tag: tag.toUpperCase(),
        text: h.text ? h.text.trim() : '',
        isEmpty: !h.text || h.text.trim() === '',
        isJump,
        indent: (level - 1) * 20
      };
    });
  };
})();

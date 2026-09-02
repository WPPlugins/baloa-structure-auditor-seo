(function () {
  const admin = window.BALOA_Admin;

  admin.renderWpPostsList = function (isLocal) {
    const state = window.baloaDashboardState;
    if (state) {
      state.wpPosts = [...state.wpPosts];
      state.wpPages = [...state.wpPages];
    }
  };

  admin.lazyAnalyzeWpContent = function (isLocal) {
    const queue = [];
    admin.state.wpPosts.forEach((item, index) => {
      queue.push({ type: 'posts', index: index, item: item });
    });
    admin.state.wpPages.forEach((item, index) => {
      queue.push({ type: 'pages', index: index, item: item });
    });

    const pending = [];
    const oneHour = 60 * 60 * 1000;

    queue.forEach(q => {
      const cacheKey = 'baloa_structure_auditor_seo_wp_cache_' + encodeURIComponent(q.item.url);
      try {
        const cacheStr = localStorage.getItem(cacheKey);
        if (cacheStr) {
          const cache = JSON.parse(cacheStr);
          if (cache && (Date.now() - cache.timestamp < oneHour)) {
            q.item.score = cache.score;
            q.item.problems = cache.problems;
            q.item.results = cache.results;
            return;
          }
        }
      } catch (e) {
        console.error('Error reading wp cache:', e);
      }
      pending.push(q);
    });

    admin.renderWpPostsList(isLocal);
    admin.updateWpSummaryKpi();

    if (pending.length === 0) return;

    let currentIdx = 0;
    function processNextPending() {
      if (currentIdx >= pending.length) {
        admin.updateWpSummaryKpi();
        return;
      }

      const q = pending[currentIdx];
      
      const params = new URLSearchParams();
      params.append('action', 'baloa_structure_auditor_seo_analyze');
      params.append('nonce', BALOA.nonce);
      params.append('url', q.item.url);
      params.append('keyword', '');

      fetch(BALOA.ajax_url, {
        method: 'POST',
        body: params,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
      })
      .then(r => r.json())
      .then(res => {
        if (res.success && res.data) {
          const problems = [];
          const adaptedData = admin.adaptApiResponse(res.data);
          admin.MODULE_KEYS.forEach(k => {
            if (adaptedData[k] && adaptedData[k].checks) {
              adaptedData[k].checks.forEach(c => {
                if (c.severity !== 'pass') {
                  problems.push(Object.assign({}, c, { module: k }));
                }
              });
            }
          });

          q.item.score = res.data.global_score ?? 0;
          q.item.problems = problems;
          q.item.results = res.data;

          const cacheKey = 'baloa_structure_auditor_seo_wp_cache_' + encodeURIComponent(q.item.url);
          try {
            localStorage.setItem(cacheKey, JSON.stringify({
              timestamp: Date.now(),
              score: q.item.score,
              problems: problems,
              results: res.data
            }));
          } catch(e) {}

          admin.renderWpPostsList(isLocal);
          admin.updateWpSummaryKpi();
        }
      })
      .catch(() => {
        q.item.score = 0;
        q.item.problems = [];
        admin.renderWpPostsList(isLocal);
      })
      .finally(() => {
        currentIdx++;
        setTimeout(processNextPending, 800);
      });
    }

    processNextPending();
  };

  admin.updateWpSummaryKpi = function () {
    // Reactively managed by Alpine
  };

  admin.refreshWpItem = function (url) {
    const item = admin.state.wpPosts.concat(admin.state.wpPages).find(p => p.url === url);
    if (!item) return;

    item.score = null;
    item.problems = null;
    item.results = null;
    admin.renderWpPostsList(admin.state.wpIsLocal);
    admin.updateWpSummaryKpi();

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_analyze');
    params.append('nonce', BALOA.nonce);
    params.append('url', url);
    params.append('keyword', '');

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      if (res.success && res.data) {
        const problems = [];
        const adaptedData = admin.adaptApiResponse(res.data);
        admin.MODULE_KEYS.forEach(k => {
          if (adaptedData[k] && adaptedData[k].checks) {
            adaptedData[k].checks.forEach(c => {
              if (c.severity !== 'pass') {
                problems.push(Object.assign({}, c, { module: k }));
              }
            });
          }
        });

        item.score = res.data.global_score ?? 0;
        item.problems = problems;
        item.results = res.data;

        const cacheKey = 'baloa_structure_auditor_seo_wp_cache_' + encodeURIComponent(url);
        try {
          localStorage.setItem(cacheKey, JSON.stringify({
            timestamp: Date.now(),
            score: item.score,
            problems: problems,
            results: res.data
          }));
        } catch(e) {}

        admin.renderWpPostsList(admin.state.wpIsLocal);
        admin.updateWpSummaryKpi();
      }
    });
  };

  // Bind Events for Optimizer
  // Eventos de WordPress bindeados reactivamente en Alpine

  document.addEventListener('click', function(e) {
    const triggerWpAutofixBtn = e.target.closest('.btn-trigger-wp-autofix');
    if (!triggerWpAutofixBtn) return;
    e.preventDefault();
    const idx = parseInt(triggerWpAutofixBtn.getAttribute('data-index'));
    const type = triggerWpAutofixBtn.getAttribute('data-type');
    const item = type === 'posts' ? admin.state.wpPosts[idx] : admin.state.wpPages[idx];
    if (!item) return;

    const problems = item.problems || [];
    const autoFixes = [];
    const manualFixes = [];

    problems.forEach(p => {
      if (p.supports_autofix === true) {
        if (p.id === 'llms_txt_present' || p.id === 'llms_full_txt_present') {
          manualFixes.push(p);
        } else {
          autoFixes.push(p);
        }
      }
    });

    if (autoFixes.length > 0) {
      triggerWpAutofixBtn.disabled = true;
      triggerWpAutofixBtn.style.opacity = '0.7';
      
      const fixesData = autoFixes.map(f => ({
        id: f.id,
        module: f.module,
        url: item.url
      }));

      if (typeof admin.executeSequentialAutofixes === 'function') {
        admin.executeSequentialAutofixes(
          fixesData,
          function(current, total) {
            triggerWpAutofixBtn.textContent = '⏳ Reparando (' + current + '/' + total + ')...';
          },
          function(result) {
            const cacheKey = 'baloa_structure_auditor_seo_wp_cache_' + encodeURIComponent(item.url);
            localStorage.removeItem(cacheKey);

            admin.refreshWpItem(item.url);

            if (manualFixes.length > 0 && typeof admin.openWpManualFixesModal === 'function') {
              admin.openWpManualFixesModal(item, manualFixes, true);
            } else {
              triggerWpAutofixBtn.textContent = '✓ Optimizado';
              triggerWpAutofixBtn.style.background = 'rgba(34, 197, 94, 0.15)';
              triggerWpAutofixBtn.style.color = 'var(--green)';
              triggerWpAutofixBtn.style.border = '1px solid rgba(34, 197, 94, 0.25)';
            }
          }
        );
      }
    } else if (manualFixes.length > 0 && typeof admin.openWpManualFixesModal === 'function') {
      admin.openWpManualFixesModal(item, manualFixes, false);
    }
  });
})();

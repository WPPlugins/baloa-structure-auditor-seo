(function () {
  const admin = window.BALOA_Admin;

  admin.initAIRecommendations = function () {
    document.addEventListener('click', function(e) {
      const tipIaBtn = e.target.closest('#btn-tip-ia');
      if (tipIaBtn) {
        e.preventDefault();
        if (window.baloaDashboardState) {
          window.baloaDashboardState.activeModule = 'recommendations';
        } else {
          const nav = document.querySelector('.nav-item[data-module="recommendations"]');
          if (nav) nav.click();
        }
      }
    });

    document.addEventListener('click', function(e) {
      const copyCodeBtn = e.target.closest('.btn-copy-code');
      if (copyCodeBtn) {
        e.preventDefault();
        const code = copyCodeBtn.getAttribute('data-code');
        if (navigator.clipboard) {
          navigator.clipboard.writeText(code).then(function() {
            const oldText = copyCodeBtn.textContent;
            copyCodeBtn.textContent = '¡Copiado!';
            copyCodeBtn.style.color = '#10b981';
            setTimeout(() => {
              copyCodeBtn.textContent = oldText;
              copyCodeBtn.style.color = '#3b82f6';
            }, 2000);
          });
        }
      }
    });

    document.addEventListener('click', function(e) {
      const simulateFixBtn = e.target.closest('.btn-ai-simulate-fix');
      if (simulateFixBtn) {
        e.preventDefault();
        simulateFixBtn.disabled = true;
        simulateFixBtn.textContent = '⏳ Procesando...';
        setTimeout(function() {
          simulateFixBtn.textContent = '✓ ¡Aplicado con éxito!';
          simulateFixBtn.style.background = '#10b981';
          simulateFixBtn.style.boxShadow = 'none';
          const analyzedUrl = (window.baloaDashboardState?.url || BALOA.post_url || '').replace(/\/$/, '');
          if (analyzedUrl) {
            const cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(analyzedUrl);
            localStorage.removeItem(cacheKey);
          }
        }, 1200);
      }
    });

    document.addEventListener('change', function(e) {
      const providerSelect = e.target.closest('#baloa-ai-provider-select');
      if (providerSelect) {
        const selectedProvider = providerSelect.value;
        if (window.baloaDashboardState) {
          window.baloaDashboardState.aiProvider = selectedProvider;
        }

        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_save_ai_provider');
        params.append('nonce', BALOA.nonce);
        params.append('provider', selectedProvider);

        fetch(BALOA.ajax_url, {
          method: 'POST',
          body: params,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        });

        const analyzedUrl = (window.baloaDashboardState?.url || BALOA.post_url || '').replace(/\/$/, '');
        if (analyzedUrl) {
          localStorage.removeItem('baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(analyzedUrl));
        }
        admin.loadAIRecommendations();
      }
    });

    document.addEventListener('click', function(e) {
      const copyPromptBtn = e.target.closest('.btn-copy-prompt');
      if (copyPromptBtn) {
        e.preventDefault();
        const prompt = copyPromptBtn.getAttribute('data-prompt');
        if (navigator.clipboard) {
          navigator.clipboard.writeText(prompt).then(function() {
            const oldHtml = copyPromptBtn.innerHTML;
            copyPromptBtn.innerHTML = '💬 ¡Copiado!';
            copyPromptBtn.style.color = '#10b981';
            setTimeout(() => {
              copyPromptBtn.innerHTML = oldHtml;
              copyPromptBtn.style.color = 'var(--text-primary)';
            }, 2000);
          });
        }
      }
    });
  };

  admin.loadAIRecommendations = function () {
    const state = window.baloaDashboardState;
    if (!state) return;
    let analyzedUrl = (state.url || BALOA.post_url || '').replace(/\/$/, '');
    if (!analyzedUrl) {
      state.aiCritCount = '—';
      state.aiCountAll = 0;
      return;
    }
    const cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(analyzedUrl);
    const cachedData = localStorage.getItem(cacheKey);
    if (cachedData) {
      try {
        const data = JSON.parse(cachedData);
        if (data && (Date.now() - data.timestamp) < 600000) {
          state.aiRecommendations = data.results.recommendations || [];
          admin.processAIRecommendationsResults(data.results);
          return;
        }
      } catch(e) {}
    }
    admin.fetchAIRecommendationsAjax(state, analyzedUrl, cacheKey);
  };

  admin.handleAiRecommendationsSuccess = function (state, res, cacheKey) {
    state.aiRecLoading = false;
    if (res.success && res.data) {
      state.aiRecommendations = res.data.recommendations || [];
      try {
        localStorage.setItem(cacheKey, JSON.stringify({ timestamp: Date.now(), results: res.data }));
      } catch(e) {}
      admin.processAIRecommendationsResults(res.data);
      admin.loadContentTrends(res.data);
    } else {
      state.aiRecError = res.data?.message || 'Error desconocido';
    }
  };

  admin.fetchAIRecommendationsAjax = function (state, url, cacheKey) {
    state.aiRecLoading = true;
    state.aiRecError = '';
    let score = '0';
    try {
      const last = localStorage.getItem('baloa_structure_auditor_seo_last_result');
      score = last ? (JSON.parse(last).global_score || '0') : '0';
    } catch(e) {}

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_get_ai_recommendations');
    params.append('nonce', BALOA.nonce);
    params.append('url', url);
    params.append('analysis_hash', score);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => admin.handleAiRecommendationsSuccess(state, res, cacheKey))
    .catch(() => {
      state.aiRecLoading = false;
      state.aiRecError = 'Error de conexión con el motor de IA.';
    });
  };

  admin.loadContentTrends = function (aiData) {
    const state = window.baloaDashboardState;
    const res = admin.state.lastDashboardResult;
    if (!state || !res) return;
    const niche = res.entities?.details?.niche || 'marketing';
    const keyword = res.keyword?.details?.keyword || '';

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_get_content_trends');
    params.append('nonce', BALOA.nonce);
    params.append('niche', niche);
    params.append('keyword', keyword || niche);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(trendsRes => {
      if (trendsRes.success && trendsRes.data) {
        state.trendsAutocomplete = trendsRes.data.suggestions || [];
        state.trendsGeo = trendsRes.data.countries || [];
        state.trendsFeed = trendsRes.data.trends || [];
      }
    })
    .catch(() => {});
  };

  admin.processAIRecommendationsResults = function (data) {
    const state = window.baloaDashboardState;
    if (!state) return;
    const recs = data.recommendations || [];
    state.aiConfidenceVal = data.meta?.ai_confidence || 96;
    state.aiCritCount = recs.length;
    state.aiCountAll = recs.length;
    state.aiCountUiux = recs.filter(r => r.role === 'ui_ux').length;
    state.aiCountSeoGeoAeo = recs.filter(r => r.role === 'seo_geo_aeo').length;
    state.aiCountWpArch = recs.filter(r => r.role === 'wp_architect').length;
    state.aiDynamicBadgeVisible = !!(data.meta?.provider && data.meta.provider.indexOf('Dinámico') !== -1);
  };

  admin.initAIRecommendations();
})();

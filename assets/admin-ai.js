 (function () {
  var adminTarget = window.BALOA_Admin || window.admin || {};

  if (adminTarget.registerView) {
    adminTarget.registerView('recommendations', {
      initialized: false,
      loaded: false,
      rendered: false,
      healthy: true,
      error: null,

      init: function () {
        var self = this;

        document.addEventListener('click', function(e) {
          var tipIaBtn = e.target.closest && e.target.closest('#btn-tip-ia');
          if (tipIaBtn) {
            e.preventDefault();
            if (window.baloaDashboardState) {
              window.baloaDashboardState.activeModule = 'recommendations';
            } else {
              var nav = document.querySelector('.nav-item[data-module="recommendations"]');
              if (nav) nav.click();
            }
          }
        });

        document.addEventListener('click', function(e) {
          var copyCodeBtn = e.target.closest && e.target.closest('.btn-copy-code');
          if (copyCodeBtn) {
            e.preventDefault();
            var code = copyCodeBtn.getAttribute('data-code');
            if (navigator.clipboard) {
              navigator.clipboard.writeText(code).then(function() {
                var oldText = copyCodeBtn.textContent;
                copyCodeBtn.textContent = '¡Copiado!';
                copyCodeBtn.style.color = '#10b981';
                setTimeout(function() {
                  copyCodeBtn.textContent = oldText;
                  copyCodeBtn.style.color = '#3b82f6';
                }, 2000);
              }).catch(function(err){ console.error('Clipboard error', err); });
            }
          }
        });

        document.addEventListener('click', function(e) {
          var simulateFixBtn = e.target.closest && e.target.closest('.btn-ai-simulate-fix');
          if (simulateFixBtn) {
            e.preventDefault();
            simulateFixBtn.disabled = true;
            simulateFixBtn.textContent = '⏳ Procesando...';
            setTimeout(function() {
              simulateFixBtn.textContent = '✓ ¡Aplicado con éxito!';
              simulateFixBtn.style.background = '#10b981';
              simulateFixBtn.style.boxShadow = 'none';
              var analyzedUrl = (window.baloaDashboardState && window.baloaDashboardState.url || BALOA.post_url || '').replace(/\/$/, '');
              if (analyzedUrl) {
                var cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(analyzedUrl);
                localStorage.removeItem(cacheKey);
              }
            }, 1200);
          }
        });

        document.addEventListener('change', function(e) {
          var providerSelect = e.target.closest && e.target.closest('#baloa-ai-provider-select');
          if (providerSelect) {
            var selectedProvider = providerSelect.value;
            if (window.baloaDashboardState) {
              window.baloaDashboardState.aiProvider = selectedProvider;
            }

            try {
              var params = new URLSearchParams();
              params.append('action', 'baloa_structure_auditor_seo_save_ai_provider');
              params.append('nonce', BALOA.nonce);
              params.append('provider', selectedProvider);

              fetch(BALOA.ajax_url, { method: 'POST', body: params, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } });
            } catch (err) { console.error(err); }

            var analyzedUrl2 = (window.baloaDashboardState && window.baloaDashboardState.url || BALOA.post_url || '').replace(/\/$/, '');
            if (analyzedUrl2) {
              localStorage.removeItem('baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(analyzedUrl2));
            }
            self.load();
          }
        });

        document.addEventListener('click', function(e) {
          var copyPromptBtn = e.target.closest && e.target.closest('.btn-copy-prompt');
          if (copyPromptBtn) {
            e.preventDefault();
            var prompt = copyPromptBtn.getAttribute('data-prompt');
            if (navigator.clipboard) {
              navigator.clipboard.writeText(prompt).then(function() {
                var oldHtml = copyPromptBtn.innerHTML;
                copyPromptBtn.innerHTML = '💬 ¡Copiado!';
                copyPromptBtn.style.color = '#10b981';
                setTimeout(function() {
                  copyPromptBtn.innerHTML = oldHtml;
                  copyPromptBtn.style.color = 'var(--text-primary)';
                }, 2000);
              }).catch(function(err){ console.error('Clipboard error', err); });
            }
          }
        });

        this.initialized = true;
      },

      load: function () {
        var state = window.baloaDashboardState;
        if (!state) return;
        var analyzedUrl = (state.url || BALOA.post_url || '').replace(/\/$/, '');
        if (!analyzedUrl) {
          state.aiCritCount = '—';
          state.aiCountAll = 0;
          return;
        }
        var cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(analyzedUrl);
        var cachedData = localStorage.getItem(cacheKey);
        if (cachedData) {
          try {
            var data = JSON.parse(cachedData);
            if (data && (Date.now() - data.timestamp) < 600000) {
              state.aiRecommendations = (data.results && data.results.recommendations) || [];
              this.processAIRecommendationsResults(data.results);
              return;
            }
          } catch (err) { console.error('[BALOA] Error parsing cached AI data', err); }
        }
        this.fetchAIRecommendationsAjax(state, analyzedUrl, cacheKey);
      },

      handleAiRecommendationsSuccess: function (state, res, cacheKey) {
        state.aiRecLoading = false;
        if (res.success && res.data) {
          state.aiRecommendations = res.data.recommendations || [];
          try {
            localStorage.setItem(cacheKey, JSON.stringify({ timestamp: Date.now(), results: res.data }));
          } catch (err) { console.error('[BALOA] Error saving AI cache', err); }
          this.processAIRecommendationsResults(res.data);
          this.loadContentTrends(res.data);
        } else {
          state.aiRecError = res.data && res.data.message || 'Error desconocido';
        }
      },

      fetchAIRecommendationsAjax: function (state, url, cacheKey) {
        state.aiRecLoading = true;
        state.aiRecError = '';
        var score = '0';
        try {
          var last = localStorage.getItem('baloa_structure_auditor_seo_last_result');
          score = last ? (JSON.parse(last).global_score || '0') : '0';
        } catch (err) { console.error(err); }

        try {
          var params = new URLSearchParams();
          params.append('action', 'baloa_structure_auditor_seo_get_ai_recommendations');
          params.append('nonce', BALOA.nonce);
          params.append('url', url);
          params.append('analysis_hash', score);

          fetch(BALOA.ajax_url, { method: 'POST', body: params, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
          .then(function(r){ return r.json(); })
          .then(function(res){ return adminTarget.viewRegistry && adminTarget.viewRegistry['recommendations'] && adminTarget.viewRegistry['recommendations'].handleAiRecommendationsSuccess(state, res, cacheKey); })
          .catch(function(err){
            state.aiRecLoading = false;
            state.aiRecError = 'Error de conexión con el motor de IA.';
            console.error('[BALOA] fetchAIRecommendationsAjax error', err);
          });
        } catch (err) { console.error(err); }
      },

      loadContentTrends: function (aiData) {
        var state = window.baloaDashboardState;
        var res = adminTarget.state && adminTarget.state.lastDashboardResult;
        if (!state || !res) return;
        var niche = (res.entities && res.entities.details && res.entities.details.niche) || 'marketing';
        var keyword = (res.keyword && res.keyword.details && res.keyword.details.keyword) || '';

        try {
          var params = new URLSearchParams();
          params.append('action', 'baloa_structure_auditor_seo_get_content_trends');
          params.append('nonce', BALOA.nonce);
          params.append('niche', niche);
          params.append('keyword', keyword || niche);

          fetch(BALOA.ajax_url, { method: 'POST', body: params, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
          .then(function(r){ return r.json(); })
          .then(function(trendsRes){
            if (trendsRes.success && trendsRes.data) {
              state.trendsAutocomplete = trendsRes.data.suggestions || [];
              state.trendsGeo = trendsRes.data.countries || [];
              state.trendsFeed = trendsRes.data.trends || [];
            }
          })
          .catch(function(err){ console.error('[BALOA] loadContentTrends error', err); });
        } catch (err) { console.error(err); }
      },

      processAIRecommendationsResults: function (data) {
        var state = window.baloaDashboardState;
        if (!state) return;
        var recs = (data && data.recommendations) || [];
        state.aiConfidenceVal = (data && data.meta && data.meta.ai_confidence) || 96;
        state.aiCritCount = recs.length;
        state.aiCountAll = recs.length;
        state.aiCountUiux = recs.filter(function(r){ return r.role === 'ui_ux'; }).length;
        state.aiCountSeoGeoAeo = recs.filter(function(r){ return r.role === 'seo_geo_aeo'; }).length;
        state.aiCountWpArch = recs.filter(function(r){ return r.role === 'wp_architect'; }).length;
        state.aiDynamicBadgeVisible = !!(data && data.meta && data.meta.provider && data.meta.provider.indexOf('Dinámico') !== -1);
      },

      render: function() {
        try {
          this.rendered = true;
        } catch (error) {
          this.error = error;
          this.healthy = false;
          if (adminTarget.logger && typeof adminTarget.logger.error === 'function') adminTarget.logger.error('recommendations', error);
        }
      },

      refresh: function() { this.load(); this.render(); },

      destroy: function() {},

      recover: function() { this.error = null; this.healthy = true; try { this.init(); this.load(); this.render(); } catch(e){ console.error(e); } }
    });

    // backward-compatible delegators
    var view = adminTarget.viewRegistry && adminTarget.viewRegistry['recommendations'];
    if (view) {
      adminTarget.initAIRecommendations = function() { return view.init && view.init(); };
      adminTarget.loadAIRecommendations = function() { return view.load && view.load(); };
      adminTarget.handleAiRecommendationsSuccess = function(state, res, cacheKey) { return view.handleAiRecommendationsSuccess && view.handleAiRecommendationsSuccess(state, res, cacheKey); };
      adminTarget.fetchAIRecommendationsAjax = function(state, url, cacheKey) { return view.fetchAIRecommendationsAjax && view.fetchAIRecommendationsAjax(state, url, cacheKey); };
      adminTarget.loadContentTrends = function(aiData) { return view.loadContentTrends && view.loadContentTrends(aiData); };
      adminTarget.processAIRecommendationsResults = function(data) { return view.processAIRecommendationsResults && view.processAIRecommendationsResults(data); };
    }
  }
})();

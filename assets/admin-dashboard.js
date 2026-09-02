 (function () {
  var adminTarget = window.BALOA_Admin || window.admin || {};
  var admin = adminTarget; // keep legacy references in bodies
  var kpiCardsOriginalHtml = {};

  if (adminTarget.registerView) {
    adminTarget.registerView('dashboard', {
      initialized: false,
      loaded: false,
      rendered: false,
      healthy: true,
      error: null,

      init: function () {
        // Prepare sub-view state and event listeners
        if (window.baloaDashboardState) {
          // Ensure all sub-view modules are accessible
          window.baloaDashboardState.activeModule = window.baloaDashboardState.activeModule || 'resumen';
        }
        this.initialized = true;
      },

      validateDependencies: function () {
        try {
          return !!(window.baloaDashboardState && document.querySelector('.dash-kpis'));
        } catch (e) { return false; }
      },

      load: function () {
        // no-op: dashboard data is usually pushed by backend callbacks
      },

      render: function () {
        try {
          // The dashboard UI is primarily reactive (Alpine), but keep a hook
          // so other modules can call `adminTarget.viewRegistry.dashboard.render()`
          this.rendered = true;
        } catch (error) {
          this.error = error;
          this.healthy = false;
          if (adminTarget.logger && typeof adminTarget.logger.error === 'function') {
            adminTarget.logger.error('dashboard', error);
          } else {
            console.error(error);
          }
        }
      },

      refresh: function () { this.load(); this.render(); },

      destroy: function () {},

      recover: function () { this.error = null; this.healthy = true; try { this.init(); this.load(); this.render(); } catch(e){ console.error(e); } },

      // --- migrated helpers (bodies kept identical to original) ---
      updateDonut: function (score) {
        // Reactively managed by Alpine
      },

      updateRadar: function (data) {
        // Reactively managed by Alpine
      },

      calculateCombinedAiScore: function (data) {
        if (!data) return null;
        const llmsScore = admin.moduleScore && admin.moduleScore(data.llms);
        const geoScore = admin.moduleScore && admin.moduleScore(data.geo);
        const aeoScore = admin.moduleScore && admin.moduleScore(data.aeo);

        let sum = 0;
        let weight = 0;

        if ( llmsScore !== null ) {
          sum += llmsScore * 0.25;
          weight += 0.25;
        }
        if ( geoScore !== null ) {
          sum += geoScore * 0.25;
          weight += 0.25;
        }
        if ( aeoScore !== null ) {
          sum += aeoScore * 0.50;
          weight += 0.50;
        }

        if ( weight > 0 ) {
          return Math.round( sum / weight );
        }
        return null;
      },

      updateSidebarBadges: function (data) {
        // Reactively managed by Alpine
      },

      updateAiCard: function (data) {
        // Reactively managed by Alpine
      },

      updateRecommendation: function (problems) {
        // Reactively managed by Alpine
      },

      cacheKpiCardsHtml: function () {
        if (Object.keys(kpiCardsOriginalHtml).length > 0) return;
        const cards = document.querySelectorAll('.dash-kpis .kpi-card');
        cards.forEach((card, index) => {
          const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;
          kpiCardsOriginalHtml[cardId] = card.innerHTML;
        });
      },

      restoreKpiCardsHtml: function () {
        if (Object.keys(kpiCardsOriginalHtml).length === 0) return;
        const cards = document.querySelectorAll('.dash-kpis .kpi-card');
        cards.forEach((card, index) => {
          const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;
          if (kpiCardsOriginalHtml[cardId]) {
            card.innerHTML = kpiCardsOriginalHtml[cardId];
          }
        });
      },

      showMainUIAnalysisLoading: function () {
        const state = window.baloaDashboardState;
        if (state) {
          state.isAnalyzing = true;
        }
      },

      showDashboardError: function (msg) {
        const state = window.baloaDashboardState;
        if (state) {
          state.isAnalyzing = false;
          state.aiRecError = msg;
        }
        const lastAnalyzed = document.getElementById('baloa-last-analyzed');
        if (lastAnalyzed) {
          lastAnalyzed.textContent = 'Error en el análisis';
        }
      },

      adaptApiResponse: function (d) {
        if ( ! d ) return d;
        admin.MODULE_KEYS.forEach(k => {
          if ( d[k] && Array.isArray(d[k].checks) ) {
            d[k].checks.forEach(c => {
              if ( c.severity === 'error' ) {
                c.severity = 'critical';
              }
              if ( c.severity === 'pass' ) {
                c.passed = true;
              }
            });
          }
        });
        return d;
      },

      tallyCheckResults: function (d, problems, correctos) {
        const modules = {};
        admin.MODULE_KEYS.forEach(k => { if ( d[k] ) modules[k] = d[k]; });
        Object.entries(modules).forEach(([modKey, mod]) => {
          if ( ! mod?.checks ) return;
          mod.checks.forEach(c => {
            if ( c.severity === 'pass' ) {
              correctos.push(Object.assign({}, c, { module: modKey }));
            } else {
              problems.push(Object.assign({}, c, { module: modKey }));
            }
          });
        });
      },

      resetResumenState: function () {
        admin.state.activeModule = 'resumen';
        admin.state.activeSeverity = 'all';
        admin.state.activeSearch = '';
        const search = document.getElementById('baloa-problems-search');
        if (search) search.value = '';
        const clear = document.getElementById('baloa-search-clear');
        if (clear) clear.style.display = 'none';
      },

      initWpDashboardState: function (d) {
        admin.state.wpPosts = d.wordpress_data.posts || [];
        admin.state.wpPages = d.wordpress_data.pages || [];
        admin.state.wpActiveTab = 'posts';
        admin.state.wpIsLocal = d.wordpress_data.is_local;
        if (typeof admin.renderWpPostsList === 'function') {
          admin.renderWpPostsList(admin.state.wpIsLocal);
        }
        if (typeof admin.lazyAnalyzeWpContent === 'function') {
          admin.lazyAnalyzeWpContent(admin.state.wpIsLocal);
        }
      },

      renderDashboardResults: function (d) {
        d = this.adaptApiResponse(d);
        admin.state.lastDashboardResult = d;
        admin.state.isAnalyzing = false;

        const problems = [];
        const correctos = [];
        this.tallyCheckResults(d, problems, correctos);

        problems.sort((a, b) => {
          const order = { critical: 0, warning: 1, info: 2 };
          return (order[a.severity] ?? 3) - (order[b.severity] ?? 3);
        });

        admin.state.globalProblems = problems;
        admin.state.globalCorrectos = correctos;
        this.resetResumenState();

        if (d.wordpress_data && d.wordpress_data.is_wordpress) {
          this.initWpDashboardState(d);
        }
      }
    });

    // backward-compatible delegators (preserve old admin.* API)
    var view = adminTarget.viewRegistry && adminTarget.viewRegistry['dashboard'];
    if (view) {
      adminTarget.updateDonut = function() { return view.updateDonut && view.updateDonut.apply(view, arguments); };
      adminTarget.updateRadar = function() { return view.updateRadar && view.updateRadar.apply(view, arguments); };
      adminTarget.calculateCombinedAiScore = function() { return view.calculateCombinedAiScore && view.calculateCombinedAiScore.apply(view, arguments); };
      adminTarget.updateSidebarBadges = function() { return view.updateSidebarBadges && view.updateSidebarBadges.apply(view, arguments); };
      adminTarget.updateAiCard = function() { return view.updateAiCard && view.updateAiCard.apply(view, arguments); };
      adminTarget.updateRecommendation = function() { return view.updateRecommendation && view.updateRecommendation.apply(view, arguments); };
      adminTarget.cacheKpiCardsHtml = function() { return view.cacheKpiCardsHtml && view.cacheKpiCardsHtml.apply(view, arguments); };
      adminTarget.restoreKpiCardsHtml = function() { return view.restoreKpiCardsHtml && view.restoreKpiCardsHtml.apply(view, arguments); };
      adminTarget.showMainUIAnalysisLoading = function() { return view.showMainUIAnalysisLoading && view.showMainUIAnalysisLoading.apply(view, arguments); };
      adminTarget.showDashboardError = function() { return view.showDashboardError && view.showDashboardError.apply(view, arguments); };
      adminTarget.adaptApiResponse = function() { return view.adaptApiResponse && view.adaptApiResponse.apply(view, arguments); };
      adminTarget.tallyCheckResults = function() { return view.tallyCheckResults && view.tallyCheckResults.apply(view, arguments); };
      adminTarget.resetResumenState = function() { return view.resetResumenState && view.resetResumenState.apply(view, arguments); };
      adminTarget.initWpDashboardState = function() { return view.initWpDashboardState && view.initWpDashboardState.apply(view, arguments); };
      adminTarget.renderDashboardResults = function() { return view.renderDashboardResults && view.renderDashboardResults.apply(view, arguments); };
    }
  } else {
    // Fallback: expose the same API on adminTarget when no registry is available
    adminTarget.updateDonut = function (score) { /* Reactively managed by Alpine */ };
    adminTarget.updateRadar = function (data) { /* Reactively managed by Alpine */ };
    adminTarget.calculateCombinedAiScore = function (data) {
      if (!data) return null;
      var llmsScore = admin.moduleScore && admin.moduleScore(data.llms);
      var geoScore = admin.moduleScore && admin.moduleScore(data.geo);
      var aeoScore = admin.moduleScore && admin.moduleScore(data.aeo);
      var sum = 0; var weight = 0;
      if ( llmsScore !== null ) { sum += llmsScore * 0.25; weight += 0.25; }
      if ( geoScore !== null ) { sum += geoScore * 0.25; weight += 0.25; }
      if ( aeoScore !== null ) { sum += aeoScore * 0.50; weight += 0.50; }
      if ( weight > 0 ) { return Math.round( sum / weight ); }
      return null;
    };

    adminTarget.updateSidebarBadges = function (data) { /* Reactively managed by Alpine */ };
    adminTarget.updateAiCard = function (data) { /* Reactively managed by Alpine */ };
    adminTarget.updateRecommendation = function (problems) { /* Reactively managed by Alpine */ };

    adminTarget.cacheKpiCardsHtml = function () {
      if (Object.keys(kpiCardsOriginalHtml).length > 0) return;
      var cards = document.querySelectorAll('.dash-kpis .kpi-card');
      cards.forEach(function(card, index) { var cardId = card.getAttribute('id') || 'kpi-card-index-' + index; kpiCardsOriginalHtml[cardId] = card.innerHTML; });
    };

    adminTarget.restoreKpiCardsHtml = function () {
      if (Object.keys(kpiCardsOriginalHtml).length === 0) return;
      var cards = document.querySelectorAll('.dash-kpis .kpi-card');
      cards.forEach(function(card, index) { var cardId = card.getAttribute('id') || 'kpi-card-index-' + index; if (kpiCardsOriginalHtml[cardId]) { card.innerHTML = kpiCardsOriginalHtml[cardId]; } });
    };

    adminTarget.showMainUIAnalysisLoading = function () { var state = window.baloaDashboardState; if (state) state.isAnalyzing = true; };

    adminTarget.showDashboardError = function (msg) { var state = window.baloaDashboardState; if (state) { state.isAnalyzing = false; state.aiRecError = msg; } var lastAnalyzed = document.getElementById('baloa-last-analyzed'); if (lastAnalyzed) lastAnalyzed.textContent = 'Error en el análisis'; };

    adminTarget.adaptApiResponse = function (d) {
      if ( ! d ) return d;
      admin.MODULE_KEYS.forEach(function(k) { if ( d[k] && Array.isArray(d[k].checks) ) { d[k].checks.forEach(function(c) { if ( c.severity === 'error' ) { c.severity = 'critical'; } if ( c.severity === 'pass' ) { c.passed = true; } }); } });
      return d;
    };

    adminTarget.tallyCheckResults = function (d, problems, correctos) {
      var modules = {};
      admin.MODULE_KEYS.forEach(function(k) { if ( d[k] ) modules[k] = d[k]; });
      Object.entries(modules).forEach(function(entry) { var modKey = entry[0], mod = entry[1]; if ( ! mod || ! mod.checks ) return; mod.checks.forEach(function(c) { if ( c.severity === 'pass' ) { correctos.push(Object.assign({}, c, { module: modKey })); } else { problems.push(Object.assign({}, c, { module: modKey })); } }); });
    };

    adminTarget.resetResumenState = function () { admin.state.activeModule = 'resumen'; admin.state.activeSeverity = 'all'; admin.state.activeSearch = ''; var search = document.getElementById('baloa-problems-search'); if (search) search.value = ''; var clear = document.getElementById('baloa-search-clear'); if (clear) clear.style.display = 'none'; };

    adminTarget.initWpDashboardState = function (d) { admin.state.wpPosts = d.wordpress_data.posts || []; admin.state.wpPages = d.wordpress_data.pages || []; admin.state.wpActiveTab = 'posts'; admin.state.wpIsLocal = d.wordpress_data.is_local; if (typeof admin.renderWpPostsList === 'function') { admin.renderWpPostsList(admin.state.wpIsLocal); } if (typeof admin.lazyAnalyzeWpContent === 'function') { admin.lazyAnalyzeWpContent(admin.state.wpIsLocal); } };

    adminTarget.renderDashboardResults = function (d) {
      d = adminTarget.adaptApiResponse(d);
      admin.state.lastDashboardResult = d;
      admin.state.isAnalyzing = false;

      var urlInput = document.getElementById('baloa-url-input');
      var currentUrl = (urlInput ? urlInput.value.trim() : '') || (d && d.url) || (window.BALOA && window.BALOA.post_url) || '';
      admin.state.url = currentUrl;
      admin.state.analyzedUrl = currentUrl;

      var problems = [];
      var correctos = [];
      adminTarget.tallyCheckResults(d, problems, correctos);
      problems.sort(function(a,b){ var order = { critical: 0, warning: 1, info: 2 }; return (order[a.severity] || 3) - (order[b.severity] || 3); });
      admin.state.globalProblems = problems;
      admin.state.globalCorrectos = correctos;
      adminTarget.resetResumenState();
      if (d.wordpress_data && d.wordpress_data.is_wordpress) { adminTarget.initWpDashboardState(d); }
    };
  }
})();

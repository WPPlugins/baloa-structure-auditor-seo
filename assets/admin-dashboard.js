(function () {
  const admin = window.BALOA_Admin;
  let kpiCardsOriginalHtml = {};

  admin.updateDonut = function (score) {
    // Reactively managed by Alpine
  };

  admin.updateRadar = function (data) {
    // Reactively managed by Alpine
  };

  admin.calculateCombinedAiScore = function (data) {
    if (!data) return null;
    const llmsScore = admin.moduleScore(data.llms);
    const geoScore = admin.moduleScore(data.geo);
    const aeoScore = admin.moduleScore(data.aeo);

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
  };

  admin.updateSidebarBadges = function (data) {
    // Reactively managed by Alpine
  };
 
  admin.updateAiCard = function (data) {
    // Reactively managed by Alpine
  };

  admin.updateRecommendation = function (problems) {
    // Reactively managed by Alpine
  };

  admin.cacheKpiCardsHtml = function () {
    if (Object.keys(kpiCardsOriginalHtml).length > 0) return;
    
    const cards = document.querySelectorAll('.dash-kpis .kpi-card');
    cards.forEach((card, index) => {
      const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;
      kpiCardsOriginalHtml[cardId] = card.innerHTML;
    });
  };

  admin.restoreKpiCardsHtml = function () {
    if (Object.keys(kpiCardsOriginalHtml).length === 0) return;
    
    const cards = document.querySelectorAll('.dash-kpis .kpi-card');
    cards.forEach((card, index) => {
      const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;
      if (kpiCardsOriginalHtml[cardId]) {
        card.innerHTML = kpiCardsOriginalHtml[cardId];
      }
    });
  };

  admin.showMainUIAnalysisLoading = function () {
    const state = window.baloaDashboardState;
    if (state) {
      state.isAnalyzing = true;
    }
  };

  admin.showDashboardError = function (msg) {
    const state = window.baloaDashboardState;
    if (state) {
      state.isAnalyzing = false;
      state.aiRecError = msg;
    }
    const lastAnalyzed = document.getElementById('baloa-last-analyzed');
    if (lastAnalyzed) {
      lastAnalyzed.textContent = 'Error en el análisis';
    }
  };

  admin.adaptApiResponse = function (d) {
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
  };

  admin.tallyCheckResults = function (d, problems, correctos) {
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
  };

  admin.resetResumenState = function () {
    admin.state.activeModule = 'resumen';
    admin.state.activeSeverity = 'all';
    admin.state.activeSearch = '';
    const search = document.getElementById('baloa-problems-search');
    if (search) search.value = '';
    const clear = document.getElementById('baloa-search-clear');
    if (clear) clear.style.display = 'none';
  };

  admin.initWpDashboardState = function (d) {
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
  };

  admin.renderDashboardResults = function (d) {
    d = admin.adaptApiResponse(d);
    admin.state.lastDashboardResult = d;
    admin.state.isAnalyzing = false;

    const problems = [];
    const correctos = [];
    admin.tallyCheckResults(d, problems, correctos);

    problems.sort((a, b) => {
      const order = { critical: 0, warning: 1, info: 2 };
      return (order[a.severity] ?? 3) - (order[b.severity] ?? 3);
    });

    admin.state.globalProblems = problems;
    admin.state.globalCorrectos = correctos;
    admin.resetResumenState();

    if (d.wordpress_data && d.wordpress_data.is_wordpress) {
      admin.initWpDashboardState(d);
    }
  };
})();

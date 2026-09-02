(function () {
  const admin = window.BALOA_Admin;

  admin.updateCwvPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'cwv' || !admin.state.lastDashboardResult) return;

    const d = admin.state.lastDashboardResult;
    const strategyKey = state.cwvStrategy === 'desktop' ? 'cwvDesktop' : 'cwvMobile';
    const cwvData = d[strategyKey] || {};
    const details = cwvData.details || {};

    const source = details.source || 'google_api';
    state.cwvSource = source === 'google_api' ? 'Google PageSpeed API' : 'Estimación Local (DOM/PHP)';
    state.cwvSourceStyle = source === 'google_api'
      ? { background: '#e2fcdb', color: '#1e5a14', border: '1px solid #c2f5b5' }
      : { background: 'rgba(79, 142, 247, 0.1)', color: 'var(--accent-blue)', border: '1px solid rgba(79, 142, 247, 0.2)' };

    admin.mapCwvCategories(state, details.category_scores || {});
    admin.mapCwvMetrics(state, details.metrics || {});
    admin.mapCwvOpportunities(state, details.opportunities || []);
  };

  admin.mapCwvCategories = function (state, catScores) {
    state.cwvPerf = catScores.performance || 0;
    state.cwvSeo = catScores.seo || 0;
    state.cwvAcc = catScores.accessibility || 0;
    state.cwvBp = catScores.best_practices || 0;
  };

  admin.cwvRatingStyle = function (rating) {
    if (rating === 'poor') {
      return { color: 'var(--red)', bg: 'rgba(239, 68, 68, 0.08)' };
    }
    if (rating === 'needs-improvement') {
      return { color: 'var(--orange)', bg: 'rgba(245, 158, 11, 0.08)' };
    }
    return { color: 'var(--green)', bg: 'rgba(16, 185, 129, 0.08)' };
  };

  admin.mapCwvMetrics = function (state, metrics) {
    const keys = ['lcp', 'fid', 'cls', 'fcp', 'inp', 'ttfb'];
    const labels = {
      lcp: 'Largest Contentful Paint (LCP)',
      fid: 'First Input Delay (FID)',
      cls: 'Cumulative Layout Shift (CLS)',
      fcp: 'First Contentful Paint (FCP)',
      inp: 'Interaction to Next Paint (INP)',
      ttfb: 'Time to First Byte (TTFB)'
    };
    state.cwvMetrics = keys.map(key => {
      const met = metrics[key] || {};
      const rating = met.rating || 'good';
      const style = admin.cwvRatingStyle(rating);
      return { key, label: labels[key], display: met.display || 'N/A', rating, color: style.color, bg: style.bg };
    });
  };

  admin.mapCwvOpportunities = function (state, opportunities) {
    state.cwvOpportunities = opportunities.map(opp => ({
      title: opp.title || '',
      desc: opp.desc || '',
      savings: opp.savings || ''
    }));
  };
})();

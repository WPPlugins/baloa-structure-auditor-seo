window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  admin.updateCwvPreview = function () {
    const $panel = $('#view-cwv');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'cwv' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    const d = admin.state.lastDashboardResult;
    
    // Default strategy selection
    if (!admin.state.cwvStrategy) {
      admin.state.cwvStrategy = 'mobile';
    }

    // Get active strategy result
    const strategyKey = admin.state.cwvStrategy === 'desktop' ? 'cwvDesktop' : 'cwvMobile';
    const cwvData = d[strategyKey] || {};
    const details = cwvData.details || {};
    
    // 1. Render data source badge
    const source = details.source || 'google_api';
    const $sourceBadge = $('#baloa-cwv-source-badge');
    if (source === 'google_api') {
      $sourceBadge.text('Google PageSpeed API').css({ 'background': '#e2fcdb', 'color': '#1e5a14', 'border': '1px solid #c2f5b5' });
    } else {
      $sourceBadge.text('Estimación Local (DOM/PHP)').css({ 'background': 'rgba(79, 142, 247, 0.1)', 'color': 'var(--accent-blue)', 'border': '1px solid rgba(79, 142, 247, 0.2)' });
    }

    // 2. Render categories
    const catScores = details.category_scores || {};
    const perf = catScores.performance || 0;
    const seo = catScores.seo || 0;
    const acc = catScores.accessibility || 0;
    const bp = catScores.best_practices || 0;

    const setGauge = ($circle, $textVal, score) => {
      $textVal.text(score);
      const dashValue = score + ', 100';
      $circle.attr('stroke-dasharray', dashValue);

      // Semantic colors
      let color = 'var(--red)';
      if (score >= 90) {
        color = 'var(--green)';
      } else if (score >= 50) {
        color = 'var(--orange)';
      }
      $circle.attr('stroke', color);
    };

    setGauge($('#baloa-cwv-perf-circle'), $('#baloa-cwv-perf-val'), perf);
    setGauge($('#baloa-cwv-seo-circle'), $('#baloa-cwv-seo-val'), seo);
    setGauge($('#baloa-cwv-acc-circle'), $('#baloa-cwv-acc-val'), acc);
    setGauge($('#baloa-cwv-bp-circle'), $('#baloa-cwv-bp-val'), bp);

    // 3. Render metrics list
    const metrics = details.metrics || {};
    const $metricsList = $('#baloa-cwv-metrics-list');
    $metricsList.empty();

    const metricItems = [
      { key: 'lcp', label: 'Largest Contentful Paint (LCP)' },
      { key: 'cls', label: 'Cumulative Layout Shift (CLS)' },
      { key: 'inp', label: 'Interaction to Next Paint (INP)' },
      { key: 'fcp', label: 'First Contentful Paint (FCP)' },
      { key: 'ttfb', label: 'Time to First Byte (TTFB)' },
      { key: 'speed_index', label: 'Speed Index' }
    ];

    metricItems.forEach(item => {
      const data = metrics[item.key] || {};
      const rating = data.rating || 'good';
      const display = data.display || '—';

      let statusColor = 'var(--green)';
      let statusBg = 'rgba(16, 185, 129, 0.08)';
      if (rating === 'poor') {
        statusColor = 'var(--red)';
        statusBg = 'rgba(239, 68, 68, 0.08)';
      } else if (rating === 'needs-improvement') {
        statusColor = 'var(--orange)';
        statusBg = 'rgba(245, 158, 11, 0.08)';
      }

      const card = $('<div>').css({
        'background': 'var(--bg-primary)',
        'border': '1px solid var(--border)',
        'border-radius': '6px',
        'padding': '12px',
        'display': 'flex',
        'flex-direction': 'column',
        'gap': '4px'
      });
      card.append('<span style="font-size:11px; color:var(--text-muted); font-weight:700;">' + item.label + '</span>');
      card.append('<span style="font-size:18px; font-weight:800; color:' + statusColor + ';">' + admin.escHtml(display) + '</span>');
      card.append('<span style="font-size:9px; font-weight:bold; color:' + statusColor + '; background:' + statusBg + '; padding:2px 6px; border-radius:4px; align-self:flex-start;">' + rating.toUpperCase().replace('-', ' ') + '</span>');

      $metricsList.append(card);
    });

    // 4. Render Opportunities list
    const opportunities = details.opportunities || [];
    const $oppsList = $('#baloa-cwv-opportunities-list');
    $oppsList.empty();

    if (opportunities.length === 0) {
      $oppsList.append('<div style="color:var(--text-muted); font-size:12px; font-style:italic; text-align:center; padding:20px;">Sin oportunidades detectadas o estimación local limpia.</div>');
    } else {
      opportunities.forEach(opp => {
        const row = $('<div>').css({
          'background': 'var(--bg-primary)',
          'border': '1px solid var(--border)',
          'border-radius': '6px',
          'padding': '10px',
          'font-size': '12px',
          'display': 'flex',
          'justify-content': 'space-between',
          'align-items': 'center'
        });
        const left = $('<div>');
        left.append('<strong style="color:var(--text-primary); display:block;">' + admin.escHtml(opp.title) + '</strong>');
        left.append('<span style="font-size:11px; color:var(--text-muted);">' + admin.escHtml(opp.desc) + '</span>');
        row.append(left);

        if (opp.savings) {
          row.append('<span style="font-size:11px; font-weight:bold; color:var(--red); white-space:nowrap; background:rgba(239, 68, 68, 0.08); padding:4px 8px; border-radius:4px;">Ahorro: ' + admin.escHtml(opp.savings) + '</span>');
        }

        $oppsList.append(row);
      });
    }
  };

  // Bind tab toggles
  $(document).on('click', '.cwv-strategy-tab', function (e) {
    e.preventDefault();
    $('.cwv-strategy-tab').removeClass('active').css({ 'background': 'var(--bg-primary)', 'color': 'var(--text-muted)' });
    $(this).addClass('active').css({ 'background': 'var(--bg-secondary)', 'color': 'var(--text-primary)' });
    admin.state.cwvStrategy = $(this).data('strategy');
    admin.updateCwvPreview();
  });
});

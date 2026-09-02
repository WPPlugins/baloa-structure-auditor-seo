/* global BALOA */
if (typeof window.BALOA_Admin !== 'undefined') {
  const admin = window.BALOA_Admin;
  let kpiCardsOriginalHtml = {};

  admin.updateDonut = function (score) {
    const tier   = admin.scoreTier(score);
    const offset = admin.DONUT_CIRC - ( Math.max(0, Math.min(100, score)) / 100 ) * admin.DONUT_CIRC;
    const donutFill = document.querySelector('.donut-fill');
    if (donutFill) {
      donutFill.style.strokeDasharray = admin.DONUT_CIRC;
      donutFill.style.strokeDashoffset = offset;
      donutFill.style.stroke = tier.color;
    }
    const status = document.getElementById('baloa-global-status');
    if (status) {
      status.textContent = tier.label;
      status.className = 'donut-status ' + tier.tier;
      status.style.color = tier.color;
    }
  };

  admin.updateRadar = function (data) {
    const cx = 100;
    const cy = 100;
    const pts = admin.RADAR_AXES.map(function (axis) {
      const mod   = data[axis.key];
      const score = admin.moduleScore(mod);
      const t     = score === null ? 0 : Math.max(0, Math.min(100, score)) / 100;
      const x     = cx + (axis.x - cx) * t;
      const y     = cy + (axis.y - cy) * t;
      return x.toFixed(1) + ',' + y.toFixed(1);
    });
    const poly = document.getElementById('baloa-radar-data');
    if (poly) {
      const avg = admin.scoreTier(data.global_score ?? 0);
      poly.setAttribute('points', pts.join(' '));
      poly.style.stroke = avg.color;
      poly.style.fill = admin.hexToRgba(avg.color, 0.15);
    }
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
    document.querySelectorAll('[data-score-for]').forEach(function (el) {
      const key = el.getAttribute('data-score-for');
      let score = null;
      if ( key === 'llms' ) {
        score = admin.calculateCombinedAiScore(data);
      } else {
        const mod = data[key];
        score = admin.moduleScore(mod);
      }
      
      if ( score === null ) {
        if ( key === 'eeat' ) {
          el.textContent = 'N/A';
          el.className = 'score-badge badge-orange';
          el.setAttribute('title', 'Analizando senales E-E-A-T (Experience, Expertise, Authoritativeness, Trustworthiness)');
        } else {
          el.textContent = '—';
          el.className = 'score-badge badge-orange';
          el.removeAttribute('title');
        }
        return;
      }
      el.textContent = score;
      el.className = 'score-badge ' + admin.badgeClass(score);
      el.removeAttribute('title');
    });
  };
 
  admin.updateAiCard = function (data) {
    const aiScore = admin.calculateCombinedAiScore(data);
    const tier    = admin.scoreTier(aiScore ?? 0);
    const aiScoreEl = document.getElementById('baloa-ai-card-score');
    if (aiScoreEl) aiScoreEl.textContent = aiScore === null ? '—' : aiScore;
    const aiLabelEl = document.getElementById('baloa-ai-label');
    if (aiLabelEl) {
      aiLabelEl.textContent = aiScore === null ? '' : tier.label;
      aiLabelEl.className = 'ai-score-label ' + tier.tier;
    }
    const aiDescEl = document.getElementById('baloa-ai-desc');
    if (aiDescEl) {
      if ( aiScore !== null && aiScore < 40 ) {
        aiDescEl.textContent = 'La visibilidad para IA es baja. Revisa llms.txt, estructura de respuestas y políticas en robots.txt.';
      } else if ( aiScore !== null && aiScore < 60 ) {
        aiDescEl.textContent = 'Hay margen de mejora en GEO y señales para crawlers de IA.';
      } else {
        aiDescEl.textContent = 'Tu contenido tiene buena visibilidad para sistemas de IA, pero puedes seguir optimizando.';
      }
    }

    // Sub-score bars (aeo=50%, llms=25%, geo=25%)
    var subs = [
      { key: 'aeo',  bar: 'baloa-ai-bar-aeo',  val: 'baloa-ai-val-aeo' },
      { key: 'llms', bar: 'baloa-ai-bar-llms', val: 'baloa-ai-val-llms' },
      { key: 'geo',  bar: 'baloa-ai-bar-geo',  val: 'baloa-ai-val-geo' }
    ];
    subs.forEach(function (s) {
      var score = admin.moduleScore(data[s.key]);
      var barEl = document.getElementById(s.bar);
      var valEl = document.getElementById(s.val);
      if (score !== null && score !== undefined) {
        if (valEl) valEl.textContent = score;
        if (barEl) barEl.style.width = Math.max(0, Math.min(100, score)) + '%';
      } else {
        if (valEl) valEl.textContent = '—';
        if (barEl) barEl.style.width = '0%';
      }
    });

    // Contextual tip
    var tipBox = document.getElementById('baloa-ai-tip-box');
    var tipText = document.getElementById('baloa-ai-tip-text');
    if (tipText) {
      if (aiScore === null) {
        tipText.textContent = 'Ejecuta un análisis para recibir un tip personalizado según tu puntuación.';
      } else if (aiScore < 40) {
        tipText.textContent = 'Prioriza crear o mejorar tu archivo llms.txt con resúmenes estructurados. Asegúrate de que tus páginas clave tengan datos semánticos bien definidos y revisa que robots.txt no bloquee crawlers de IA.';
      } else if (aiScore < 60) {
        tipText.textContent = 'Refuerza las señales de autoría y entidad (EEAT) en tu contenido. Incluye citas, fuentes verificables y estructura de preguntas frecuentes para mejorar la visibilidad en motores de respuesta.';
      } else if (aiScore < 80) {
        tipText.textContent = 'Optimiza el formato de tu contenido para fragmentos destacados: listas numeradas, tablas comparativas y respuestas concisas. Esto mejora tu posicionamiento en asistentes de IA.';
      } else {
        tipText.textContent = 'Excelente visibilidad IA. Para mantenerla, actualiza periódicamente tus contenidos clave, monitorea cambios en los algoritmos de los principales asistentes y expande tu cobertura semántica con nuevos términos relacionados.';
      }
    }
  };

  admin.updateRecommendation = function (problems) {
    const recTitle = document.getElementById('baloa-rec-title');
    const recDesc = document.getElementById('baloa-rec-desc');
    const recBtn = document.getElementById('baloa-rec-btn');

    if ( ! problems.length ) {
      if (recTitle) recTitle.textContent = 'Sin problemas críticos';
      if (recDesc) recDesc.textContent = 'Mantén el monitoreo periódico y revisa advertencias menores.';
      if (recBtn) recBtn.disabled = true;
      return;
    }
    const top = problems[0];
    if (recTitle) recTitle.textContent = top.title || top.id || 'Mejora detectada';
    if (recDesc) recDesc.innerHTML = admin.escHtml(top.recommendation || top.why || 'Revisa este punto en el módulo ' + (top.module || '') + '.');
    if (recBtn) recBtn.disabled = false;
  };

  admin.cacheKpiCardsHtml = function () {
    if (Object.keys(kpiCardsOriginalHtml).length > 0) return;
    
    document.querySelectorAll('.dash-kpis .kpi-card').forEach(function(card, index) {
      const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;
      kpiCardsOriginalHtml[cardId] = card.innerHTML;
    });
  };

  admin.restoreKpiCardsHtml = function () {
    const wrap = document.querySelector('.baloa-dashboard-main') || document.querySelector('.wrap');
    if (wrap) wrap.classList.remove('is-analyzing');

    if (Object.keys(kpiCardsOriginalHtml).length === 0) return;
    
    document.querySelectorAll('.dash-kpis .kpi-card').forEach(function(card, index) {
      const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;
      if (kpiCardsOriginalHtml[cardId]) {
        card.innerHTML = kpiCardsOriginalHtml[cardId];
      }
    });
  };

  admin.showMainUIAnalysisLoading = function () {
    const wrap = document.querySelector('.baloa-dashboard-main') || document.querySelector('.wrap');
    if (wrap) wrap.classList.add('is-analyzing');

    admin.cacheKpiCardsHtml();

    document.querySelectorAll('.dash-kpis .kpi-card').forEach(function(card, index) {
      const cardId = card.getAttribute('id') || 'kpi-card-index-' + index;

      if (cardId.indexOf('kpi-card-index-0') !== -1) {
        card.innerHTML =
          '<div class="kpi-title">SEO Score</div>' +
          '<div class="baloa-skeleton baloa-skeleton-circle" style="margin-top: 12px;"></div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 70px; margin: 16px auto 0; height: 14px;"></div>';
      } else if (cardId.indexOf('kpi-card-index-1') !== -1) {
        card.innerHTML =
          '<div class="kpi-title">Legibilidad</div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 50px; height: 32px; margin: 26px auto 26px;"></div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 70px; margin: 0 auto; height: 14px;"></div>';
      } else if (cardId.indexOf('kpi-card-index-2') !== -1) {
        card.innerHTML =
          '<div class="kpi-title">IA / Visibilidad</div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 50px; height: 32px; margin: 26px auto 26px;"></div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 70px; margin: 0 auto; height: 14px;"></div>';
      } else if (cardId.indexOf('kpi-card-index-3') !== -1) {
        card.innerHTML =
          '<div class="kpi-title" style="margin-bottom:0">Problemas encontrados</div>' +
          '<div style="display:flex; flex-direction:column; gap:16px; margin-top:20px; width:100%;">' +
            '<div style="display:flex; align-items:center; gap:8px;">' +
              '<div class="baloa-skeleton" style="width:16px; height:16px; border-radius:50%; flex-shrink: 0;"></div>' +
              '<div class="baloa-skeleton baloa-skeleton-text" style="width:70%; height:12px; margin:0;"></div>' +
            '</div>' +
            '<div style="display:flex; align-items:center; gap:8px;">' +
              '<div class="baloa-skeleton" style="width:16px; height:16px; border-radius:50%; flex-shrink: 0;"></div>' +
              '<div class="baloa-skeleton baloa-skeleton-text" style="width:60%; height:12px; margin:0;"></div>' +
            '</div>' +
            '<div style="display:flex; align-items:center; gap:8px;">' +
              '<div class="baloa-skeleton" style="width:16px; height:16px; border-radius:50%; flex-shrink: 0;"></div>' +
              '<div class="baloa-skeleton baloa-skeleton-text" style="width:50%; height:12px; margin:0;"></div>' +
            '</div>' +
          '</div>';
      } else if (cardId === 'baloa-time-kpi-card' || cardId === 'baloa-wp-kpi-card') {
        card.innerHTML =
          '<div class="baloa-skeleton" style="width: 32px; height: 32px; border-radius: 50%; margin: 8px auto 12px;"></div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 80px; height: 28px; margin: 0 auto 12px;"></div>' +
          '<div class="baloa-skeleton baloa-skeleton-text" style="width: 100px; height: 12px; margin: 0 auto 8px;"></div>';
      }
    });

    let skeletonListHtml = '';
    for (let i = 0; i < 3; i++) {
      skeletonListHtml += 
        '<div class="problem-card" style="opacity: 0.85; border: 1px solid var(--border); padding: 24px; display: flex; align-items: flex-start; gap: 24px; margin-bottom: 16px;">' +
          '<div class="prob-left-col" style="width: 80px; flex-shrink: 0; text-align: center;">' +
            '<div class="baloa-skeleton" style="width: 36px; height: 36px; border-radius: 50%; margin: 0 auto 8px;"></div>' +
            '<div class="baloa-skeleton" style="width: 60px; height: 16px; border-radius: 4px; margin: 0 auto;"></div>' +
          '</div>' +
          '<div class="prob-content" style="flex: 1;">' +
            '<div class="baloa-skeleton baloa-skeleton-title" style="width: 40%; height: 20px; margin-bottom: 12px;"></div>' +
            '<div class="baloa-skeleton baloa-skeleton-text" style="width: 85%; height: 14px; margin-bottom: 8px;"></div>' +
            '<div class="baloa-skeleton baloa-skeleton-text" style="width: 60%; height: 14px; margin-bottom: 16px;"></div>' +
            '<div style="display: flex; gap: 8px;">' +
              '<div class="baloa-skeleton" style="width: 120px; height: 20px; border-radius: 4px;"></div>' +
              '<div class="baloa-skeleton" style="width: 100px; height: 20px; border-radius: 4px;"></div>' +
              '<div class="baloa-skeleton" style="width: 80px; height: 20px; border-radius: 4px;"></div>' +
            '</div>' +
          '</div>' +
          '<div class="prob-divider" style="width: 1px; background: var(--border); align-self: stretch; margin: 0 16px;"></div>' +
          '<div class="prob-right" style="width: 380px; flex-shrink: 0;">' +
            '<div class="baloa-skeleton" style="width: 100%; height: 48px; border-radius: 6px; margin-bottom: 12px;"></div>' +
            '<div style="display: flex; gap: 8px; justify-content: flex-end; width: 100%;">' +
              '<div class="baloa-skeleton" style="flex: 1; height: 32px; border-radius: 6px;"></div>' +
              '<div class="baloa-skeleton" style="flex: 1; height: 32px; border-radius: 6px;"></div>' +
              '<div class="baloa-skeleton" style="flex: 1; height: 32px; border-radius: 6px;"></div>' +
            '</div>' +
          '</div>' +
        '</div>';
    }
    const probList = document.getElementById('baloa-problems-list');
    if (probList) probList.innerHTML = skeletonListHtml;
  };

  admin.showDashboardError = function (msg) {
    admin.restoreKpiCardsHtml();
    const probList = document.getElementById('baloa-problems-list');
    if (probList) {
      probList.innerHTML = '<div style="text-align:center;color:#ef4444;padding:20px;">✗ ' + admin.escHtml(msg) + '</div>';
    }
    const lastText = document.getElementById('baloa-last-analyzed');
    if (lastText) lastText.textContent = 'Error en el análisis';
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

  admin.renderDashboardResults = function (d) {
    d = admin.adaptApiResponse(d);
    admin.restoreKpiCardsHtml();
    admin.state.lastDashboardResult = d;

    // 1. UPDATE KPIs (Top Row)
    const gScore = d.global_score ?? 0;
    const scoreValEl = document.getElementById('baloa-global-score');
    if (scoreValEl) scoreValEl.textContent = gScore;

    const gTier = admin.scoreTier(gScore);
    const gStatusEl = document.getElementById('baloa-global-status');
    if (gStatusEl) {
      gStatusEl.textContent = gTier.label;
      gStatusEl.className = 'kpi-footer ' + (gScore >= 80 ? 'good' : (gScore >= 50 ? 'warning' : 'critical'));
    }
    
    // Animate Circle
    const circle = document.getElementById('baloa-global-donut');
    if (circle) {
      const radius = circle.r.baseVal.value;
      const circumference = radius * 2 * Math.PI;
      const offset = circumference - (gScore / 100) * circumference;
      circle.style.strokeDashoffset = offset;
      circle.style.stroke = gTier.color;
    }

    const readScore = admin.moduleScore(d.readability) ?? 0;
    const readScoreEl = document.getElementById('baloa-read-score');
    if (readScoreEl) readScoreEl.textContent = readScore;
    const readStatusEl = document.getElementById('baloa-read-status');
    if (readStatusEl) {
      readStatusEl.textContent = admin.scoreTier(readScore).label;
      readStatusEl.className = 'kpi-footer ' + (readScore >= 80 ? 'good' : (readScore >= 50 ? 'warning' : 'critical'));
    }

    const combinedAiScore = admin.calculateCombinedAiScore(d);
    const finalAiScore = combinedAiScore ?? 0;
    const aiScoreEl = document.getElementById('baloa-ai-score');
    if (aiScoreEl) aiScoreEl.textContent = finalAiScore;
    const aiStatusEl = document.getElementById('baloa-ai-status');
    if (aiStatusEl) {
      aiStatusEl.textContent = admin.scoreTier(finalAiScore).label;
      aiStatusEl.className = 'kpi-footer ' + (finalAiScore >= 80 ? 'good' : (finalAiScore >= 50 ? 'warning' : 'critical'));
    }

    admin.updateAiCard(d);

    // 2. TALLY ALL STATS
    let total = 0, critical = 0, warning = 0, good = 0;
    const modules = {};
    admin.MODULE_KEYS.forEach(k => { if ( d[k] ) modules[k] = d[k]; });

    const problems = [];
    const correctos = [];

    let skipped = 0;
    Object.entries(modules).forEach(([modKey, mod]) => {
      if ( mod?.skipped || mod?.error ) {
        skipped++;
        return;
      }
      if ( ! mod?.checks ) return;
      mod.checks.forEach(c => {
        total++;
        if ( c.severity === 'pass' ) {
          good++;
          correctos.push(Object.assign({}, c, { module: modKey }));
        } else {
          if ( c.severity === 'critical' ) critical++;
          else warning++;
          problems.push(Object.assign({}, c, { module: modKey }));
        }
      });
    });

    const countCritEl = document.getElementById('baloa-count-crit');
    if (countCritEl) countCritEl.textContent = critical;
    const countWarnEl = document.getElementById('baloa-count-warn');
    if (countWarnEl) countWarnEl.textContent = warning;
    const countPassEl = document.getElementById('baloa-count-pass');
    if (countPassEl) countPassEl.textContent = good;
    const countSkippedEl = document.getElementById('baloa-count-skipped');
    if (countSkippedEl) countSkippedEl.textContent = skipped;

    // 3. COMPILE LISTS AND RENDER
    problems.sort((a, b) => {
      const order = { critical: 0, warning: 1, info: 2 };
      return (order[a.severity] ?? 3) - (order[b.severity] ?? 3);
    });

    admin.state.globalProblems = problems;
    admin.state.globalCorrectos = correctos;

    // Time estimate Heuristic
    let totalMin = 0;
    problems.forEach(p => totalMin += admin.getHeuristics(p, p.module, p.severity).tiempo_min);
    const timeEstEl = document.getElementById('baloa-time-est');
    if (timeEstEl) timeEstEl.innerHTML = totalMin + ' <span>min</span>';

    admin.state.activeModule = 'resumen';
    admin.state.activeSeverity = 'all';
    admin.state.activeSearch = '';
    
    const searchInp = document.getElementById('baloa-problems-search');
    if (searchInp) searchInp.value = '';
    const searchClr = document.getElementById('baloa-search-clear');
    if (searchClr) searchClr.style.display = 'none';

    document.querySelectorAll('.filter-chip').forEach(el => el.classList.remove('active'));
    const allChip = document.querySelector('.filter-chip[data-severity="all"]');
    if (allChip) allChip.classList.add('active');

    const probTitle = document.getElementById('baloa-prob-section-title');
    if (probTitle) probTitle.textContent = 'Problemas por Prioridad: Resumen General';
    
    if (typeof admin.applyProblemsFilters === 'function') {
      admin.applyProblemsFilters();
    }

    // RENDER CONDICIONAL DE WORDPRESS
    const timeKpiCard = document.getElementById('baloa-time-kpi-card');
    const wpKpiCard = document.getElementById('baloa-wp-kpi-card');
    const wpToggleGroup = document.getElementById('baloa-wp-toggle-group');
    const qwTitleText = document.getElementById('baloa-qw-title-text');
    const qwIconSymbol = document.getElementById('baloa-qw-icon-symbol');
    const wpStatusText = document.getElementById('baloa-wp-status-text');

    if (d.wordpress_data && d.wordpress_data.is_wordpress) {
      admin.state.wpPosts = d.wordpress_data.posts || [];
      admin.state.wpPages = d.wordpress_data.pages || [];
      admin.state.wpActiveTab = 'posts';

      if (timeKpiCard) timeKpiCard.style.display = 'none';
      if (wpKpiCard) wpKpiCard.style.display = 'flex';
      if (wpToggleGroup) wpToggleGroup.style.display = 'flex';
      if (qwTitleText) qwTitleText.textContent = 'Optimizador de Contenido WP';
      if (qwIconSymbol) qwIconSymbol.textContent = '🌐';
      if (wpStatusText) wpStatusText.textContent = 'Cargando optimizaciones...';

      admin.state.wpIsLocal = d.wordpress_data.is_local;
      if (typeof admin.renderWpPostsList === 'function') {
        admin.renderWpPostsList(admin.state.wpIsLocal);
      }
      if (typeof admin.lazyAnalyzeWpContent === 'function') {
        admin.lazyAnalyzeWpContent(admin.state.wpIsLocal);
      }
    } else {
      if (timeKpiCard) timeKpiCard.style.display = 'flex';
      if (wpKpiCard) wpKpiCard.style.display = 'none';
      if (wpToggleGroup) wpToggleGroup.style.display = 'none';
      if (qwTitleText) qwTitleText.textContent = 'Quick wins';
      if (qwIconSymbol) qwIconSymbol.textContent = '⚡';

      if (typeof admin.renderQuickWinsAndCorrectos === 'function') {
        admin.renderQuickWinsAndCorrectos(problems, correctos);
      }
    }

    admin.updateSidebarBadges(d);
  };
}

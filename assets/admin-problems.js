if (typeof window.BALOA_Admin !== 'undefined') {
  const admin = window.BALOA_Admin;
  admin.state = admin.state || {};

  // Estado adicional del módulo Resolver Problemas
  if (typeof admin.state.selectedProblemId === 'undefined') {
    admin.state.selectedProblemId = null;
  }
  if (typeof admin.state.showOnlyIgnored === 'undefined') {
    admin.state.showOnlyIgnored = false;
  }
  if (typeof admin.state.currentProblemStep === 'undefined') {
    admin.state.currentProblemStep = 2; // Paso 2: Revisar por defecto
  }
  if (typeof admin.state.activeProblemFilter === 'undefined') {
    admin.state.activeProblemFilter = 'all';
  }
  if (typeof admin.state.activeSearch === 'undefined') {
    admin.state.activeSearch = '';
  }

  // ── GESTIÓN DE PROBLEMAS IGNORADOS (LocalStorage) ──
  admin.getIgnoredProblems = function () {
    try {
      const stored = localStorage.getItem('baloa_ignored_problems');
      return stored ? JSON.parse(stored) : [];
    } catch (e) {
      return [];
    }
  };

  admin.isProblemIgnored = function (problemId) {
    const list = admin.getIgnoredProblems();
    return list.includes(problemId);
  };

  admin.toggleIgnoredProblem = function (problemId) {
    let list = admin.getIgnoredProblems();
    if (list.includes(problemId)) {
      list = list.filter(id => id !== problemId);
    } else {
      list.push(problemId);
    }
    try {
      localStorage.setItem('baloa_ignored_problems', JSON.stringify(list));
    } catch (e) {}

    admin.applyProblemsFilters();
  };

  // ── STEPPER CONTROLLER (4 PASOS INTERACTIVOS) ──
  admin.setStepperStep = function (stepNum) {
    admin.state.currentProblemStep = stepNum;
    const stepper = document.getElementById('baloa-prob-stepper');
    if (!stepper) return;

    stepper.querySelectorAll('.baloa-prob-step').forEach(stepEl => {
      const num = parseInt(stepEl.getAttribute('data-step'), 10);
      stepEl.classList.remove('active', 'completed');
      if (num === stepNum) {
        stepEl.classList.add('active');
        stepEl.setAttribute('aria-selected', 'true');
      } else if (num < stepNum) {
        stepEl.classList.add('completed');
        stepEl.setAttribute('aria-selected', 'false');
      } else {
        stepEl.setAttribute('aria-selected', 'false');
      }
    });
  };

  // ── TRIGGER VERIFICACIÓN / RE-ESCÁNER SEGURO (PASOS 1 Y 4) ──
  admin.triggerVerifyScan = function (targetStep) {
    targetStep = targetStep || 4;
    admin.state.currentProblemStep = targetStep;
    admin.setStepperStep(targetStep);

    // Asegurar que el input de URL tenga un valor válido
    const input = document.getElementById('baloa-url-input');
    let url = (input ? input.value.trim() : '') || (admin.state && admin.state.lastUrl) || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '';
    if (!url) {
      try {
        url = localStorage.getItem('baloa_structure_auditor_seo_last_url') || '';
      } catch(e) {}
    }

    if (input && !input.value && url) {
      input.value = url;
    }

    // Feedback visual inmediato en el detalle
    const detailViewEl = document.getElementById('baloa-prob-detail-view');
    if (detailViewEl) {
      detailViewEl.innerHTML =
        '<div class="baloa-sol-loading" style="padding: 44px 20px; text-align: center; color: var(--text-secondary);">' +
          '<div style="font-size: 36px; margin-bottom: 12px; display: inline-block; animation: spin 1.5s linear infinite;">🔄</div>' +
          '<h3 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 6px 0;">Verificando correcciones en tu página...</h3>' +
          '<p style="font-size: 13px; color: var(--text-muted); margin: 0 auto; max-width: 380px; line-height: 1.5;">Re-analizando el documento para validar que las soluciones aplicadas surtieron efecto.</p>' +
        '</div>';
    }

    const analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
    if (analyzeBtnDash) {
      analyzeBtnDash.click();
    }
  };

  // ── ACTUALIZACIÓN DE CONTADORES Y ESTADO DE CHIPS ──
  admin.updateFilterChipCounts = function () {
    const allProblems = admin.state.globalProblems || [];
    const ignoredIds = admin.getIgnoredProblems();
    const activeProbs = allProblems.filter(p => !ignoredIds.includes(p.id));

    const totalCount = activeProbs.length;
    const critCount = activeProbs.filter(p => p.severity === 'critical' || p.severity === 'error').length;
    const warnCount = activeProbs.filter(p => p.severity === 'warning').length;
    const autoCount = activeProbs.filter(p => p.supports_autofix === true).length;

    const elTotal = document.getElementById('baloa-prob-total-count');
    if (elTotal) elTotal.textContent = totalCount;

    const elAll = document.getElementById('chip-count-all');
    if (elAll) elAll.textContent = totalCount;

    const elCrit = document.getElementById('chip-count-critical');
    if (elCrit) elCrit.textContent = critCount;

    const elWarn = document.getElementById('chip-count-warning');
    if (elWarn) elWarn.textContent = warnCount;

    const elAuto = document.getElementById('chip-count-autofix');
    if (elAuto) elAuto.textContent = autoCount;

    const ignoredText = document.getElementById('baloa-prob-ignored-text');
    if (ignoredText) {
      if (admin.state.showOnlyIgnored) {
        ignoredText.textContent = '← Volver a problemas encontrados (' + totalCount + ')';
      } else {
        ignoredText.textContent = 'Ver problemas ignorados (' + ignoredIds.length + ')';
      }
    }
  };

  // ── FILTRADO Y APLICACIÓN DE ESTADO ──
  admin.applyProblemsFilters = function () {
    const allProblems = admin.state.globalProblems || [];
    const ignoredIds = admin.getIgnoredProblems();

    admin.updateFilterChipCounts();

    let filtered = allProblems;

    // Filtro por módulo específico si no estamos en resumen o problemas
    if ( admin.state.activeModule !== 'resumen' && admin.state.activeModule !== 'problemas' ) {
      if ( admin.state.activeModule === 'llms' ) {
        filtered = filtered.filter(p => p.module === 'llms' || p.module === 'geo');
      } else if ( admin.state.activeModule === 'eeat' ) {
        filtered = filtered.filter(p => p.module === 'eeat' || p.module === 'geo');
      } else {
        filtered = filtered.filter(p => p.module === admin.state.activeModule);
      }
    }

    // Filtro de ignorados vs activos
    if (admin.state.showOnlyIgnored) {
      filtered = filtered.filter(p => ignoredIds.includes(p.id));
    } else {
      filtered = filtered.filter(p => !ignoredIds.includes(p.id));
    }

    // Filtro por Chip de Problemas (all, critical, warning, autofix)
    const probFilter = admin.state.activeProblemFilter || 'all';
    if (probFilter === 'critical') {
      filtered = filtered.filter(p => p.severity === 'critical' || p.severity === 'error');
    } else if (probFilter === 'warning') {
      filtered = filtered.filter(p => p.severity === 'warning');
    } else if (probFilter === 'autofix') {
      filtered = filtered.filter(p => p.supports_autofix === true);
    }

    // Filtro por Severidad adicional si viene de KPIs
    if ( admin.state.activeSeverity && admin.state.activeSeverity !== 'all' && probFilter === 'all' ) {
      if ( admin.state.activeSeverity === 'critical' ) {
        filtered = filtered.filter(p => p.severity === 'critical' || p.severity === 'error');
      } else if ( admin.state.activeSeverity === 'warning' ) {
        filtered = filtered.filter(p => p.severity === 'warning');
      } else if ( admin.state.activeSeverity === 'improvement' ) {
        filtered = filtered.filter(p => p.severity === 'improvement' || p.severity === 'mejora');
      } else if ( admin.state.activeSeverity === 'info' ) {
        filtered = filtered.filter(p => p.severity === 'info' || p.severity === 'information');
      }
    }

    // Filtro por Búsqueda de Texto
    if ( admin.state.activeSearch ) {
      const q = admin.state.activeSearch.toLowerCase().trim();
      filtered = filtered.filter(p => {
        const title = (p.title || p.id || '').toLowerCase();
        const desc = (p.recommendation || '').toLowerCase();
        const why = (p.why || '').toLowerCase();
        const modName = (admin.getModuleName ? admin.getModuleName(p.module) : (p.module || '')).toLowerCase();
        return title.includes(q) || desc.includes(q) || why.includes(q) || modName.includes(q);
      });
    }

    // Ordenar problemas por prioridad de impacto y soporte de AutoFix
    filtered.sort((a, b) => {
      const tierWeight = { high: 3, medium: 2, low: 1 };
      const pA = tierWeight[a.priority_tier] || (a.severity === 'critical' || a.severity === 'error' ? 3 : (a.severity === 'warning' ? 2 : 1));
      const pB = tierWeight[b.priority_tier] || (b.severity === 'critical' || b.severity === 'error' ? 3 : (b.severity === 'warning' ? 2 : 1));
      if (pB !== pA) return pB - pA;
      const autoA = a.supports_autofix ? 1 : 0;
      const autoB = b.supports_autofix ? 1 : 0;
      if (autoB !== autoA) return autoB - autoA;
      return (b.score_impact_pts || 0) - (a.score_impact_pts || 0);
    });

    admin.renderProblemsAccordion(filtered);
    if ( typeof admin.updateSocialPreview === 'function' ) {
      admin.updateSocialPreview();
    }
  };

  // ── RENDERIZADO MASTER-DETAIL (COLUMNA IZQUIERDA Y DERECHA) ──
  admin.renderProblemsAccordion = function (problemsList) {
    const masterListEl = document.getElementById('baloa-problems-list');
    const detailViewEl = document.getElementById('baloa-prob-detail-view');
    if (!masterListEl) return;

    // 1. EMPTY STATE HANDLING
    if (!problemsList || problemsList.length === 0) {
      const globalTotal = (admin.state.globalProblems || []).length;
      const checkIcon = (typeof window.baloa !== 'undefined' && typeof window.baloa.icon === 'function')
        ? window.baloa.icon('check-circle-2', { size: 32 })
        : '✓';

      if (globalTotal === 0) {
        masterListEl.innerHTML =
          '<div class="baloa-prob-empty-state success" style="padding: 24px; text-align: center;">' +
            '<div class="baloa-prob-empty-icon" style="margin-bottom: 8px; color: var(--green);">' + checkIcon + '</div>' +
            '<h3 class="baloa-prob-empty-title" style="font-size: 15px; font-weight: 700; margin: 0 0 4px 0;">Todo está en orden</h3>' +
            '<p class="baloa-prob-empty-desc" style="font-size: 12.5px; color: var(--text-muted); margin: 0;">No encontramos problemas pendientes.</p>' +
          '</div>';
      } else {
        const filterIcon = (typeof window.baloa !== 'undefined' && typeof window.baloa.icon === 'function')
          ? window.baloa.icon('filter', { size: 28 })
          : '🔍';
        masterListEl.innerHTML =
          '<div class="baloa-prob-empty-state filter" style="padding: 24px; text-align: center;">' +
            '<div class="baloa-prob-empty-icon" style="margin-bottom: 8px; color: var(--text-muted);">' + filterIcon + '</div>' +
            '<h3 class="baloa-prob-empty-title" style="font-size: 15px; font-weight: 700; margin: 0 0 4px 0;">Sin coincidencias</h3>' +
            '<p class="baloa-prob-empty-desc" style="font-size: 12.5px; color: var(--text-muted); margin: 0;">No hay problemas con los filtros actuales.</p>' +
          '</div>';
      }

      if (detailViewEl) {
        detailViewEl.innerHTML =
          '<div class="baloa-prob-empty-closing-card" style="text-align: center; padding: 44px 24px;">' +
            '<div class="baloa-prob-empty-icon" style="margin-bottom: 12px; color: var(--green); display: flex; justify-content: center;">' + checkIcon + '</div>' +
            '<h3 style="font-size: 17px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px 0;">¿Quieres auditar el resto de tu sitio?</h3>' +
            '<p style="font-size: 13px; color: var(--text-secondary); margin: 0 auto 20px auto; max-width: 380px; line-height: 1.5;">Explora el Sitemap para detectar oportunidades en otras páginas.</p>' +
            '<button type="button" class="baloa-btn-goto-sitemap baloa-btn-solucionar-now" style="margin: 0 auto; display: inline-flex; align-items: center; gap: 8px;">' +
              '<span>Explorar Sitemap →</span>' +
            '</button>' +
          '</div>';
      }
      return;
    }

    // 2. Comprobar o asignar selección activa
    let selectedItem = null;
    if (admin.state.selectedProblemId) {
      selectedItem = problemsList.find(p => p.id === admin.state.selectedProblemId);
    }
    if (!selectedItem) {
      selectedItem = problemsList[0];
      admin.state.selectedProblemId = selectedItem ? selectedItem.id : null;
    }

    // 3. Renderizar Columna Izquierda (Master List con diseño en 2 niveles espacioso)
    const masterItemsHtml = problemsList.map(c => {
      let sevKey = 'warning';
      let sevLabel = 'Advertencia';

      if (c.severity === 'critical' || c.severity === 'error') {
        sevKey = 'critical';
        sevLabel = 'Crítico';
      } else if (c.severity === 'improvement' || c.severity === 'mejora') {
        sevKey = 'improvement';
        sevLabel = 'Mejora';
      } else if (c.severity === 'info' || c.severity === 'information') {
        sevKey = 'info';
        sevLabel = 'Informativo';
      }

      const tier = c.priority_tier || (c.severity === 'critical' || c.severity === 'error' ? 'high' : 'medium');
      const tierBadge = tier === 'high' ? '<span class="baloa-prob-tier-pill high">🔴 Alta</span>' : (tier === 'medium' ? '<span class="baloa-prob-tier-pill medium">🟡 Media</span>' : '<span class="baloa-prob-tier-pill low">⚪ Baja</span>');
      const autoBadge = c.supports_autofix ? '<span class="baloa-prob-auto-pill">✨ AutoFix</span>' : '';
      const modName = admin.getModuleName ? admin.getModuleName(c.module) : (c.module || '');
      const modBadge = modName ? '<span class="baloa-prob-mod-pill">' + admin.escHtml(modName) + '</span>' : '';
      const impactPtsBadge = (Number(c.score_impact_pts) >= 1) ? '<span class="baloa-prob-pts-pill">+' + Number(c.score_impact_pts) + ' pt</span>' : '';

      const isSelected = c.id === admin.state.selectedProblemId;
      const title = admin.escHtml(c.title ?? c.id ?? '—');

      return '<div class="baloa-prob-master-item sev-' + sevKey + (isSelected ? ' is-selected' : '') + '" data-id="' + admin.escHtml(c.id) + '" data-severity="' + sevKey + '" tabindex="0" role="button" aria-pressed="' + (isSelected ? 'true' : 'false') + '">' +
               '<div class="baloa-prob-master-item-top">' +
                 '<span class="baloa-prob-status-dot sev-' + sevKey + '"></span>' +
                 '<span class="baloa-prob-master-item-title" title="' + title + '">' + title + '</span>' +
               '</div>' +
               '<div class="baloa-prob-master-item-meta">' +
                 modBadge +
                 '<span class="baloa-prob-badge sev-' + sevKey + '">' + sevLabel + '</span>' +
                 tierBadge +
                 autoBadge +
                 impactPtsBadge +
               '</div>' +
             '</div>';
    });

    masterListEl.innerHTML = masterItemsHtml.join('');

    // 4. Renderizar Columna Derecha según Paso Activo (Paso 2 Revisar o Paso 3 Solucionar)
    admin.renderProblemDetail(selectedItem);

    // 5. Botón de Auto-fix masivo
    const urlInput = document.getElementById('baloa-url-input');
    const currentAnalyzedUrl = ((urlInput ? urlInput.value : '') || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '').replace(/\/$/, '');
    const isLocal = admin.isLocalSite(currentAnalyzedUrl);
    const hasPerm = (typeof BALOA === 'undefined' || typeof BALOA.user_can_autofix === 'undefined') ? true : !!BALOA.user_can_autofix;
    const canMassFix = typeof BALOA !== 'undefined' && BALOA.is_premium && isLocal && hasPerm;
    const fixableCount = canMassFix ? problemsList.filter(p => p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present' && p.id !== 'images_missing_alt' && p.id !== 'images_empty_alt').length : 0;
    const btnAll = document.getElementById('btn-autofix-all-problems');
    if (btnAll) {
      if (fixableCount > 0) {
        btnAll.style.display = 'inline-flex';
        const spanText = btnAll.querySelector('span');
        if (spanText) {
          spanText.textContent = 'Aplicar todos los Auto-fixes (' + fixableCount + ')';
        }
      } else {
        btnAll.style.display = 'none';
      }
    }
  };

  // ── SELECCIÓN DE PROBLEMA ──
  admin.selectProblem = function (problemId, targetStep) {
    admin.state.selectedProblemId = problemId;
    if (typeof targetStep !== 'undefined') {
      admin.state.currentProblemStep = targetStep;
    }

    const allProblems = admin.state.globalProblems || [];
    const item = allProblems.find(p => p.id === problemId);

    // Actualizar clase activa en la lista izquierda
    document.querySelectorAll('.baloa-prob-master-item').forEach(el => {
      if (el.getAttribute('data-id') === problemId) {
        el.classList.add('is-selected');
        el.setAttribute('aria-pressed', 'true');
      } else {
        el.classList.remove('is-selected');
        el.setAttribute('aria-pressed', 'false');
      }
    });

    if (item) {
      admin.renderProblemDetail(item);
    }
  };

  // ── DISPATCHER DEL DETALLE DEL PROBLEMA (PASO 2 VS PASO 3) ──
  admin.renderProblemDetail = function (c) {
    const detailViewEl = document.getElementById('baloa-prob-detail-view');
    if (!detailViewEl || !c) return;

    const urlInput = document.getElementById('baloa-url-input');
    const analyzedUrl = ((urlInput ? urlInput.value : '') || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '').replace(/\/$/, '');

    const currentStep = admin.state.currentProblemStep || 2;
    admin.setStepperStep(currentStep);

    if (currentStep === 3) {
      admin.renderProblemSolution(c, analyzedUrl);
    } else {
      admin.renderProblemReview(c, analyzedUrl);
    }
  };

  // ═════════════════════════════════════════════════════════════════════
  // PASO 2: REVISAR / DIAGNÓSTICO Y SIMULACIÓN CONTEXTUAL
  // ═════════════════════════════════════════════════════════════════════
  admin.renderProblemReview = function (c, analyzedUrl) {
    const detailViewEl = document.getElementById('baloa-prob-detail-view');
    if (!detailViewEl || !c) return;

    let sevKey = 'warning';
    let sevLabel = 'Advertencia';

    if (c.severity === 'critical' || c.severity === 'error') {
      sevKey = 'critical';
      sevLabel = 'Crítico';
    } else if (c.severity === 'improvement' || c.severity === 'mejora') {
      sevKey = 'improvement';
      sevLabel = 'Mejora';
    } else if (c.severity === 'info' || c.severity === 'information') {
      sevKey = 'info';
      sevLabel = 'Informativo';
    }

    const title = admin.escHtml(c.title ?? c.id ?? '—');
    const resState = admin.getProblemResolutionState(c, analyzedUrl);

    // 1. Recurso / Página afectada
    let affectedHtml = '';
    if (analyzedUrl) {
      let displayPath = analyzedUrl;
      try {
        const parsed = new URL(analyzedUrl);
        displayPath = parsed.pathname || '/';
      } catch (e) {}

      affectedHtml =
        '<div class="baloa-prob-field-block baloa-prob-affected-row">' +
          '<span class="baloa-prob-field-title">Página afectada:</span>' +
          '<a href="' + admin.escHtml(analyzedUrl) + '" target="_blank" rel="noopener" class="baloa-prob-affected-url">' +
            admin.escHtml(displayPath) +
          '</a>' +
        '</div>';
    }

    // 2. Medidor Visual / Barra de Rango Dinámico
    let gaugeHtml = '';
    const idLower = (c.id || '').toLowerCase();

    if (idLower.includes('title') && (idLower.includes('short') || idLower.includes('long') || idLower.includes('length') || idLower.includes('missing') || idLower.includes('present'))) {
      const currentLen = (c.context && typeof c.context.length !== 'undefined') ? Number(c.context.length) : (c.context && c.context.title ? c.context.title.length : 28);
      const pct = Math.min(100, Math.max(5, (currentLen / 70) * 100));
      const fillColor = (currentLen >= 50 && currentLen <= 60) ? 'var(--green, #10b981)' : (currentLen >= 35 && currentLen < 50 ? 'var(--orange, #f59e0b)' : 'var(--red, #ef4444)');

      gaugeHtml =
        '<div class="baloa-prob-field-block baloa-prob-gauge-box">' +
          '<div class="baloa-prob-field-title">Longitud actual del título</div>' +
          '<div class="baloa-prob-metric-val">' + currentLen + ' caracteres</div>' +
          '<div class="baloa-prob-gauge-track">' +
            '<div class="baloa-prob-gauge-fill" style="width: ' + pct + '%; background: ' + fillColor + ';"></div>' +
          '</div>' +
          '<div class="baloa-prob-gauge-hint">Recomendado: 50 - 60 caracteres para Google & IA</div>' +
        '</div>';
    } else if (idLower.includes('description') || idLower.includes('desc')) {
      const currentLen = (c.context && typeof c.context.length !== 'undefined') ? Number(c.context.length) : (c.context && c.context.description ? c.context.description.length : 0);
      const pct = Math.min(100, Math.max(5, (currentLen / 180) * 100));
      const fillColor = (currentLen >= 120 && currentLen <= 160) ? 'var(--green, #10b981)' : (currentLen > 0 ? 'var(--orange, #f59e0b)' : 'var(--red, #ef4444)');

      gaugeHtml =
        '<div class="baloa-prob-field-block baloa-prob-gauge-box">' +
          '<div class="baloa-prob-field-title">Longitud actual de la meta descripción</div>' +
          '<div class="baloa-prob-metric-val">' + currentLen + ' caracteres</div>' +
          '<div class="baloa-prob-gauge-track">' +
            '<div class="baloa-prob-gauge-fill" style="width: ' + pct + '%; background: ' + fillColor + ';"></div>' +
          '</div>' +
          '<div class="baloa-prob-gauge-hint">Recomendado: 120 - 160 caracteres</div>' +
        '</div>';
    }

    // 3. Bloques Estructurados de Diagnóstico (Qué ocurre y Por qué importa)
    const whatText = admin.escHtml(c.problem || c.message || 'Se detectó una señal no optimizada en este parámetro.');
    const whyText = admin.escHtml(c.why || 'Los sistemas de IA (ChatGPT, Perplexity, Gemini) y motores de búsqueda utilizan esta información para contextualizar, indexar y citar el contenido con precisión.');

    // 3a. Card Principal: Qué ocurre en tu página (Ancho completo)
    const mainDiagnosisCardHtml =
      '<div class="baloa-prob-narrative-item full-width">' +
        '<div class="baloa-prob-narrative-title">🔍 Qué ocurre en tu página</div>' +
        '<div class="baloa-prob-narrative-text">' + whatText + '</div>' +
        (gaugeHtml ? '<div class="baloa-prob-gauge-container">' + gaugeHtml + '</div>' : '') +
      '</div>';

    // 4. Widget Contextual Inteligente (Simulación AEO, SERP, EEAT, etc.)
    const contextualWidgetHtml = admin.getContextualProblemWidget(c, analyzedUrl);

    // 3b. Grid Secundario (2 Columnas mitad y mitad): Por qué importa + Widget Contextual
    const subGridHtml =
      '<div class="baloa-prob-detail-subgrid">' +
        '<div class="baloa-prob-narrative-item why-card">' +
          '<div class="baloa-prob-narrative-title">🤖 Por qué importa para la IA & AEO</div>' +
          '<div class="baloa-prob-narrative-text">' + whyText + '</div>' +
        '</div>' +
        '<div class="baloa-prob-contextual-col">' +
          contextualWidgetHtml +
        '</div>' +
      '</div>';

    // 5. Botón Destacado de Transición al Paso 3 (Solucionar) - Ancho completo
    const transitionCardHtml =
      '<div class="baloa-prob-step-transition-card">' +
        '<div class="baloa-transition-info">' +
          '<span class="baloa-transition-badge">Diagnóstico verificado • Paso 2 de 4</span>' +
          '<h4 class="baloa-transition-title">¿Listo para solucionar este problema?</h4>' +
          '<p class="baloa-transition-desc">Revisa la acción recomendada, las métricas estimadas y aplica la corrección técnica o automática en el Paso 3.</p>' +
        '</div>' +
        '<button type="button" class="baloa-btn-goto-step3" data-id="' + admin.escHtml(c.id) + '">' +
          '<span>Pasar a Solucionar (Paso 3) →</span>' +
        '</button>' +
      '</div>';

    // 6. Botones secundarios e Ignorar
    const isIgnored = admin.isProblemIgnored(c.id);
    const ignoreBtnText = isIgnored ? 'Restaurar problema' : 'Ignorar este problema';
    const modName = admin.getModuleName ? admin.getModuleName(c.module) : (c.module || '');
    const moduleLinkHtml = c.module ? '<button type="button" class="baloa-prob-sub-link baloa-prob-module-link" data-module="' + admin.escHtml(c.module) + '" data-id="' + admin.escHtml(c.id) + '"><span>🔍 Ver en módulo ' + admin.escHtml(modName) + ' →</span></button>' : '';
    let wpEditBtnHtml = '';
    if (c.wp_edit_url) {
      wpEditBtnHtml = '<a href="' + admin.escHtml(c.wp_edit_url) + '" target="_blank" rel="noopener" class="baloa-prob-sub-link wp-edit-link"><span>↗ Abrir en WordPress</span></a>';
    }

    const secondaryActionsHtml =
      '<div class="baloa-prob-detail-footer">' +
        '<div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">' +
          '<a href="admin.php?page=baloa-glossary#term-' + admin.escHtml(c.id) + '" class="baloa-prob-sub-link">' +
            '📖 <span>Ver en Glosario</span>' +
          '</a>' +
          wpEditBtnHtml +
          moduleLinkHtml +
        '</div>' +
        '<button type="button" class="baloa-prob-sub-link btn-toggle-ignore" data-id="' + admin.escHtml(c.id) + '">' +
          '<span>' + ignoreBtnText + '</span>' +
        '</button>' +
      '</div>';

    // State Badge adicional en cabecera si existe
    const stateBadgeHtml = resState.badgeText ?
      '<span class="baloa-prob-badge ' + resState.badgeClass + '">' + admin.escHtml(resState.badgeText) + '</span>' : '';

    const tier = c.priority_tier || (c.severity === 'critical' || c.severity === 'error' ? 'high' : 'medium');
    const tierPill = tier === 'high' 
      ? '<span class="baloa-prob-tier-pill high">🔴 Alto impacto en IA</span>'
      : (tier === 'medium' ? '<span class="baloa-prob-tier-pill medium">🟡 Impacto medio</span>' : '<span class="baloa-prob-tier-pill low">⚪ Mejora menor</span>');

    const impactPtsHtml = (Number(c.score_impact_pts) >= 1) ? '<span class="baloa-impact-pts-badge">+' + Number(c.score_impact_pts) + ' pts est.</span>' : '';

    // Renderizar Vista Completa del Paso 2
    detailViewEl.innerHTML =
      '<div class="baloa-prob-detail-top-wrap">' +
        '<div class="baloa-prob-detail-title-line">' +
          '<div class="baloa-prob-header-left">' +
            '<span class="baloa-step-pill">Paso 2: Diagnóstico</span>' +
            '<h2 class="baloa-prob-detail-title">' + title + '</h2>' +
          '</div>' +
          '<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">' +
            tierPill +
            impactPtsHtml +
            stateBadgeHtml +
            '<span class="baloa-prob-badge sev-' + sevKey + '">' + sevLabel + '</span>' +
          '</div>' +
        '</div>' +
      '</div>' +
      '<div class="baloa-prob-review-workspace">' +
        affectedHtml +
        mainDiagnosisCardHtml +
        subGridHtml +
        transitionCardHtml +
      '</div>' +
      secondaryActionsHtml;
  };

  // ═════════════════════════════════════════════════════════════════════
  // PASO 3: SOLUCIONAR / ESPACIO DE TRABAJO DE RESOLUCIÓN TÉCNICA
  // ═════════════════════════════════════════════════════════════════════
  admin.renderProblemSolution = function (c, analyzedUrl) {
    const detailViewEl = document.getElementById('baloa-prob-detail-view');
    if (!detailViewEl || !c) return;

    let sevKey = 'warning';
    let sevLabel = 'Advertencia';

    if (c.severity === 'critical' || c.severity === 'error') {
      sevKey = 'critical';
      sevLabel = 'Crítico';
    } else if (c.severity === 'improvement' || c.severity === 'mejora') {
      sevKey = 'improvement';
      sevLabel = 'Mejora';
    } else if (c.severity === 'info' || c.severity === 'information') {
      sevKey = 'info';
      sevLabel = 'Informativo';
    }

    const title = admin.escHtml(c.title ?? c.id ?? '—');
    const resState = admin.getProblemResolutionState(c, analyzedUrl);
    const heur = admin.getHeuristics(c, c.module, c.severity);

    const sColor = heur.seo_impact === 'Alto' ? 'var(--red, #ef4444)' : (heur.seo_impact === 'Medio' ? 'var(--orange, #f59e0b)' : 'var(--green, #10b981)');
    const aColor = heur.ai_impact === 'Alta' ? 'var(--red, #ef4444)' : (heur.ai_impact === 'Media' ? 'var(--orange, #f59e0b)' : 'var(--green, #10b981)');

    // 1. Grid de Métricas de Impacto y Tiempo
    const impactKpiGridHtml =
      '<div class="baloa-prob-impact-grid-mini" style="margin-bottom: 20px;">' +
        '<div class="baloa-prob-impact-mini-item">' +
          '<span class="baloa-impact-lbl">SEO Impacto</span>' +
          '<span class="baloa-impact-val" style="color: ' + sColor + ';">' + heur.seo_impact + '</span>' +
        '</div>' +
        '<div class="baloa-prob-impact-mini-item">' +
          '<span class="baloa-impact-lbl">AI Readiness</span>' +
          '<span class="baloa-impact-val" style="color: ' + aColor + ';">' + heur.ai_impact + '</span>' +
        '</div>' +
        '<div class="baloa-prob-impact-mini-item">' +
          '<span class="baloa-impact-lbl">Tiempo est.</span>' +
          '<span class="baloa-impact-val">⏱ ' + heur.tiempo_min + 'm</span>' +
        '</div>' +
      '</div>';

    // 2. Acción recomendada técnica
    const howText = admin.escHtml(c.recommendation || (Array.isArray(c.how) && c.how.length ? c.how.join(' ') : 'Aplica las recomendaciones técnicas indicadas para solucionar este punto.'));
    const recommendationBoxHtml =
      '<div class="baloa-prob-narrative-box" style="margin-bottom: 20px;">' +
        '<div class="baloa-prob-narrative-item">' +
          '<div class="baloa-prob-narrative-title">💡 Acción recomendada</div>' +
          '<div class="baloa-prob-narrative-text" style="font-size: 13.5px; line-height: 1.6;">' + howText + '</div>' +
        '</div>' +
      '</div>';

    // 3. Panel de Ejecución de Solución según resState
    let executionPanelHtml = '';
    let wpEditBtnHtml = '';
    if (c.wp_edit_url) {
      wpEditBtnHtml = '<a href="' + admin.escHtml(c.wp_edit_url) + '" target="_blank" rel="noopener" class="baloa-btn-secondary-link wp-edit-link"><span>↗ Abrir en WordPress</span></a>';
    }

    if (resState.state === 'A') {
      // Estado A: AutoFix Disponible y Ejecutable
      executionPanelHtml =
        '<div class="baloa-prob-action-highlight auto">' +
          '<div class="highlight-header">' +
            '<span class="highlight-badge">✨ AutoFix Disponible</span>' +
            '<span class="highlight-meta">⚡ Corrección en 1-clic</span>' +
          '</div>' +
          '<p class="highlight-desc">Baloa aplicará la corrección de forma segura directamente en tu sitio y re-verificará el resultado automáticamente.</p>' +
          '<div class="highlight-actions-flex">' +
            '<button type="button" class="baloa-btn-solucionar-now btn-autofix" data-id="' + admin.escHtml(c.id) + '" data-module="' + admin.escHtml(c.module) + '" data-url="' + admin.escHtml(analyzedUrl) + '">' +
              '<span>✨ Aplicar AutoFix ahora</span>' +
            '</button>' +
            '<button type="button" class="baloa-btn-secondary-link btn-load-inline-guide" data-id="' + admin.escHtml(c.id) + '" data-module="' + admin.escHtml(c.module) + '" data-desc="' + admin.escHtml(c.recommendation || c.why || '') + '">' +
              '<span>📖 Ver guía manual paso a paso</span>' +
            '</button>' +
          '</div>' +
        '</div>';
    } else if (resState.state === 'B') {
      // Estado B: AutoFix en PRO
      executionPanelHtml =
        '<div class="baloa-prob-action-highlight pro-upsell">' +
          '<div class="highlight-header">' +
            '<span class="highlight-badge">💎 Función PRO</span>' +
          '</div>' +
          '<p class="highlight-desc">Desbloquea la resolución automática y optimización por IA para este problema.</p>' +
          '<div class="highlight-actions-flex">' +
            '<button type="button" class="baloa-btn-solucionar-now baloa-btn-pro-upsell" data-id="' + admin.escHtml(c.id) + '" data-module="' + admin.escHtml(c.module) + '">' +
              '<span>💎 Desbloquear con Baloa PRO</span>' +
            '</button>' +
            '<button type="button" class="baloa-btn-secondary-link btn-load-inline-guide" data-id="' + admin.escHtml(c.id) + '" data-module="' + admin.escHtml(c.module) + '" data-desc="' + admin.escHtml(c.recommendation || c.why || '') + '">' +
              '<span>📖 Ver cómo resolver manualmente →</span>' +
            '</button>' +
          '</div>' +
        '</div>';
    } else {
      // Estados C, D, E: Cambio Manual Necesario
      executionPanelHtml =
        '<div class="baloa-prob-action-highlight manual">' +
          '<div class="highlight-header">' +
            '<span class="highlight-badge">🛠️ Cambio Manual Necesario</span>' +
          '</div>' +
          '<p class="highlight-desc">Sigue la guía detallada paso a paso para aplicar la corrección técnica directamente en tu sitio o código.</p>' +
          '<div class="highlight-actions-flex">' +
            '<button type="button" class="baloa-btn-solucionar-now btn-load-inline-guide" data-id="' + admin.escHtml(c.id) + '" data-module="' + admin.escHtml(c.module) + '" data-desc="' + admin.escHtml(c.recommendation || c.why || '') + '">' +
              '<span>📖 Cargar Guía de Solución Paso a Paso</span>' +
            '</button>' +
            wpEditBtnHtml +
          '</div>' +
        '</div>';
    }

    // Nota explicativa de seguridad / URL externa
    const stateNoteHtml = resState.message ?
      '<div class="baloa-prob-state-note' + (resState.badgeClass ? ' ' + resState.badgeClass : '') + '" style="margin-top: 14px;">' +
        '<p>' + admin.escHtml(resState.message) + '</p>' +
      '</div>' : '';

    // Contenedor de Guía Inline integrada
    const inlineGuideContainerHtml =
      '<div id="baloa-prob-inline-solution" class="baloa-prob-inline-solution-card" style="display:none; margin-top: 20px;">' +
        '<div class="baloa-inline-sol-header">' +
          '<h4>📋 Guía Técnica Paso a Paso</h4>' +
        '</div>' +
        '<div id="baloa-inline-sol-body" class="baloa-inline-sol-body">' +
          '<div class="baloa-sol-loading">Cargando instrucciones detalladas...</div>' +
        '</div>' +
      '</div>';

    // 4. Siguiente problema si existe
    const allProblems = admin.state.globalProblems || [];
    const currentIndex = allProblems.findIndex(p => p.id === c.id);
    let nextProblemBtnHtml = '';
    if (currentIndex !== -1 && currentIndex < allProblems.length - 1) {
      const nextProblem = allProblems[currentIndex + 1];
      nextProblemBtnHtml =
        '<button type="button" class="baloa-btn-next-problem" data-id="' + admin.escHtml(nextProblem.id) + '">' +
          '<span>Siguiente problema →</span>' +
        '</button>';
    }

    // 5. Barra de navegación inferior del Paso 3
    const solutionFooterHtml =
      '<div class="baloa-prob-sol-footer">' +
        '<button type="button" class="baloa-btn-back-to-step2 baloa-prob-sub-link" data-id="' + admin.escHtml(c.id) + '">' +
          '<span>← Volver al Diagnóstico (Paso 2)</span>' +
        '</button>' +
        '<div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">' +
          '<button type="button" class="baloa-btn-goto-step4" data-id="' + admin.escHtml(c.id) + '">' +
            '<span>✓ Verificar corrección (Paso 4) →</span>' +
          '</button>' +
          nextProblemBtnHtml +
        '</div>' +
      '</div>';

    // Renderizar Vista Completa del Paso 3
    detailViewEl.innerHTML =
      '<div class="baloa-prob-detail-top-wrap">' +
        '<div class="baloa-prob-detail-title-line">' +
          '<div class="baloa-prob-header-left">' +
            '<button type="button" class="baloa-btn-back-arrow btn-back-to-step2" data-id="' + admin.escHtml(c.id) + '" title="Volver al Paso 2">' +
              '← Volver al Diagnóstico' +
            '</button>' +
            '<h2 class="baloa-prob-detail-title" style="margin-top: 6px;">Solucionar: ' + title + '</h2>' +
          '</div>' +
          '<div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">' +
            '<span class="baloa-step-pill active">Paso 3: Solucionar</span>' +
            '<span class="baloa-prob-badge sev-' + sevKey + '">' + sevLabel + '</span>' +
          '</div>' +
        '</div>' +
      '</div>' +
      '<div class="baloa-prob-solution-workspace">' +
        impactKpiGridHtml +
        recommendationBoxHtml +
        executionPanelHtml +
        stateNoteHtml +
        inlineGuideContainerHtml +
      '</div>' +
      solutionFooterHtml;
  };

  // ── WIDGETS CONTEXTUALES INTELIGENTES ──

  // 1. Google SERP Preview Widget
  admin.renderSerpPreviewWidget = function (c, analyzedUrl) {
    let serpTitle = 'Cómo mejorar mi SEO | Tu Sitio';
    let serpDesc = 'Aprende las mejores prácticas para mejorar el SEO de tu sitio web...';
    let serpUrl = analyzedUrl || 'tusitio.com/pagina';

    if (c.context && c.context.title) serpTitle = c.context.title;
    else if (document.getElementById('baloa-url-input')) {
      const pageTitle = (document.title || '').replace(/‹.*$/, '').trim();
      if (pageTitle) serpTitle = pageTitle;
    }

    if (c.context && c.context.description) serpDesc = c.context.description;

    try {
      const parsedUrl = new URL(analyzedUrl);
      serpUrl = parsedUrl.hostname + (parsedUrl.pathname !== '/' ? parsedUrl.pathname : '');
    } catch (e) {
      serpUrl = analyzedUrl.replace(/^https?:\/\//, '') || 'tusitio.com/pagina';
    }

    return '<div class="baloa-prob-context-card baloa-prob-google-preview-card">' +
             '<div class="baloa-prob-google-mock-header">' +
               '<span class="baloa-mock-search-icon">🔍</span>' +
               '<div class="baloa-mock-search-bar"></div>' +
               '<div class="baloa-mock-search-dots"></div>' +
             '</div>' +
             '<div class="baloa-prob-google-preview-body">' +
               '<div class="baloa-prob-google-preview-tag">Vista previa en Google SERP</div>' +
               '<div class="baloa-prob-google-serp-title">' + admin.escHtml(serpTitle) + '</div>' +
               '<div class="baloa-prob-google-serp-url">' + admin.escHtml(serpUrl) + '</div>' +
               '<div class="baloa-prob-google-serp-desc">' + admin.escHtml(serpDesc) + '</div>' +
             '</div>' +
           '</div>';
  };

  // 2. Voice Assistant & Google Speakable Widget
  admin.renderVoiceAssistantWidget = function (c, analyzedUrl) {
    const speakableText = (c.context && (c.context.speakable_text || c.context.text_sample || c.context.description))
      ? (c.context.speakable_text || c.context.text_sample || c.context.description)
      : (c.why || c.recommendation || 'Fragmento clave estructurado que los asistentes de voz pueden leer directamente.');
    const schemaType = (c.context && c.context.type) ? c.context.type : 'SpeakableSpecification (Schema.org)';

    return '<div class="baloa-prob-context-card baloa-prob-voice-card">' +
             '<div class="baloa-prob-context-header">' +
               '<div class="baloa-prob-context-title-wrap">' +
                 '<span class="baloa-context-icon">🎙️</span>' +
                 '<div>' +
                   '<strong class="baloa-context-title">Asistente de Voz / Google Speakable</strong>' +
                   '<span class="baloa-context-sub">Búsqueda y Respuesta por Voz</span>' +
                 '</div>' +
               '</div>' +
               '<span class="baloa-context-tag">Schema Voice</span>' +
             '</div>' +
             '<div class="baloa-prob-voice-body">' +
               '<div class="baloa-voice-wave-container">' +
                 '<div class="baloa-voice-wave"><span class="w1"></span><span class="w2"></span><span class="w3"></span><span class="w4"></span><span class="w5"></span></div>' +
                 '<span class="baloa-voice-wave-label">Audio Síntesis (Google Assistant / Siri)</span>' +
               '</div>' +
               '<div class="baloa-voice-bubble">' +
                 '<p class="baloa-voice-quote">“' + admin.escHtml(speakableText) + '”</p>' +
               '</div>' +
               '<div class="baloa-voice-footer-meta">' +
                 '<span><strong>Entidad:</strong> ' + admin.escHtml(schemaType) + '</span>' +
               '</div>' +
             '</div>' +
           '</div>';
  };

  // 3. Legibilidad & Fluidez Textual Widget
  admin.renderReadabilityWidget = function (c, analyzedUrl) {
    const res = (admin.state && admin.state.lastDashboardResult && admin.state.lastDashboardResult.readability) || {};
    const flesch = (c.context && typeof c.context.flesch !== 'undefined') ? Number(c.context.flesch) : (res.flesch_reading_ease ?? 55);
    const avgSentence = (c.context && typeof c.context.avg_sentence !== 'undefined') ? Number(c.context.avg_sentence) : (res.stats?.avg_sentence_length ?? 24);
    const complexPct = (c.context && typeof c.context.complex_pct !== 'undefined') ? Number(c.context.complex_pct) : (res.stats?.complex_words_pct ?? 18);

    let levelLabel = 'Nivel Moderado';
    let levelClass = 'warning';
    if (flesch >= 65) {
      levelLabel = 'Fácil de Leer';
      levelClass = 'good';
    } else if (flesch < 45) {
      levelLabel = 'Lectura Compleja';
      levelClass = 'hard';
    }

    return '<div class="baloa-prob-context-card baloa-prob-readability-card">' +
             '<div class="baloa-prob-context-header">' +
               '<div class="baloa-prob-context-title-wrap">' +
                 '<span class="baloa-context-icon">📖</span>' +
                 '<div>' +
                   '<strong class="baloa-context-title">Comprensión & Fluidez de Lectura</strong>' +
                   '<span class="baloa-context-sub">Índices Flesch & Gunning Fog</span>' +
                 '</div>' +
               '</div>' +
               '<span class="baloa-context-tag ' + levelClass + '">' + levelLabel + '</span>' +
             '</div>' +
             '<div class="baloa-prob-read-body">' +
               '<div class="baloa-read-metric-row">' +
                 '<div class="baloa-read-big-score">' +
                   '<span class="score-val">' + flesch + '</span>' +
                   '<span class="score-scale">/ 100</span>' +
                   '<span class="score-lbl">Índice Flesch</span>' +
                 '</div>' +
                 '<div class="baloa-read-substats">' +
                   '<div class="read-sub-item">' +
                     '<span class="sub-val">' + avgSentence + '</span>' +
                     '<span class="sub-lbl">Palabras/frase (ideal &lt; 20)</span>' +
                   '</div>' +
                   '<div class="read-sub-item">' +
                     '<span class="sub-val">' + complexPct + '%</span>' +
                     '<span class="sub-lbl">Palabras polisílabas</span>' +
                   '</div>' +
                 '</div>' +
               '</div>' +
               '<div class="baloa-read-audience-hint">' +
                 '<span>🎯 <strong>Público recomendado:</strong> Lectura ágil para retención y público móvil.</span>' +
               '</div>' +
             '</div>' +
           '</div>';
  };

  // 4. EEAT & Autoridad de Autor Widget
  admin.renderEeatWidget = function (c, analyzedUrl) {
    const res = (admin.state && admin.state.lastDashboardResult && admin.state.lastDashboardResult.eeat) || {};
    const authorName = (c.context && c.context.author) || res.author_name || 'Autor de Contenido';
    const hasAuthor = !!(c.context && c.context.has_author !== undefined ? c.context.has_author : res.author_found);
    const hasBio = !!(c.context && c.context.has_bio !== undefined ? c.context.has_bio : res.bio_found);
    const hasSources = !!(c.context && c.context.has_sources !== undefined ? c.context.has_sources : res.sources_found);

    return '<div class="baloa-prob-context-card baloa-prob-eeat-card">' +
             '<div class="baloa-prob-context-header">' +
               '<div class="baloa-prob-context-title-wrap">' +
                 '<span class="baloa-context-icon">🛡️</span>' +
                 '<div>' +
                   '<strong class="baloa-context-title">Ficha de Autoridad & Confianza E-E-A-T</strong>' +
                   '<span class="baloa-context-sub">Directrices de Calidad de Google</span>' +
                 '</div>' +
               '</div>' +
               '<span class="baloa-context-tag">Transparencia</span>' +
             '</div>' +
             '<div class="baloa-prob-eeat-body">' +
               '<div class="baloa-eeat-profile-wrap">' +
                 '<div class="baloa-eeat-avatar">👤</div>' +
                 '<div class="baloa-eeat-info">' +
                   '<strong>' + admin.escHtml(authorName) + '</strong>' +
                   '<span>Perfil y Credenciales Editoriales</span>' +
                 '</div>' +
               '</div>' +
               '<div class="baloa-eeat-checks-list">' +
                 '<div class="eeat-chk ' + (hasAuthor ? 'pass' : 'warn') + '">' +
                   '<span class="chk-sym">' + (hasAuthor ? '✓' : '⚠️') + '</span> Autor identificable en Schema / Byline' +
                 '</div>' +
                 '<div class="eeat-chk ' + (hasBio ? 'pass' : 'warn') + '">' +
                   '<span class="chk-sym">' + (hasBio ? '✓' : '⚠️') + '</span> Biografía o enlace de experiencia profesional' +
                 '</div>' +
                 '<div class="eeat-chk ' + (hasSources ? 'pass' : 'warn') + '">' +
                   '<span class="chk-sym">' + (hasSources ? '✓' : '⚠️') + '</span> Citas y fuentes de referencia externas' +
                 '</div>' +
               '</div>' +
             '</div>' +
           '</div>';
  };

  // 5. Recursos e Imágenes/Enlaces Widget
  admin.renderResourcesWidget = function (c, analyzedUrl) {
    const isImage = (c.module === 'images' || (c.id || '').toLowerCase().includes('image') || (c.id || '').toLowerCase().includes('alt'));
    const headerIcon = isImage ? '🖼️' : '🔗';
    const headerTitle = isImage ? 'Auditoría Multimedia & Atributos Alt' : 'Arquitectura de Enlaces & Conexiones';
    const badgeText = isImage ? 'Imágenes' : 'Enlaces';

    let countItems = 0;
    if (c.context && c.context.count) countItems = c.context.count;
    else if (c.context && Array.isArray(c.context.items)) countItems = c.context.items.length;
    else countItems = 1;

    let itemsPreview = '';
    if (c.context && Array.isArray(c.context.items) && c.context.items.length > 0) {
      itemsPreview = c.context.items.slice(0, 3).map(function (it) {
        const txt = typeof it === 'string' ? it : (it.src || it.url || it.text || JSON.stringify(it));
        return '<div class="res-item-row"><span class="res-dot">•</span><span class="res-txt">' + admin.escHtml(txt) + '</span></div>';
      }).join('');
    } else {
      itemsPreview = '<div class="res-item-row"><span class="res-dot">•</span><span class="res-txt">' + admin.escHtml(c.title || c.id) + ' en la página analizada</span></div>';
    }

    return '<div class="baloa-prob-context-card baloa-prob-resources-card">' +
             '<div class="baloa-prob-context-header">' +
               '<div class="baloa-prob-context-title-wrap">' +
                 '<span class="baloa-context-icon">' + headerIcon + '</span>' +
                 '<div>' +
                   '<strong class="baloa-context-title">' + headerTitle + '</strong>' +
                   '<span class="baloa-context-sub">Optimización de Recursos</span>' +
                 '</div>' +
               '</div>' +
               '<span class="baloa-context-tag">' + badgeText + '</span>' +
             '</div>' +
             '<div class="baloa-prob-res-body">' +
               '<div class="baloa-res-stat-banner">' +
                 '<span>Detectados: <strong>' + countItems + ' elementos</strong> requiriendo atención</span>' +
               '</div>' +
               '<div class="baloa-res-items-box">' +
                 itemsPreview +
               '</div>' +
             '</div>' +
           '</div>';
  };

  // 6. AEO / GEO Simulador de Cita IA Widget
  admin.renderAiGroundingWidget = function (c, analyzedUrl) {
    let domain = 'tudominio.com';
    try {
      const p = new URL(analyzedUrl);
      domain = p.hostname;
    } catch(e) {}

    const aiSnippet = (c.context && (c.context.answer || c.context.snippet))
      ? (c.context.answer || c.context.snippet)
      : (c.why || c.recommendation || 'Estructura optimizada para motores generativos de IA.');

    return '<div class="baloa-prob-context-card baloa-prob-ai-card">' +
             '<div class="baloa-prob-context-header">' +
               '<div class="baloa-prob-context-title-wrap">' +
                 '<span class="baloa-context-icon">✨</span>' +
                 '<div>' +
                   '<strong class="baloa-context-title">Simulación de Cita en Motores de IA</strong>' +
                   '<span class="baloa-context-sub">ChatGPT, Perplexity & Google SGE</span>' +
                 '</div>' +
               '</div>' +
               '<span class="baloa-context-tag">AEO / GEO</span>' +
             '</div>' +
             '<div class="baloa-prob-ai-body">' +
               '<div class="baloa-ai-query-box">' +
                 '<span class="query-icon">💬</span> <em>"Resumen clave según fuentes especializadas:"</em>' +
               '</div>' +
               '<div class="baloa-ai-response-box">' +
                 '<p class="response-txt">“' + admin.escHtml(aiSnippet) + '”</p>' +
                 '<div class="response-source-tag">' +
                   '<span class="src-pill">1</span> <span class="src-dom">' + admin.escHtml(domain) + '</span> <span class="src-verified">✓ Fuente citada</span>' +
                 '</div>' +
               '</div>' +
             '</div>' +
           '</div>';
  };

  // 7. Selector Maestro Contextual
  admin.getContextualProblemWidget = function (c, analyzedUrl) {
    const mod = (c.module || '').toLowerCase();
    const id = (c.id || '').toLowerCase();

    // 1. Schema / Voice / Speakable
    if (mod === 'schema' || id.includes('speakable') || id.includes('schema') || id.includes('voice') || id.includes('faq') || id.includes('jsonld') || id.includes('article')) {
      return admin.renderVoiceAssistantWidget(c, analyzedUrl);
    }

    // 2. Readability / Fluidez
    if (mod === 'readability' || id.includes('flesch') || id.includes('gunning') || id.includes('readability') || id.includes('sentence') || id.includes('paragraph') || id.includes('fog')) {
      return admin.renderReadabilityWidget(c, analyzedUrl);
    }

    // 3. EEAT / Autor / Citas
    if (mod === 'eeat' || id.includes('author') || id.includes('bio') || id.includes('credenc') || id.includes('citas') || id.includes('fuente') || id.includes('expert')) {
      return admin.renderEeatWidget(c, analyzedUrl);
    }

    // 4. Multimedia / Imágenes / Enlaces
    if (mod === 'images' || mod === 'links' || id.includes('image') || id.includes('alt') || id.includes('broken') || id.includes('enlace') || id.includes('link')) {
      return admin.renderResourcesWidget(c, analyzedUrl);
    }

    // 5. AEO / GEO / Motores de IA
    if (mod === 'aeo' || mod === 'llms' || mod === 'geo' || id.includes('llms') || id.includes('ai') || id.includes('perplexity') || id.includes('grounding')) {
      return admin.renderAiGroundingWidget(c, analyzedUrl);
    }

    // Default: Google SERP Preview
    return admin.renderSerpPreviewWidget(c, analyzedUrl);
  };

  // ── QUICK WINS Y CHECKS CORRECTOS ──
  admin.renderQuickWinsAndCorrectos = function (problems, correctos) {
    const qws = (problems || []).slice(0, 3);
    const countEl = document.getElementById('baloa-qw-count');
    if (countEl) countEl.textContent = qws.length;

    const qwListEl = document.getElementById('baloa-qw-list');
    const btnQwApply = document.getElementById('btn-qw-apply');

    if(qws.length === 0) {
      if (qwListEl) qwListEl.innerHTML = '<div style="color:var(--text-muted); font-size:13px">Excelente, no hay arreglos pendientes.</div>';
      if (btnQwApply) btnQwApply.disabled = true;
    } else {
      const qwHtml = qws.map(q => {
        return '<div class="qw-item"><span class="qw-check">◎</span> ' + admin.escHtml(q.title || q.id || 'Check pendiente') + ' <span class="qw-time">' + admin.getHeuristics(q, q.module, q.severity).tiempo_min + ' min</span></div>';
      });
      if (qwListEl) qwListEl.innerHTML = qwHtml.join('');
      if (btnQwApply) btnQwApply.disabled = false;
    }

    const okCountEl = document.getElementById('baloa-ok-count');
    if (okCountEl) okCountEl.textContent = (correctos || []).length;

    const okListEl = document.getElementById('baloa-ok-list');
    if (okListEl) {
      if(!correctos || correctos.length === 0) {
        okListEl.innerHTML = '<div style="color:var(--text-muted); font-size:13px">Aún no hay checks correctos.</div>';
      } else {
        const okHtml = correctos.slice(0, 5).map(ok => {
          return '<div class="ok-item"><div class="ok-item-left"><span class="ok-icon">✓</span> ' + admin.escHtml(ok.title || ok.id || 'Check correcto') + '</div></div>';
        });
        let xtra = '';
        if (correctos.length > 5) {
          xtra = '<div style="font-size:12px; color:var(--text-muted); margin-top:8px;">... y ' + (correctos.length - 5) + ' checks más superados</div>';
        }
        okListEl.innerHTML = okHtml.join('') + xtra;
      }
    }
  };

  // ═════════════════════════════════════════════════════════════════════
  // DELEGACIÓN DE EVENTOS GLOBALES
  // ═════════════════════════════════════════════════════════════════════

  // 1. Selección de ítem en la lista izquierda
  document.addEventListener('click', function(e) {
    const item = e.target.closest('.baloa-prob-master-item');
    if (item && item.closest('#baloa-problems-list')) {
      e.preventDefault();
      const problemId = item.getAttribute('data-id');
      if (problemId) {
        // Mantener paso 2 al seleccionar un nuevo problema
        admin.selectProblem(problemId, 2);
      }
    }
  });

  // 2. Navegación por teclado en la lista izquierda
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ' ') {
      const activeEl = document.activeElement;
      if (activeEl && activeEl.classList.contains('baloa-prob-master-item')) {
        e.preventDefault();
        const problemId = activeEl.getAttribute('data-id');
        if (problemId) admin.selectProblem(problemId, 2);
      }
    }
  });

  // 3. Interacción con los Pasos del Stepper (Paso 1, 2, 3, 4)
  document.addEventListener('click', function(e) {
    const stepEl = e.target.closest('.baloa-prob-step');
    if (stepEl && stepEl.closest('#baloa-prob-stepper')) {
      e.preventDefault();
      const stepNum = parseInt(stepEl.getAttribute('data-step'), 10);
      
      if (stepNum === 1) {
        // Paso 1: Re-detectar / Reanalizar
        admin.triggerVerifyScan(1);
      } else if (stepNum === 2) {
        // Paso 2: Revisar / Diagnóstico
        admin.state.currentProblemStep = 2;
        admin.setStepperStep(2);
        admin.applyProblemsFilters();
      } else if (stepNum === 3) {
        // Paso 3: Solucionar
        admin.state.currentProblemStep = 3;
        admin.setStepperStep(3);
        admin.applyProblemsFilters();
      } else if (stepNum === 4) {
        // Paso 4: Verificar corrección
        admin.triggerVerifyScan(4);
      }
    }
  });

  // 4. Botón 'Pasar a Solucionar (Paso 3) →' desde el diagnóstico
  document.addEventListener('click', function(e) {
    const btnGotoStep3 = e.target.closest('.baloa-btn-goto-step3');
    if (btnGotoStep3) {
      e.preventDefault();
      const problemId = btnGotoStep3.getAttribute('data-id') || admin.state.selectedProblemId;
      admin.state.currentProblemStep = 3;
      admin.selectProblem(problemId, 3);
    }
  });

  // 5. Botones 'Volver al Diagnóstico (Paso 2)'
  document.addEventListener('click', function(e) {
    const btnBack = e.target.closest('.baloa-btn-back-to-step2, .btn-back-to-step2');
    if (btnBack) {
      e.preventDefault();
      const problemId = btnBack.getAttribute('data-id') || admin.state.selectedProblemId;
      admin.state.currentProblemStep = 2;
      admin.selectProblem(problemId, 2);
    }
  });

  // 6. Botón 'Verificar corrección (Paso 4) →'
  document.addEventListener('click', function(e) {
    const btnGotoStep4 = e.target.closest('.baloa-btn-goto-step4');
    if (btnGotoStep4) {
      e.preventDefault();
      admin.triggerVerifyScan(4);
    }
  });

  // 7. Botón 'Siguiente problema →'
  document.addEventListener('click', function(e) {
    const btnNext = e.target.closest('.baloa-btn-next-problem');
    if (btnNext) {
      e.preventDefault();
      const nextId = btnNext.getAttribute('data-id');
      if (nextId) {
        admin.selectProblem(nextId, admin.state.currentProblemStep || 3);
      }
    }
  });

  // 8. Chips de Filtro Rápido (Todos, Críticos, Advertencias, AutoFix)
  document.addEventListener('click', function(e) {
    const chip = e.target.closest('.baloa-prob-chip');
    if (chip && chip.closest('#baloa-prob-filter-chips')) {
      e.preventDefault();
      const filterKey = chip.getAttribute('data-filter') || 'all';
      admin.state.activeProblemFilter = filterKey;

      chip.closest('#baloa-prob-filter-chips').querySelectorAll('.baloa-prob-chip').forEach(c => {
        c.classList.remove('is-active');
      });
      chip.classList.add('is-active');

      admin.applyProblemsFilters();
    }
  });

  // 9. Buscador Rápido de Problemas
  let searchDebounceTimer = null;
  document.addEventListener('input', function(e) {
    if (e.target && e.target.id === 'baloa-prob-quick-search') {
      const q = e.target.value || '';
      clearTimeout(searchDebounceTimer);
      searchDebounceTimer = setTimeout(function() {
        admin.state.activeSearch = q;
        admin.applyProblemsFilters();
      }, 200);
    }
  });

  // 10. Cargar Guía de Solución Paso a Paso Inline
  document.addEventListener('click', function(e) {
    const btnGuide = e.target.closest('.btn-load-inline-guide');
    if (btnGuide) {
      e.preventDefault();
      const id = btnGuide.getAttribute('data-id');
      const module = btnGuide.getAttribute('data-module');
      const desc = btnGuide.getAttribute('data-desc');

      const guideBox = document.getElementById('baloa-prob-inline-solution');
      const guideBody = document.getElementById('baloa-inline-sol-body');
      if (!guideBox || !guideBody) return;

      guideBox.style.display = 'block';
      guideBody.innerHTML = '<div class="baloa-sol-loading" style="padding: 16px; text-align: center; color: var(--text-muted);">⏳ Cargando guía técnica detallada...</div>';

      const analyzedUrl = (document.getElementById('baloa-url-input') && document.getElementById('baloa-url-input').value) || (window.BALOA && BALOA.post_url) || '';

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_get_solution',
          nonce: BALOA.nonce,
          check_id: id,
          module: module,
          desc: desc,
          url: analyzedUrl
        })
      })
      .then(res => res.json())
      .then(res => {
        if (res.success && guideBody) {
          guideBody.innerHTML = res.data.solution_html || '<p style="color:var(--text-secondary);">No se encontraron instrucciones adicionales.</p>';
          guideBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else if (guideBody) {
          guideBody.innerHTML = '<p style="color:var(--red);">No se pudo cargar la guía para este problema.</p>';
        }
      })
      .catch(() => {
        if (guideBody) guideBody.innerHTML = '<p style="color:var(--red);">Error de conexión al cargar la solución.</p>';
      });
    }
  });

  // 11. Toggle Problemas Ignorados
  document.addEventListener('click', function(e) {
    const ignoredToggle = e.target.closest('#baloa-prob-toggle-ignored');
    if (ignoredToggle) {
      e.preventDefault();
      admin.state.showOnlyIgnored = !admin.state.showOnlyIgnored;
      admin.applyProblemsFilters();
    }
  });

  // 12. Ignorar / Restaurar problema individual
  document.addEventListener('click', function(e) {
    const btnIgnore = e.target.closest('.btn-toggle-ignore');
    if (btnIgnore) {
      e.preventDefault();
      const problemId = btnIgnore.getAttribute('data-id');
      if (problemId) {
        admin.toggleIgnoredProblem(problemId);
      }
    }
  });

  // 13. Navegación fluida Problema -> Módulo técnico
  document.addEventListener('click', function(e) {
    const modLink = e.target.closest('.baloa-prob-module-link');
    if (modLink) {
      e.preventDefault();
      const modKey = modLink.getAttribute('data-module');
      const problemId = modLink.getAttribute('data-id');
      if (modKey && typeof admin !== 'undefined') {
        if (typeof admin.navigateToModule === 'function') {
          admin.navigateToModule(modKey, problemId);
        } else {
          admin.state.activeModule = modKey;
          admin.state.selectedProblemId = problemId || null;
          if (typeof admin.renderModuleView === 'function') {
            admin.renderModuleView(modKey);
          }
        }
      }
    }
  });

  // 14. Navegación hacia Sitemap desde el cierre contextual de Problemas
  document.addEventListener('click', function(e) {
    const sitemapBtn = e.target.closest('.baloa-btn-goto-sitemap');
    if (sitemapBtn) {
      e.preventDefault();
      if (typeof admin !== 'undefined' && typeof admin.setModule === 'function') {
        admin.setModule('sitemap');
      }
    }
  });

  // 15. Auto-Fix Masivo en Problemas
  document.addEventListener('click', function(e) {
    const btnAll = e.target.closest('#btn-autofix-all-problems');
    if (btnAll) {
      e.preventDefault();
      
      const fixableProblems = (admin.state.globalProblems || []).filter(p => p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present' && p.id !== 'images_missing_alt' && p.id !== 'images_empty_alt');
      if (fixableProblems.length === 0) return;

      admin.setStepperStep(3); // Paso 3: Solucionar

      btnAll.disabled = true;
      btnAll.style.opacity = '0.7';

      const urlInput = document.getElementById('baloa-url-input');
      const analyzedUrl = ((urlInput ? urlInput.value : '') || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '').replace(/\/$/, '');
      
      const fixesData = fixableProblems.map(p => ({
        id: p.id,
        module: p.module,
        url: analyzedUrl,
        title: p.title || p.id
      }));

      if (typeof admin.executeSequentialAutofixes === 'function') {
        admin.executeSequentialAutofixes(
          fixesData,
          function(current, total) {
            const spanText = btnAll.querySelector('span');
            if (spanText) spanText.textContent = 'Solucionando (' + current + '/' + total + ')...';
          },
          function(result) {
            const spanText = btnAll.querySelector('span');
            if (spanText) spanText.textContent = 'Aplicar todos los Auto-fixes';
            btnAll.style.opacity = '1';
            btnAll.disabled = false;
            btnAll.style.display = 'none';

            admin.setStepperStep(4); // Paso 4: Verificar

            const analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
            if (analyzeBtnDash) analyzeBtnDash.click();
          }
        );
      }
    }
  });

  // 16. Quick Wins Apply All
  document.addEventListener('click', function(e) {
    const btn = e.target.closest('#btn-qw-apply');
    if (btn) {
      e.preventDefault();
      
      const isWp = admin.state.lastDashboardResult && admin.state.lastDashboardResult.wordpress_data && admin.state.lastDashboardResult.wordpress_data.is_wordpress;
      
      if (isWp) {
        const items = admin.state.wpActiveTab === 'posts' ? admin.state.wpPosts : admin.state.wpPages;
        const allFixes = [];

        items.forEach(item => {
          const problems = item.problems || [];
          problems.forEach(p => {
            if (p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present' && p.id !== 'images_missing_alt' && p.id !== 'images_empty_alt') {
              allFixes.push({
                id: p.id,
                module: p.module,
                url: item.url,
                postTitle: item.title
              });
            }
          });
        });

        if (allFixes.length === 0) {
          alert('No hay sugerencias automáticas para aplicar en este lote.');
          return;
        }

        btn.disabled = true;
        btn.style.opacity = '0.7';

        if (typeof admin.executeSequentialAutofixes === 'function') {
          admin.executeSequentialAutofixes(
            allFixes,
            function(current, total, currentFix) {
              btn.textContent = '⏳ Aplicando (' + current + '/' + total + ') - ' + (currentFix.postTitle || '');
            },
            function(result) {
              btn.textContent = '🌟 Aplicar todas las sugerencias';
              btn.style.opacity = '1';
              btn.disabled = false;
              
              items.forEach(item => {
                const cacheKey = 'baloa_structure_auditor_seo_wp_cache_' + encodeURIComponent(item.url);
                localStorage.removeItem(cacheKey);
                item.score = null;
                item.problems = null;
                item.results = null;
              });

              if (typeof admin.renderWpPostsList === 'function') admin.renderWpPostsList(admin.state.wpIsLocal);
              if (typeof admin.updateWpSummaryKpi === 'function') admin.updateWpSummaryKpi();
              if (typeof admin.lazyAnalyzeWpContent === 'function') admin.lazyAnalyzeWpContent(admin.state.wpIsLocal);
            }
          );
        }
      } else {
        if (!admin.state.globalProblems || admin.state.globalProblems.length === 0) return;
        
        const qws = admin.state.globalProblems.slice(0, 3);
        const fixableQws = qws.filter(q => q.supports_autofix === true && q.id !== 'llms_txt_present' && q.id !== 'llms_full_txt_present' && q.id !== 'images_missing_alt' && q.id !== 'images_empty_alt');
        
        if (fixableQws.length === 0) {
          alert('Las sugerencias recomendadas requieren acción manual (puedes hacer click en "Solucionar ahora" o "Guía técnica" en cada problema para ver los detalles).');
          return;
        }

        btn.disabled = true;
        btn.style.opacity = '0.7';

        const urlInput = document.getElementById('baloa-url-input');
        const analyzedUrl = ((urlInput ? urlInput.value : '') || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '').replace(/\/$/, '');
        
        const fixesData = fixableQws.map(q => ({
          id: q.id,
          module: q.module,
          url: analyzedUrl,
          title: q.title || q.id
        }));

        if (typeof admin.executeSequentialAutofixes === 'function') {
          admin.executeSequentialAutofixes(
            fixesData,
            function(current, total) {
              btn.textContent = '⏳ Solucionando (' + current + '/' + total + ')...';
            },
            function(result) {
              btn.textContent = '🌟 Aplicar todas las sugerencias';
              btn.style.opacity = '1';
              btn.disabled = false;
              const analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
              if (analyzeBtnDash) analyzeBtnDash.click();
            }
          );
        }
      }
    }
  });
}

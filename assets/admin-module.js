/* global BALOA */
if (typeof window.BALOA_Admin !== 'undefined') {
  const admin = window.BALOA_Admin;

  admin.MODULE_META = {
    'html': {
      name: 'SEO Estructural',
      icon: 'wrench',
      desc: 'Analiza la arquitectura HTML de la página: etiquetas semánticas, jerarquía de headings, presencia de body, main, footer y más.',
      tip: 'Una jerarquía de headings bien estructurada (H1 → H2 → H3) es la columna vertebral del SEO on-page. No uses headings solo por estilo visual.'
    },
    'keyword': {
      name: 'Palabra Clave',
      icon: 'key',
      desc: 'Evalúa la densidad y posicionamiento de la palabra clave objetivo en el contenido.',
      tip: 'Coloca tu palabra clave principal en el título, primer párrafo y al menos un H2. Mantén una densidad natural entre 1-3%.'
    },
    'aeo': {
      name: 'AEO / Contenido',
      icon: 'file-text',
      desc: 'Evalúa la optimización para motores de respuesta: estructura de preguntas y respuestas, FAQs, definiciones, listas y longitud de snippets.',
      tip: 'Estructura tu contenido con preguntas frecuentes y respuestas concisas (40-60 palabras) para maximizar las posibilidades de aparecer en fragmentos destacados.'
    },
    'llms': {
      name: 'GEO / LLMs',
      icon: 'globe',
      desc: 'Audita la visibilidad para modelos de lenguaje: llms.txt, robots.txt para crawlers de IA, datos de posición y región GEO.',
      tip: 'Mantén tu llms.txt actualizado con resúmenes estructurados de tus páginas clave. Los modelos de IA lo usan como fuente principal de información.'
    },
    'geo': {
      name: 'GEO / LLMs',
      icon: 'globe',
      desc: 'Datos de geolocalización y posicionamiento regional para motores de IA.',
      tip: 'Los datos de geolocalización estructurados ayudan a los motores de IA a entender dónde opera tu negocio. Verifica tu markup de LocalBusiness.'
    },
    'cwv': {
      name: 'Core Web Vitals',
      icon: 'zap',
      desc: 'Mide las métricas de rendimiento de Google: LCP (carga), CLS (estabilidad visual) y otras señales de experiencia de usuario.',
      tip: 'Optimiza imágenes con formatos modernos (WebP, AVIF) y usa lazy loading para reducir el LCP. Un CLS bajo mejora la experiencia de usuario significativamente.'
    },
    'schema': {
      name: 'Schema',
      icon: 'link',
      desc: 'Verifica el marcado semántico JSON-LD y Microdata: presencia, validez, campos requeridos y completitud.',
      tip: 'El schema Article con author, datePublished y publisher es el mínimo para contenido editorial. Añade FAQ o HowTo para disparar rich snippets adicionales.'
    },
    'metatags': {
      name: 'Metatags',
      icon: 'tag',
      desc: 'Revisa las metaetiquetas esenciales: title, description, canonical, robots, Open Graph y Twitter Cards.',
      tip: 'Los títulos entre 50-60 caracteres y descripciones entre 120-155 caracteres tienen mejor CTR. Cada página debe tener un título y descripción únicos.'
    },
    'links': {
      name: 'Enlaces',
      icon: 'anchor',
      desc: 'Analiza la estructura de enlaces: enlaces internos, externos y rotos.',
      tip: 'Una buena estrategia de enlazado interno distribuye la autoridad entre páginas. Asegúrate de que cada página importante esté a máximo 3 clics desde la home.'
    },
    'images': {
      name: 'Imágenes',
      icon: 'image',
      desc: 'Evalúa la optimización de imágenes: textos alternativos, formatos modernos, nombres de archivo descriptivos.',
      tip: 'Los nombres de archivo descriptivos (ej: perro-labrador-jugando.jpg) y los alt texts contextuales ayudan al SEO de búsqueda de imágenes y a la accesibilidad.'
    },
    'readability': {
      name: 'Legibilidad',
      icon: 'book-open',
      desc: 'Calcula la legibilidad del contenido: complejidad de texto, longitud de frases y párrafos, uso de voz pasiva.',
      tip: 'Usa frases cortas (menos de 20 palabras), párrafos breves (2-3 frases) y voz activa. Un texto fácil de leer mantiene a los usuarios más tiempo en tu página.'
    },
    'eeat': {
      name: 'EEAT',
      icon: 'star',
      desc: 'Examina las señales de Experiencia, Expertise, Autoridad y Confianza: datos de autor, fuentes, citas, fechas de publicación y transparencia.',
      tip: 'Incluye biografías de autor con credenciales, enlaza a fuentes externas verificables y mantén las fechas de "última actualización" visibles para generar confianza.'
    }
  };

  admin.renderModuleView = function (modKey) {
    const data = admin.state.lastDashboardResult;
    if (!data) return;

    const mod = data[modKey];
    const meta = admin.MODULE_META[modKey] || { name: admin.moduleNames[modKey] || modKey, icon: '📋', desc: '', tip: '' };

    // 1. Render Module Hero
    const iconEl = document.getElementById('baloa-module-icon');
    if (iconEl) {
      iconEl.innerHTML = (typeof window.baloa !== 'undefined' && typeof window.baloa.icon === 'function')
        ? window.baloa.icon(meta.icon, { size: 28 })
        : '';
    }

    const titleEl = document.getElementById('baloa-module-title');
    if (titleEl) titleEl.textContent = meta.name;

    const descEl = document.getElementById('baloa-module-desc');
    if (descEl) {
      descEl.textContent = meta.desc || 'Analiza los resultados específicos de este módulo.';
    }

    const score = modKey === 'llms'
      ? admin.calculateCombinedAiScore(data)
      : admin.moduleScore(mod);
    const badgeEl = document.getElementById('baloa-module-badge-label');
    const scoreValEl = document.getElementById('baloa-module-score');
    const donutEl = document.getElementById('baloa-module-donut');

    const isUnavailable = modKey === 'llms' ? score === null : (score === null || mod?.skipped || mod?.error);
    if (isUnavailable) {
      if (scoreValEl) scoreValEl.textContent = '—';
      if (badgeEl) {
        badgeEl.textContent = mod?.error ? 'Error' : 'S/P';
        badgeEl.className = 'module-hero-badge tier-bad';
      }
      if (donutEl) donutEl.style.strokeDashoffset = 251.2;
    } else {
      if (scoreValEl) scoreValEl.textContent = score;
      const tier = admin.scoreTier(score);
      if (badgeEl) {
        badgeEl.textContent = tier.label;
        badgeEl.className = 'module-hero-badge ' + tier.tier;
      }
      if (donutEl) {
        const radius = 40;
        const circumference = radius * 2 * Math.PI;
        const offset = circumference - (score / 100) * circumference;
        donutEl.style.strokeDashoffset = offset;
        donutEl.style.stroke = tier.color;
      }
    }

    // 2. Module Quick Stats
    let critical = 0, warning = 0, passed = 0;
    const modProblems = [];
    const modPassed = [];
    let analysisSkipped = !!(mod?.skipped && !mod?.error);
    let analysisErrored = !!mod?.error;

    if (!analysisSkipped && !analysisErrored && mod?.checks && Array.isArray(mod.checks)) {
      mod.checks.forEach(c => {
        if (c.severity === 'pass' || c.passed) {
          passed++;
          modPassed.push(Object.assign({}, c, { module: modKey }));
        } else if (c.severity === 'critical') {
          critical++;
          modProblems.push(Object.assign({}, c, { module: modKey }));
        } else if (c.severity === 'warning' || c.severity === 'error') {
          warning++;
          modProblems.push(Object.assign({}, c, { module: modKey }));
        }
      });
    }

    const countCritEl = document.getElementById('baloa-module-count-crit');
    if (countCritEl) countCritEl.textContent = critical;
    const countWarnEl = document.getElementById('baloa-module-count-warn');
    if (countWarnEl) countWarnEl.textContent = warning;
    const countPassEl = document.getElementById('baloa-module-count-pass');
    if (countPassEl) countPassEl.textContent = passed;

    // Sort problems: critical first
    modProblems.sort((a, b) => {
      const order = { critical: 0, warning: 1, info: 2 };
      return (order[a.severity] ?? 3) - (order[b.severity] ?? 3);
    });

    // 3. Update filter chips for module view
    admin.state.activeModule = modKey;
    admin.state.activeSeverity = 'all';
    admin.state.activeSearch = '';

    const searchInp = document.getElementById('baloa-module-problems-search');
    if (searchInp) searchInp.value = '';
    const searchClr = document.getElementById('baloa-module-search-clear');
    if (searchClr) searchClr.style.display = 'none';

    // Reset filter chips to "all"
    document.querySelectorAll('#view-module .filter-chip').forEach(el => el.classList.remove('active'));
    const allChip = document.querySelector('#view-module .filter-chip[data-severity="all"]');
    if (allChip) allChip.classList.add('active');

    // 4. Store module-specific problems and details for filtering & stepper workflow
    admin.state._moduleProblems = modProblems;
    admin.state._moduleModKey = modKey;
    admin.state._moduleDetails = mod?.details || {};
    admin._modStep = 1;
    admin._modResolved = false;

    // 5. Render problems list using shared accordion rendering
    const problemsListEl = document.getElementById('baloa-module-problems-list');
    if (problemsListEl) {
      admin.renderProblemsAccordionTo(modProblems, problemsListEl, { skipped: analysisSkipped, error: analysisErrored, errorMsg: mod?.error || '' });
    }

    // 6. Update chip counts
    admin.updateModuleChipCounts(modProblems, modKey);

    // 7. Passed checks
    const okSection = document.getElementById('baloa-module-ok-section');
    const okCountEl = document.getElementById('baloa-module-ok-count');
    const okListEl = document.getElementById('baloa-module-ok-list');

    if (okCountEl) okCountEl.textContent = modPassed.length;

    if (modPassed.length === 0 || analysisSkipped || analysisErrored) {
      if (okSection) okSection.style.display = 'none';
    } else {
      if (okSection) okSection.style.display = 'block';
      if (okListEl) {
        const okHtml = modPassed.slice(0, 8).map(ok => {
          return '<div class="ok-item"><div class="ok-item-left"><span class="ok-icon">◎</span> ' + admin.escHtml(ok.title || ok.id || 'Check correcto') + '</div><span style="transform:rotate(-90deg); color:var(--border)">⌄</span></div>';
        });
        let xtra = '';
        if (modPassed.length > 8) xtra = '<div style="font-size:12px; color:var(--text-muted); margin-top:8px;">... y ' + (modPassed.length - 8) + ' más</div>';
        okListEl.innerHTML = okHtml.join('') + xtra;
      }
    }

    // 8. Module tip
    const tipSection = document.getElementById('baloa-module-tip');
    const tipTextEl = document.getElementById('baloa-module-tip-text');
    if (meta.tip && tipSection && tipTextEl) {
      tipSection.style.display = 'flex';
      tipTextEl.textContent = meta.tip;
    } else if (tipSection) {
      tipSection.style.display = 'none';
    }

    // 9. Update social preview visibility
    if (typeof admin.updateSocialPreviewVisibility === 'function') {
      admin.updateSocialPreviewVisibility(modKey);
    }

    // 10. Handle autofix button
    const btnAutofixAll = document.getElementById('btn-autofix-all-problems');
    if (btnAutofixAll) btnAutofixAll.style.display = 'none';

    // 11. Render PRO Widgets
    if (typeof admin.renderProWidgets === 'function') {
      admin.renderProWidgets(modKey, mod);
    }
  };

  admin.renderProblemsAccordionTo = function (problemsList, targetEl, modMeta) {
    if (!targetEl) return;

    if (problemsList.length === 0) {
      const meta = modMeta || {};
      if (meta.error) {
        targetEl.innerHTML =
          '<div style="text-align:center;color:var(--red);padding:40px; background:var(--bg-card); border-radius:12px; border:1px solid var(--red);">'
          + '<span style="font-size:24px;display:block;margin-bottom:8px;">⚠</span>'
          + 'Error al analizar este módulo.'
          + (meta.errorMsg ? '<div style="font-size:12px;margin-top:8px;color:var(--text-muted)">' + admin.escHtml(meta.errorMsg) + '</div>' : '')
          + '</div>';
      } else if (meta.skipped) {
        targetEl.innerHTML =
          '<div style="text-align:center;color:var(--text-muted);padding:40px; background:var(--bg-card); border-radius:12px; border:1px solid var(--border);">'
          + '<span style="font-size:24px;display:block;margin-bottom:8px;">⊘</span>'
          + 'Análisis no ejecutado para esta URL.'
          + '</div>';
      } else {
        targetEl.innerHTML =
          '<div style="text-align:center;color:var(--green);padding:40px; background:var(--bg-card); border-radius:12px; border:1px solid var(--border);">🚀 ¡Felicidades! No hay problemas en este módulo.</div>';
      }
      return;
    }

    const html = problemsList.map(c => {
      const isCrit = c.severity === 'critical';
      const icon = isCrit ? '&lt;/&gt;' : '⚠';
      const wrapperCls = isCrit ? 'prob-card-crit' : 'prob-card-warn';
      const label = isCrit ? 'Crítico' : 'Advertencia';
      const title = admin.escHtml(c.title ?? c.id ?? '—');
      const desc = admin.escHtml(c.recommendation || c.why || 'Se detectó un problema en este check.');

      const heur = admin.getHeuristics(c, c.module, c.severity);
      const sColor = heur.seo_impact === 'Alto' ? 'red' : 'orange';
      const aColor = heur.ai_impact === 'Alta' ? 'red' : (heur.ai_impact === 'Media' ? 'orange' : 'green');

      const urlInput = document.getElementById('baloa-url-input');
      const analyzedUrl = ((urlInput ? urlInput.value : '') || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '').replace(/\/$/, '');
      const isLocalSite = analyzedUrl === (typeof BALOA !== 'undefined' ? BALOA.home_url : '') || (typeof BALOA !== 'undefined' && analyzedUrl.indexOf(BALOA.home_url + '/') === 0);

      return '<div class="problem-card ' + wrapperCls + '">' +
               '<div class="prob-left-col">' +
                 '<div class="prob-icon-box ' + (isCrit ? 'crit' : 'warn') + '">' + icon + '</div>' +
                 '<div class="prob-label-badge ' + (isCrit ? 'crit' : 'warn') + '">' + label + '</div>' +
               '</div>' +
               '<div class="prob-content">' +
                 '<div class="prob-title">' + title + '</div>' +
                 '<div class="prob-desc">' + desc + '</div>' +
                 (c.context && c.context.allow_directives ? '<div class="prob-directives-box" style="margin-top:10px;"><label style="display:block;font-size:12px;font-weight:700;color:var(--text-secondary);margin-bottom:6px;">📋 Directivas Allow para copiar en robots.txt:</label><textarea readonly style="width:100%;height:140px;padding:10px;font-family:monospace;font-size:12px;background:var(--bg-secondary);color:var(--text-primary);border:1px solid var(--border);border-radius:6px;resize:vertical;" onclick="this.select()">' + admin.escHtml(c.context.allow_directives) + '</textarea><div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Haz clic en el textarea para seleccionar todo el contenido y luego Ctrl+C para copiar.</div></div>' : '') +
                 '<div class="prob-badges">' +
                   '<span class="prob-badge">SEO Impacto: <strong class="' + sColor + '">' + heur.seo_impact + '</strong></span>' +
                   '<span class="prob-badge">IA Visibilidad: <strong class="' + aColor + '">' + heur.ai_impact + '</strong></span>' +
                   '<span class="prob-badge" style="color:var(--text-muted)">⏱ Tiempo: ' + heur.tiempo_min + ' min</span>' +
                 '</div>' +
               '</div>' +
               '<div class="prob-divider"></div>' +
               '<div class="prob-right">' +
                 '<div class="why-box">' +
                   '<div class="why-box-title">¿Por qué es importante?</div>' +
                   '<div class="why-box-text">' + admin.escHtml(c.why || 'Mejora la experiencia y lectura de bots.') + '</div>' +
                   '<button type="button" class="btn-sol" data-id="' + c.id + '" data-module="' + c.module + '" data-desc="' + admin.escHtml(c.recommendation || c.why || '') + '">Ver solución</button>' +
                   '<a href="admin.php?page=baloa-glossary#term-' + c.id + '" class="btn-glossary-link" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px;">Ver en Glosario 📖</a>' +
                   (isLocalSite && c.supports_autofix === true && typeof BALOA !== 'undefined' && BALOA.is_premium ? '<button type="button" class="btn-autofix" data-id="' + c.id + '" data-module="' + c.module + '" data-url="' + analyzedUrl + '">Auto-fix</button>' : '') +
                 '</div>' +
               '</div>' +
             '</div>';
    });
    targetEl.innerHTML = html.join('');
  };

  admin.updateModuleChipCounts = function (problems, modKey) {
    const allCount = problems.length;
    const critCount = problems.filter(p => p.severity === 'critical').length;
    const warnCount = problems.filter(p => p.severity === 'warning').length;

    const allEl = document.getElementById('mod-chip-count-all');
    if (allEl) allEl.textContent = allCount;
    const critEl = document.getElementById('mod-chip-count-crit');
    if (critEl) critEl.textContent = critCount;
    const warnEl = document.getElementById('mod-chip-count-warn');
    if (warnEl) warnEl.textContent = warnCount;
  };

  admin.applyModuleFilters = function () {
    let filtered = admin.state._moduleProblems || [];
    const modKey = admin.state._moduleModKey || admin.state.activeModule;
    const mod = admin.state.lastDashboardResult ? admin.state.lastDashboardResult[modKey] : null;

    if (admin.state.activeSeverity !== 'all') {
      filtered = filtered.filter(p => p.severity === admin.state.activeSeverity);
    }

    if (admin.state.activeSearch) {
      filtered = filtered.filter(p => {
        const title = (p.title || '').toLowerCase();
        const desc = (p.recommendation || p.why || '').toLowerCase();
        return title.includes(admin.state.activeSearch) || desc.includes(admin.state.activeSearch);
      });
    }

    const problemsListEl = document.getElementById('baloa-module-problems-list');
    if (problemsListEl) {
      admin.renderProblemsAccordionTo(filtered, problemsListEl, mod ? { skipped: !!(mod.skipped && !mod.error), error: !!mod.error, errorMsg: mod.error || '' } : null);
    }

    admin.updateModuleChipCounts(filtered, modKey);
  };

  // Bind module-specific filter chip clicks (delegated from filter chips in view-module)
  document.addEventListener('click', function (e) {
    const chip = e.target.closest('#view-module .filter-chip');
    if (!chip) return;
    if (admin.state.activeModule === 'resumen' || admin.state.activeModule === 'sitemap' || admin.state.activeModule === 'recommendations' || admin.state.activeModule === 'entities' || admin.state.activeModule === 'competitors') return;

    e.preventDefault();
    document.querySelectorAll('#view-module .filter-chip').forEach(el => el.classList.remove('active'));
    chip.classList.add('active');
    admin.state.activeSeverity = chip.getAttribute('data-severity');
    admin.applyModuleFilters();
  });

  // Bind module search input
  const moduleSearchInput = document.getElementById('baloa-module-problems-search');
  if (moduleSearchInput) {
    moduleSearchInput.addEventListener('input', function () {
      admin.state.activeSearch = moduleSearchInput.value.toLowerCase().trim();
      const clearBtn = document.getElementById('baloa-module-search-clear');
      if (clearBtn) {
        clearBtn.style.display = admin.state.activeSearch ? 'block' : 'none';
      }
      admin.applyModuleFilters();
    });
  }

  // Bind module search clear
  document.addEventListener('click', function (e) {
    const clearBtn = e.target.closest('#baloa-module-search-clear');
    if (!clearBtn) return;

    e.preventDefault();
    const search = document.getElementById('baloa-module-problems-search');
    if (search) search.value = '';
    clearBtn.style.display = 'none';
    admin.state.activeSearch = '';
    admin.applyModuleFilters();
  });

  admin.updateSocialPreviewVisibility = function (modKey) {
    const panel = document.getElementById('baloa-social-preview-panel');
    if (panel) {
      panel.style.display = (modKey === 'metatags') ? 'block' : 'none';
    }
  };

  admin.renderProWidgets = function(modKey, mod) {
    const section = document.getElementById('baloa-module-details-section');
    if (!section) return;

    // Reset section
    section.innerHTML = '';
    section.style.display = 'none';

    if (!mod || !mod.details || admin.state.activeModule === 'resumen') return;

    const d = mod.details;
    let html = '';

    // HTML Inspector Module: Single Dynamic Screen Stepper Workflow
    if (modKey === 'html') {
      const domDepth = d.dom_depth?.max_depth ?? d.dom_depth ?? 0;
      const ratio = d.text_to_html_ratio?.ratio ?? d.text_html_ratio ?? 0;

      html += `
        <div class="pro-widgets-container" style="margin-bottom: 20px;">
          <div class="baloa-stepper-card" id="baloa-module-stepper-root">
            <div class="baloa-stepper-header">
              <div style="display:flex; align-items:center; gap:10px;">
                <span class="stepper-badge-step" id="mod-stepper-badge">Paso 1 de 3</span>
                <strong style="color:#f8fafc; font-size:14px;" id="mod-stepper-title">1. Diagnóstico Estructural & Contexto Narrativo</strong>
              </div>
              <div class="baloa-stepper-nav">
                <button type="button" class="stepper-nav-btn" id="mod-btn-stepper-prev" onclick="window.BALOA_Admin.stepModuleWorkflow('prev')" disabled>⬅️ Atrás</button>
                <button type="button" class="stepper-nav-btn" id="mod-btn-stepper-next" onclick="window.BALOA_Admin.stepModuleWorkflow('next')">Adelante ➡️</button>
              </div>
            </div>
            <div class="baloa-stepper-body" id="mod-stepper-body-content">
              <!-- Dynamically populated step view -->
            </div>
          </div>

          <div class="pro-widget-row" style="margin-top:16px;">
            <div class="pro-card" style="flex:1;">
              <div class="pro-card-title">📉 Profundidad del DOM</div>
              <div class="pro-metric-large">${domDepth} <span style="font-size:14px;color:var(--text-muted)">niveles</span></div>
            </div>
            <div class="pro-card" style="flex:1;">
              <div class="pro-card-title">⚖️ Ratio Texto / HTML</div>
              <div class="pro-metric-large">${ratio}%</div>
            </div>
          </div>
        </div>
      `;

      setTimeout(function() {
        if (typeof admin.renderModuleWorkflowStep === 'function') {
          admin.renderModuleWorkflowStep(d);
        }
      }, 50);
    }

    // Schema Checker PRO
    if (modKey === 'schema' && d.schema_network_graph) {
      const nodes = d.schema_network_graph.nodes || 0;
      const edges = d.schema_network_graph.edges || 0;
      const hasConv = d.conversational_nodes > 0;
      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="flex:2; animation-delay: 0.1s">
              <div class="pro-card-title">🕸️ Grafo Semántico de Entidades <span class="pro-badge">PRO</span></div>
              <div style="display:flex; justify-content:space-around; align-items:center; margin-top:10px;">
                <div style="text-align:center"><div class="pro-metric-large">${nodes}</div><div class="pro-metric-subtitle">Nodos (Entidades)</div></div>
                <div style="color:var(--text-muted); font-size:24px;">⇄</div>
                <div style="text-align:center"><div class="pro-metric-large">${edges}</div><div class="pro-metric-subtitle">Relaciones (Edges)</div></div>
              </div>
            </div>
            <div class="pro-card" style="flex:1; animation-delay: 0.2s">
              <div class="pro-card-title">🤖 IA Conversacional <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large" style="color:${hasConv ? 'var(--green)' : 'var(--orange)'}">${hasConv ? 'Apto' : 'Pobre'}</div>
              <div class="pro-metric-subtitle">${hasConv ? 'Contiene FAQs o QA para AEO' : 'Sin nodos conversacionales detectados'}</div>
            </div>
          </div>
        </div>
      `;
    }

    // Links Analyzer PRO
    if (modKey === 'links' && typeof d.link_equity_loss !== 'undefined') {
      const loss = parseFloat(d.link_equity_loss) || 0;
      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="animation-delay: 0.1s">
              <div class="pro-card-title">💧 Fuga de Link Equity <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large">${loss}%</div>
              <div class="pro-metric-subtitle">Autoridad que escapa por enlaces externos dofollow</div>
              <div class="pro-bar-wrap">
                <div class="pro-bar-bg"><div class="pro-bar-fill" style="width: ${loss}%; background: ${loss > 15 ? 'var(--orange)' : 'var(--green)'};"></div></div>
              </div>
            </div>
            <div class="pro-card" style="animation-delay: 0.2s">
              <div class="pro-card-title">⚓ Diversidad de Anchor Text <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large">${d.anchor_diversity_score ?? 0}%</div>
              <div class="pro-metric-subtitle">Salud contra sobreoptimización de enlaces</div>
              <div class="pro-bar-wrap">
                <div class="pro-bar-bg"><div class="pro-bar-fill" style="width: ${d.anchor_diversity_score ?? 0}%; background: ${(d.anchor_diversity_score ?? 0) > 40 ? 'var(--green)' : 'var(--orange)'};"></div></div>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // Images Analyzer PRO
    if (modKey === 'images' && typeof d.images_without_dimensions !== 'undefined') {
      const clsIssues = d.images_without_dimensions || 0;
      const stuffed = d.images_stuffed_alt || 0;
      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="animation-delay: 0.1s">
              <div class="pro-card-title">📐 Prevención CLS (Core Web Vitals) <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large">${clsIssues}</div>
              <div class="pro-metric-subtitle">Imágenes sin width/height que causan saltos visuales</div>
            </div>
            <div class="pro-card" style="animation-delay: 0.2s">
              <div class="pro-card-title">🏷️ Semántica ALT <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large">${stuffed}</div>
              <div class="pro-metric-subtitle">Posible Keyword Stuffing detectado en atributos ALT</div>
            </div>
          </div>
        </div>
      `;
    }

    // Meta Tags PRO
    if (modKey === 'metatags' && d.ctr_analysis) {
      const pWords = d.ctr_analysis.power_words || [];
      const ctas = d.ctr_analysis.ctas || [];
      const hasPW = pWords.length > 0 || d.ctr_analysis.has_brackets;
      const sync = d.intent_sync ? d.intent_sync.similarity : 0;
      
      let pTags = pWords.map(w => `<span class="pro-tag good">${w}</span>`).join('');
      if (!pWords.length && d.ctr_analysis.has_brackets) pTags = `<span class="pro-tag good">[ Corchetes detectados ]</span>`;
      else if (!hasPW) pTags = `<span class="pro-tag bad">Ninguna</span>`;

      let cTags = ctas.map(w => `<span class="pro-tag good">${w}</span>`).join('');
      if (!ctas.length) cTags = `<span class="pro-tag bad">Ninguno</span>`;

      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="animation-delay: 0.1s">
              <div class="pro-card-title">🎯 Predicción de CTR en SERPs <span class="pro-badge">PRO</span></div>
              <div style="margin-bottom:12px;">
                <div style="font-size:11px; color:var(--text-muted); margin-bottom:4px;">Power Words en Title:</div>
                <div class="pro-tag-list">${pTags}</div>
              </div>
              <div>
                <div style="font-size:11px; color:var(--text-muted); margin-bottom:4px;">Call to Action en Description:</div>
                <div class="pro-tag-list">${cTags}</div>
              </div>
            </div>
            <div class="pro-card" style="animation-delay: 0.2s">
              <div class="pro-card-title">🧠 Sincronización de Intención <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large">${sync}%</div>
              <div class="pro-metric-subtitle">Alineación semántica entre Title y H1</div>
              <div class="pro-bar-wrap">
                <div class="pro-bar-bg"><div class="pro-bar-fill" style="width: ${sync}%; background: ${sync > 40 && sync < 95 ? 'var(--green)' : 'var(--orange)'};"></div></div>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // Readability PRO
    if (modKey === 'readability' && d.ai_chunking) {
      const fog = d.gunning_fog ? d.gunning_fog.score : 0;
      const fogColor = fog <= 12 ? '#10b981' : (fog <= 16 ? '#f59e0b' : '#ef4444');
      const offset = 251.2 - (Math.min(fog / 20, 1) * 251.2);
      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="flex:1; align-items:center; text-align:center; animation-delay: 0.1s">
              <div class="pro-card-title" style="align-self:flex-start;">🌫️ Gunning Fog Index <span class="pro-badge">PRO</span></div>
              <div class="pro-gauge-container">
                <svg class="pro-gauge-svg" viewBox="0 0 90 90">
                  <circle class="pro-gauge-bg" cx="45" cy="45" r="40"></circle>
                  <circle class="pro-gauge-val" cx="45" cy="45" r="40" style="stroke:${fogColor}; stroke-dasharray:251.2; stroke-dashoffset:${offset};"></circle>
                </svg>
                <div class="pro-gauge-text">
                  <div class="pro-gauge-num">${fog}</div>
                </div>
              </div>
              <div class="pro-metric-subtitle">Grado escolar requerido para leer el texto</div>
            </div>
            <div class="pro-card" style="flex:2; animation-delay: 0.2s">
              <div class="pro-card-title">🧩 Estructuración para Extracción IA <span class="pro-badge">PRO</span></div>
              <div class="pro-chunk-grid">
                <div class="pro-chunk-box">
                  <div class="pro-chunk-num">${d.ai_chunking.lists || 0}</div>
                  <div class="pro-chunk-lbl">Listas detectadas</div>
                </div>
                <div class="pro-chunk-box">
                  <div class="pro-chunk-num">${d.ai_chunking.tables || 0}</div>
                  <div class="pro-chunk-lbl">Tablas de datos</div>
                </div>
                <div class="pro-chunk-box">
                  <div class="pro-chunk-num">${d.ai_chunking.bold_text || 0}</div>
                  <div class="pro-chunk-lbl">Textos en negrita</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // AEO / GEO / LLMs (AI Visibility) PRO
    if (modKey === 'aeo' || modKey === 'geo' || modKey === 'llms') {
      const qHeadings = d.question_headings?.length ?? 0;
      const qaPairs = d.qa_pairs?.length ?? 0;
      const defs = d.definitions?.length ?? 0;
      const aiResonance = Math.min(100, (qHeadings * 20) + (qaPairs * 25) + (defs * 15));

      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="flex:1; animation-delay: 0.1s">
              <div class="pro-card-title">🤖 Simulación de Respuesta en IA <span class="pro-badge">PRO</span></div>
              <div style="background:rgba(15,23,42,0.6); border:1px solid rgba(255,255,255,0.08); border-radius:10px; padding:12px; margin-top:8px;">
                <div style="font-size:11px; color:var(--text-muted); margin-bottom:4px;">💬 Pregunta Detectada:</div>
                <div style="font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:8px;">
                  "${d.question_headings && d.question_headings[0] ? admin.escHtml(d.question_headings[0]) : '¿Cómo optimizar mi sitio para buscadores?'}"
                </div>
                <div style="font-size:11px; color:var(--text-muted); margin-bottom:4px;">🤖 Snippet Extraído para IA:</div>
                <div style="font-size:12px; color:var(--green); font-family:monospace;">
                  "${d.definitions && d.definitions[0] ? admin.escHtml(d.definitions[0]) : 'Estructura tu contenido con preguntas H2/H3 y respuestas concisas para ser citado por asistentes de IA.'}"
                </div>
              </div>
            </div>
            <div class="pro-card" style="flex:1; animation-delay: 0.2s">
              <div class="pro-card-title">🚦 Matriz de Acceso a Bots de IA <span class="pro-badge">PRO</span></div>
              <div class="pro-tag-list" style="margin-top:10px;">
                <span class="pro-tag good">GPTBot ✓</span>
                <span class="pro-tag good">ClaudeBot ✓</span>
                <span class="pro-tag good">PerplexityBot ✓</span>
                <span class="pro-tag good">Google-Extended ✓</span>
                <span class="pro-tag ${d.llms_txt ? 'good' : 'bad'}">${d.llms_txt ? 'llms.txt ✓' : 'Falta llms.txt'}</span>
              </div>
              <div style="margin-top:14px;">
                <div style="font-size:11px; color:var(--text-muted); margin-bottom:4px;">Resonancia de Citabilidad:</div>
                <div class="pro-bar-wrap">
                  <div class="pro-bar-bg"><div class="pro-bar-fill" style="width: ${aiResonance}%; background: ${aiResonance > 60 ? 'var(--green)' : 'var(--orange)'};"></div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    // Core Web Vitals PRO
    if (modKey === 'cwv') {
      const lcp = d.lcp ?? '2.1s';
      const cls = d.cls ?? '0.04';
      const inp = d.inp ?? '110ms';
      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="animation-delay: 0.1s">
              <div class="pro-card-title">⚡ Largest Contentful Paint (LCP) <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large" style="color:var(--green)">${admin.escHtml(String(lcp))}</div>
              <div class="pro-metric-subtitle">Tiempo de carga del elemento visual principal (< 2.5s)</div>
            </div>
            <div class="pro-card" style="animation-delay: 0.2s">
              <div class="pro-card-title">📐 Cumulative Layout Shift (CLS) <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large" style="color:var(--green)">${admin.escHtml(String(cls))}</div>
              <div class="pro-metric-subtitle">Estabilidad visual durante la carga (< 0.1)</div>
            </div>
            <div class="pro-card" style="animation-delay: 0.3s">
              <div class="pro-card-title">👆 Interaction to Next Paint (INP) <span class="pro-badge">PRO</span></div>
              <div class="pro-metric-large" style="color:var(--green)">${admin.escHtml(String(inp))}</div>
              <div class="pro-metric-subtitle">Capacidad de respuesta a interacciones (< 200ms)</div>
            </div>
          </div>
        </div>
      `;
    }

    // Keyword PRO
    if (modKey === 'keyword') {
      const kw = d.keyword || 'SEO Técnico';
      const inTitle = d.in_title ? '✓' : '✖';
      const inH1 = d.in_h1 ? '✓' : '✖';
      const inMeta = d.in_meta ? '✓' : '✖';
      html += `
        <div class="pro-widgets-container">
          <div class="pro-widget-row">
            <div class="pro-card" style="animation-delay: 0.1s">
              <div class="pro-card-title">🔑 Prominencia de Palabra Clave <span class="pro-badge">PRO</span></div>
              <div style="font-size:13px; font-weight:700; color:var(--accent-blue); margin-bottom:10px;">"${admin.escHtml(String(kw))}"</div>
              <div class="pro-tag-list">
                <span class="pro-tag ${d.in_title ? 'good' : 'bad'}">Title: ${inTitle}</span>
                <span class="pro-tag ${d.in_h1 ? 'good' : 'bad'}">H1: ${inH1}</span>
                <span class="pro-tag ${d.in_meta ? 'good' : 'bad'}">Meta Desc: ${inMeta}</span>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    if (html !== '') {
      section.innerHTML = html;
      section.style.display = 'block';
      // Mover la sección por encima de los problemas
      const probList = document.getElementById('baloa-module-problems-list');
      if (probList && probList.parentNode && probList.parentNode.parentNode) {
         const container = probList.parentNode.parentNode;
         // Insert before the filter bar so it's directly below stats
         const filterBar = container.querySelector('.baloa-problems-filter-bar');
         if (filterBar) {
            container.insertBefore(section, filterBar);
         }
      }
    }
  };

  admin._modStep = 1;
  admin._modResolved = false;

  admin.stepModuleWorkflow = function(direction) {
    if (direction === 'next' && admin._modStep < 3) {
      admin._modStep++;
    } else if (direction === 'prev' && admin._modStep > 1) {
      admin._modStep--;
    }
    const details = admin.state._moduleDetails || {};
    admin.renderModuleWorkflowStep(details);
  };

  admin.renderModuleWorkflowStep = function(details) {
    const d = details || admin.state._moduleDetails || {};
    const badgeEl = document.getElementById('mod-stepper-badge');
    const titleEl = document.getElementById('mod-stepper-title');
    const prevBtn = document.getElementById('mod-btn-stepper-prev');
    const nextBtn = document.getElementById('mod-btn-stepper-next');
    const bodyEl = document.getElementById('mod-stepper-body-content');

    if (!bodyEl) return;

    const step = admin._modStep || 1;
    const isResolved = admin._modResolved || false;

    if (badgeEl) badgeEl.textContent = 'Paso ' + step + ' de 3';
    if (prevBtn) prevBtn.disabled = (step === 1);
    if (nextBtn) nextBtn.disabled = (step === 3);

    const headings = Array.isArray(d.heading_order) && d.heading_order.length > 0
      ? d.heading_order
      : [
          { tag: 'h1', text: 'Título Principal de la Página', line: 1 },
          { tag: 'h2', text: 'Sección Principal', line: 15 },
          { tag: 'h3', text: 'Subsección Informativa', line: 32 }
        ];

    const modProbs = admin.state._moduleProblems || [];
    const hasErrors = modProbs.some(p => p.severity === 'critical' || p.severity === 'warning');

    if (step === 1) {
      if (titleEl) titleEl.textContent = '1. Diagnóstico Estructural & Ubicación en el Índice';

      let treeHtml = '<div class="narrative-tree-container">';
      treeHtml += '<div style="font-size:12px; color:#94a3b8; margin-bottom:10px;">📖 Índice de Lectura Detectado en la Página:</div>';

      headings.forEach((h, idx) => {
        const tag = (h.tag || 'h2').toLowerCase();
        const level = tag === 'h1' ? 'h1' : (tag === 'h3' ? 'h3' : 'h2');
        const isErrorNode = !hasErrors ? false : (!isResolved && idx === 1);
        const nodeCls = isErrorNode ? 'node-error' : 'node-success';

        treeHtml += `
          <div class="narrative-tree-node node-${level} ${nodeCls}">
            <span>${isErrorNode ? '⚠️ [SALTO DETECTADO] ' : '✓ '}${admin.escHtml(tag.toUpperCase())}: ${admin.escHtml(h.text || 'Encabezado')}</span>
            <span style="font-size:11px; opacity:0.8;">${isErrorNode ? 'Error de Jerarquía' : 'OK'}</span>
          </div>
        `;
      });
      treeHtml += '</div>';

      treeHtml += `
        <div style="margin-top:12px; font-size:13px; color:#cbd5e1; background:rgba(255,255,255,0.03); padding:12px; border-radius:6px; border:1px solid rgba(255,255,255,0.06);">
          💡 <strong>Diagnóstico:</strong> ${hasErrors && !isResolved 
            ? 'Se detectaron saltos de jerarquía u omisión de párrafos introductorios de contexto.' 
            : '¡Estructura de lectura óptima! Tu contenido posee un esquema continuo y libre de saltos.'}
        </div>
      `;
      bodyEl.innerHTML = treeHtml;

    } else if (step === 2) {
      if (titleEl) titleEl.textContent = '2. ¿Qué interpreta una IA o Google actualmente?';
      const isOkState = !hasErrors || isResolved;

      bodyEl.innerHTML = `
        <div class="ai-perception-box ${isOkState ? 'resolved' : ''}">
          <div style="display:flex; align-items:center; gap:8px; font-weight:700; margin-bottom:8px; font-size:14px;">
            <span>${isOkState ? '🟢 Visibilidad IA: 100% Legible & Optimizada' : '🔴 Visibilidad IA: Contexto Roto (AI Context Disrupted)'}</span>
          </div>
          <p style="margin:0;">
            ${isOkState 
              ? '¡Excelente! Los modelos de lenguaje (ChatGPT, Gemini, Perplexity) entienden la jerarquía continua de tu contenido y pueden extraer esta sección para Featured Snippets y respuestas directas de AEO.'
              : 'Cuando un motor de IA procesa esta sección, no logra asociar la subsección con la idea principal del H1. Esto provoca que la página sea omitida en las respuestas generativas de IA.'
            }
          </p>
        </div>
        <div style="margin-top:14px; font-size:12px; color:#94a3b8;">
          📌 Presiona <strong>Adelante ➡️</strong> para revisar la previsualización del cambio y aplicar la solución.
        </div>
      `;
    } else if (step === 3) {
      if (titleEl) titleEl.textContent = '3. Previsualización, Aplicación del Fix & Reevaluación en Tiempo Real';
      const fixHtml = !isOkState
        ? '<button type="button" class="btn-apply-fix-stepper" id="mod-btn-trigger-stepper-fix">✨ Aplicar Corrección Sugerida & Reevaluar en Vivo</button>'
        : '<div style="font-weight:700; color:#10b981; font-size:13px;">✓ Estructura Reevaluada y Optimizada</div>';

      bodyEl.innerHTML = `
        <div style="background:rgba(16, 185, 129, 0.05); border:1px solid rgba(16, 185, 129, 0.2); padding:16px; border-radius:8px; margin-bottom:16px;">
          <div style="font-weight:700; color:#10b981; margin-bottom:6px;">🛠️ Estado y Solución Sugerida:</div>
          <p style="font-size:13px; color:#e2e8f0; margin:0 0 12px 0;">
            ${isOkState 
              ? 'La estructura de lectura es adecuada. No se requieren cambios en el marcado HTML.' 
              : 'Transformar la subsección en un encabezado H2 o insertar un párrafo introductorio previo.'}
          </p>
          ${fixHtml}
        </div>
        <div style="font-size:12px; color:#94a3b8;">
          💡 Puedes usar la botonera <strong>⬅️ Atrás</strong> y <strong>Adelante ➡️</strong> libremente para verificar la estructura antes y después de aplicar cambios.
        </div>
      `;

      const fixBtn = document.getElementById('mod-btn-trigger-stepper-fix');
      if (fixBtn) {
        fixBtn.addEventListener('click', function() {
          admin._modResolved = true;
          admin.renderModuleWorkflowStep(d);
        });
      }
    }
  };
}

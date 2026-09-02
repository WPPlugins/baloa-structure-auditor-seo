/* global BALOA, Alpine */

// Define global namespace
window.BALOA_Admin = window.BALOA_Admin || {};
const admin = window.BALOA_Admin;

const DONUT_R        = 45;
const DONUT_CIRC     = 2 * Math.PI * DONUT_R;
const RADAR_AXES     = [
  { key: 'html',       x: 100, y: 20 },
  { key: 'llms',       x: 164, y: 57 },
  { key: 'aeo',        x: 164, y: 143 },
  { key: 'schema',     x: 100, y: 180 },
  { key: 'cwv',        x: 36,  y: 143 },
  { key: 'eeat',       x: 36,  y: 57 },
];
const MODULE_KEYS    = [ 'html', 'keyword', 'eeat', 'schema', 'readability', 'metatags', 'llms', 'aeo', 'cwv', 'links', 'images', 'geo' ];
const moduleNames = {
  'html': 'SEO Estructural',
  'keyword': 'Palabra Clave',
  'eeat': 'EEAT',
  'schema': 'Schema',
  'readability': 'Legibilidad',
  'metatags': 'Metatags',
  'llms': 'GEO / LLMs',
  'geo': 'GEO / LLMs',
  'aeo': 'AEO / Contenido',
  'cwv': 'Core Web Vitals',
  'links': 'Enlaces',
  'images': 'Imágenes'
};

// Initialize shared constants
admin.DONUT_CIRC = DONUT_CIRC;
admin.RADAR_AXES = RADAR_AXES;
admin.MODULE_KEYS = MODULE_KEYS;
admin.moduleNames = moduleNames;

// Base Helper Utilities
admin.escHtml = function (str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
};

admin.escAttr = function (str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
};

admin.hexToRgba = function (hex, alpha) {
  const h = hex.replace('#', '');
  const full = h.length === 3 ? h.split('').map(function (c) { return c + c; }).join('') : h;
  const n = parseInt(full, 16);
  const r = (n >> 16) & 255;
  const g = (n >> 8) & 255;
  const b = n & 255;
  return 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
};

admin.scoreTier = function (score) {
  const s = Number(score);
  if ( Number.isNaN(s) ) {
    return { label: '', tier: '', color: '#8892a4' };
  }
  if ( s >= 80 ) return { label: 'Excelente', tier: 'tier-good', color: '#22c55e' };
  if ( s >= 60 ) return { label: 'Bueno', tier: 'tier-mid', color: '#f59e0b' };
  if ( s >= 40 ) return { label: 'Mejorable', tier: 'tier-low', color: '#f59e0b' };
  return { label: 'Crítico', tier: 'tier-bad', color: '#ef4444' };
};

admin.badgeClass = function (score) {
  const s = Number(score);
  if ( Number.isNaN(s) ) return 'badge-orange';
  if ( s >= 80 ) return 'badge-green';
  if ( s >= 60 ) return 'badge-orange';
  return 'badge-red';
};

admin.moduleScore = function (mod) {
  if ( ! mod || mod.skipped || mod.error ) return null;
  if ( typeof mod.score === 'number' ) return mod.score;
  return null;
};

admin.getHeuristics = function (check, modKey, severity) {
  let t = severity === 'critical' ? 10 : (severity === 'warning' ? 5 : 2);
  let seoImpact = 'Medio';
  let aiImpact = 'Media';
  
  if (modKey === 'html' || modKey === 'cwv') {
    seoImpact = severity === 'critical' ? 'Alto' : 'Medio';
    aiImpact = 'Baja';
  } else if (modKey === 'llms' || modKey === 'aeo' || modKey === 'schema') {
    seoImpact = 'Medio';
    aiImpact = severity === 'critical' ? 'Alta' : 'Media';
  } else {
    seoImpact = 'Bajo';
    aiImpact = 'Baja';
  }
  
  return { tiempo_min: t, seo_impact: seoImpact, ai_impact: aiImpact };
};

// Listen for Alpine Initialization
document.addEventListener('alpine:init', () => {
  // Bind state to Alpine.reactive for automatic UI updates
  admin.state = Alpine.reactive({
    lastDashboardResult: null,
    globalProblems: [],
    globalCorrectos: [],
    activeModule: 'resumen',
    activeSeverity: 'all',
    activeSearch: '',
    wpActiveTab: 'posts',
    wpPosts: [],
    wpPages: [],
    currentScanScope: 'single',
    sitemapState: {
      sitemap_url: '',
      urls: []
    },
    lastAIRecommendations: null,
    wpIsLocal: false
  });

  // Main Dashboard Alpine Component
  Alpine.data('baloaDashboard', () => ({
    state: admin.state,
    donutCirc: 251.327, // 2 * Math.PI * 40
    exportOpen: false,
    scopeOpen: false,

    init() {
      this.restoreLastAnalysis();
      this.initThemeSystem();
    },

    setModule(mod) {
      if ( mod === 'sitemap' || mod === 'competitors' ) {
        this.state.activeModule = mod;
        return;
      }
      if ( mod === 'resumen' ) {
        this.state.activeModule = mod;
        if (typeof admin.applyProblemsFilters === 'function') admin.applyProblemsFilters();
        return;
      }
      if ( mod === 'recommendations' ) {
        this.state.activeModule = mod;
        if (typeof admin.loadAIRecommendations === 'function') admin.loadAIRecommendations();
        return;
      }
      if ( mod === 'entities' ) {
        this.state.activeModule = mod;
        return;
      }
      if ( ! this.state.lastDashboardResult ) return;
      this.state.activeModule = mod;
      if (typeof admin.renderModuleView === 'function') admin.renderModuleView(mod);
    },

    moduleScore(key) {
      if (!this.state.lastDashboardResult) return null;
      if (key === 'llms') {
        return admin.calculateCombinedAiScore(this.state.lastDashboardResult);
      }
      return admin.moduleScore(this.state.lastDashboardResult[key]);
    },

    moduleScoreText(key) {
      const score = this.moduleScore(key);
      return score === null ? '—' : score;
    },

    badgeClass(score) {
      if (score === null) return 'badge-orange';
      return admin.badgeClass(score);
    },

    initThemeSystem() {
      const currentTheme = localStorage.getItem('baloa_structure_auditor_seo_theme') || 'dark';
      const root = document.querySelector('.seoi-dashboard-root');
      if (root) {
        root.setAttribute('data-theme', currentTheme);
      }
      const select = document.querySelector('select[name="baloa_structure_auditor_seo_options[ui_theme]"]');
      if (select) {
        select.value = currentTheme;
        select.addEventListener('change', (e) => {
          const theme = e.target.value;
          if (root) root.setAttribute('data-theme', theme);
          localStorage.setItem('baloa_structure_auditor_seo_theme', theme);
        });
      }
    },

    restoreLastAnalysis() {
      try {
        const lastUrl = localStorage.getItem('baloa_structure_auditor_seo_last_url');
        const lastResultStr = localStorage.getItem('baloa_structure_auditor_seo_last_result');
        const input = document.getElementById('baloa-url-input');
        if (lastUrl && input) {
          input.value = lastUrl;
        }
        if (lastResultStr && typeof admin.renderDashboardResults === 'function') {
          const lastResult = JSON.parse(lastResultStr);
          if (lastResult) {
            admin.renderDashboardResults(lastResult);
            const statusText = document.getElementById('baloa-last-analyzed');
            if (statusText) statusText.textContent = 'Cargado desde el último análisis';
            const expBtn = document.getElementById('baloa-export-btn');
            if (expBtn) expBtn.removeAttribute('disabled');
          }
        }
      } catch (e) {
        console.error('[BALOA] Error al restaurar el último análisis:', e);
      }
    },

    setScope(scope, icon, label) {
      this.state.currentScanScope = scope;
      this.scopeOpen = false;
      const input = document.getElementById('baloa-url-input');
      const banner = document.getElementById('baloa-batch-warning-banner');
      
      if (scope !== 'single') {
        if (banner) banner.style.display = 'block';
        if (input && !input.value.trim()) {
          if (scope === 'sitemap') {
            input.value = BALOA.home_url ? BALOA.home_url.replace(/\/$/, '') + '/wp-sitemap.xml' : '';
          } else {
            input.value = BALOA.home_url || '';
          }
        }
      } else {
        if (banner) banner.style.display = 'none';
      }
    },

    triggerAnalysis() {
      const input = document.getElementById('baloa-url-input');
      const url = input ? input.value.trim() : '';
      if ( ! url && this.state.currentScanScope !== 'posts' && this.state.currentScanScope !== 'pages' ) return;

      const btn = document.getElementById('baloa-analyze-btn-dash');
      const lastText = document.getElementById('baloa-last-analyzed');

      if (this.state.currentScanScope === 'single') {
        if (btn) { btn.disabled = true; btn.textContent = '⏳'; }
        if (lastText) lastText.textContent = 'Analizando...';
        if (typeof admin.showMainUIAnalysisLoading === 'function') admin.showMainUIAnalysisLoading();

        fetch(BALOA.ajax_url, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            action: 'baloa_structure_auditor_seo_analyze',
            nonce: BALOA.nonce,
            url: url,
            keyword: ''
          })
        })
        .then(res => res.json())
        .then(res => {
          if ( ! res.success ) {
            if (typeof admin.showDashboardError === 'function') admin.showDashboardError(res.data?.message ?? 'Error desconocido');
            return;
          }
          if (typeof admin.renderDashboardResults === 'function') admin.renderDashboardResults(res.data);
          try {
            localStorage.setItem('baloa_structure_auditor_seo_last_result', JSON.stringify(res.data));
            localStorage.setItem('baloa_structure_auditor_seo_last_url', url);
            const cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(url);
            localStorage.removeItem(cacheKey);
          } catch(e) {
            console.error('[BALOA] Error al guardar en localStorage:', e);
          }
        })
        .catch(() => {
          if (typeof admin.showDashboardError === 'function') admin.showDashboardError('Error de conexión.');
        })
        .finally(() => {
          if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
          const expBtn = document.getElementById('baloa-export-btn');
          if (expBtn) expBtn.removeAttribute('disabled');
        });
        return;
      }

      // Batch scopes
      if (btn) { btn.disabled = true; btn.textContent = '⏳'; }
      if (lastText) lastText.textContent = 'Descubriendo recursos...';

      this.setModule('sitemap');

      const sitemapInput = document.getElementById('baloa-sitemap-url-input');
      if (this.state.currentScanScope === 'sitemap' && sitemapInput) {
        sitemapInput.value = url;
      }

      const scanStatus = document.getElementById('baloa-sitemap-scan-status');
      if (scanStatus) {
        scanStatus.textContent = '⏳ Descubriendo páginas de la opción seleccionada...';
        scanStatus.style.display = 'block';
      }

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_discover_resources',
          nonce: BALOA.nonce,
          scope: this.state.currentScanScope,
          url: url
        })
      })
      .then(res => res.json())
      .then(res => {
        if (res.success && res.data && Array.isArray(res.data.urls)) {
          this.state.sitemapState.sitemap_url = (this.state.currentScanScope === 'sitemap') ? url : BALOA.home_url;
          this.state.sitemapState.urls = res.data.urls.map(item => ({
            url: item.url,
            lastmod: item.lastmod || '—',
            score: null,
            issues: null
          }));
          
          if (typeof admin.saveSitemapState === 'function') admin.saveSitemapState();
          if (typeof admin.renderSitemapTable === 'function') admin.renderSitemapTable();

          if (scanStatus) {
            scanStatus.textContent = '✓ Páginas descubiertas con éxito.';
            setTimeout(() => { scanStatus.style.display = 'none'; }, 3000);
          }

          setTimeout(() => {
            const selectedIndices = this.state.sitemapState.urls.map((_, i) => i);
            if (selectedIndices.length > 0 && typeof admin.analyzeUrlsInBatch === 'function') {
              admin.analyzeUrlsInBatch(selectedIndices, '');
            }
          }, 1500);
        } else {
          if (scanStatus) scanStatus.innerHTML = '<span style="color:var(--red)">✗ ' + admin.escHtml(res.data?.message || 'No se pudieron descubrir recursos.') + '</span>';
        }
      })
      .catch(() => {
        if (scanStatus) scanStatus.innerHTML = '<span style="color:var(--red)">✗ Error de conexión al descubrir recursos.</span>';
      })
      .finally(() => {
        if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
        this.setScope('single', '📄', 'Esta página');
      });
    },

    triggerExport(format) {
      const input = document.getElementById('baloa-url-input');
      const url = input ? input.value.trim() : '';
      if (!url) return;

      this.exportOpen = false;

      const expBtn = document.getElementById('baloa-export-btn');
      const btnSpan = expBtn ? expBtn.querySelector('span') : null;
      const originalText = btnSpan ? btnSpan.textContent : 'Exportar';

      if (expBtn) expBtn.disabled = true;
      if (btnSpan) btnSpan.textContent = '⏳...';

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_export_report',
          nonce: BALOA.nonce,
          url: url,
          format: format
        })
      })
      .then(res => res.json())
      .then(res => {
        if ( res.success && res.data?.html ) {
          const w = window.open('', '_blank');
          if ( w ) {
            w.document.write(res.data.html);
            w.document.close();
          } else {
            alert('Por favor, permite las ventanas emergentes (popups) para poder ver e imprimir tu reporte.');
          }
        } else {
          alert('Error al exportar reporte: ' + (res.data?.message || 'Desconocido'));
        }
      })
      .catch(() => {
        alert('Error de conexión al exportar el reporte.');
      })
      .finally(() => {
        if (expBtn) expBtn.disabled = false;
        if (btnSpan) btnSpan.textContent = originalText;
      });
    },

    triggerActionPlan(e) {
      const btn = e.target;
      if (!this.state.globalProblems || this.state.globalProblems.length === 0) {
        alert('Primero debes analizar una URL para ver los problemas.');
        return;
      }

      btn.disabled = true;
      const originalText = btn.textContent;
      btn.textContent = 'Generando...';
      
      const filteredProblems = this.state.globalProblems.filter(p => p.severity === 'critical' || p.severity === 'warning');
      const input = document.getElementById('baloa-url-input');
      const analyzedUrl = (input ? input.value.trim() : '') || BALOA.post_url || '';

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_generate_action_plan',
          nonce: BALOA.nonce,
          url: analyzedUrl,
          problems: JSON.stringify(filteredProblems)
        })
      })
      .then(res => res.json())
      .then(res => {
        if (res.success && res.data?.html) {
          const w = window.open('', '_blank');
          if (w) {
            w.document.write(res.data.html);
            w.document.close();
          } else {
            alert('Por favor, permite las ventanas emergentes (popups) para ver el informe.');
          }
        } else {
          alert('Error al generar el plan: ' + (res.data?.message || 'Desconocido'));
        }
      })
      .catch(() => {
        alert('Error de conexión al generar el plan de acción.');
      })
      .finally(() => {
        btn.disabled = false;
        btn.textContent = originalText;
      });
    }
  }));
});

// Metabox support (Standalone page hook helper in Vanilla JS)
document.addEventListener('DOMContentLoaded', () => {
  const metaBtn = document.getElementById('baloa-analyze-btn');
  if (metaBtn) {
    metaBtn.addEventListener('click', (e) => {
      e.preventDefault();
      const keywordInput = document.getElementById('baloa-keyword-input');
      const keyword = keywordInput ? keywordInput.value.trim() : '';
      const url = BALOA.post_url || '';

      if ( ! url ) return;

      metaBtn.disabled = true;
      const originalText = metaBtn.textContent;
      metaBtn.textContent = 'Analizando...';

      const resultBox = document.getElementById('baloa-metabox-result');

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_analyze',
          nonce: BALOA.nonce,
          url: url,
          keyword: keyword,
          post_id: BALOA.post_id || 0
        })
      })
      .then(res => res.json())
      .then(res => {
        if (res.success) {
          const score = res.data.global_score ?? '—';
          if (resultBox) {
            resultBox.innerHTML = '<p style="color:#22c55e">✓ Análisis completado. Score: ' + admin.escHtml(String(score)) + '</p>';
            resultBox.style.display = 'block';
          }
        } else {
          if (resultBox) {
            resultBox.innerHTML = '<p style="color:#ef4444">✗ ' + admin.escHtml(res.data?.message ?? 'Error') + '</p>';
            resultBox.style.display = 'block';
          }
        }
      })
      .catch(() => {
        if (resultBox) {
          resultBox.innerHTML = '<p style="color:#ef4444">✗ Error de conexión.</p>';
          resultBox.style.display = 'block';
        }
      })
      .finally(() => {
        metaBtn.disabled = false;
        metaBtn.textContent = originalText;
      });
    });
  }

  // Handle enter key press on URL input
  const urlInput = document.getElementById('baloa-url-input');
  if (urlInput) {
    urlInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        const btn = document.getElementById('baloa-analyze-btn-dash');
        if (btn) btn.click();
      }
    });
  }

  // Initialize solution modal structure if not present
  if (!document.getElementById('baloa-modal-overlay')) {
    const overlay = document.createElement('div');
    overlay.id = 'baloa-modal-overlay';
    overlay.className = 'baloa-modal-overlay';
    overlay.style.display = 'none';
    overlay.innerHTML =
      '<div class="baloa-modal">' +
        '<div class="baloa-modal-header">' +
          '<h3 id="baloa-modal-title">Título</h3>' +
          '<button type="button" id="baloa-modal-close">&times;</button>' +
        '</div>' +
        '<div id="baloa-modal-body" class="baloa-modal-body"></div>' +
        '<div class="baloa-modal-footer">' +
          '<button type="button" id="baloa-modal-action-btn" class="btn-autofix" style="display:none;">Aplicar</button>' +
          '<a id="baloa-modal-glossary-link" href="#" target="_blank" class="btn-glossary-link" style="display:none;text-decoration:none;">Ver en Glosario 📖</a>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);

    document.getElementById('baloa-modal-close').addEventListener('click', () => {
      overlay.style.display = 'none';
    });

    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.style.display = 'none';
    });
  }
});

// Bind solution modal click event
document.addEventListener('click', (e) => {
  const btnSol = e.target.closest('.btn-sol');
  if (btnSol) {
    const id = btnSol.getAttribute('data-id');
    const module = btnSol.getAttribute('data-module');
    const desc = btnSol.getAttribute('data-desc');

    const title = document.getElementById('baloa-modal-title');
    if (title) title.textContent = 'Solución Sugerida';
    const body = document.getElementById('baloa-modal-body');
    if (body) body.innerHTML = '<div style="text-align:center;">Cargando solución...</div>';
    const actionBtn = document.getElementById('baloa-modal-action-btn');
    if (actionBtn) actionBtn.style.display = 'none';
    const glossaryLink = document.getElementById('baloa-modal-glossary-link');
    if (glossaryLink) { glossaryLink.style.display = 'none'; glossaryLink.href = '#'; }

    const overlay = document.getElementById('baloa-modal-overlay');
    if (overlay) overlay.style.display = 'flex';

    fetch(BALOA.ajax_url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action: 'baloa_structure_auditor_seo_get_solution',
        nonce: BALOA.nonce,
        check_id: id,
        module: module,
        desc: desc,
        url: (document.getElementById('baloa-url-input') && document.getElementById('baloa-url-input').value) || (window.BALOA && BALOA.post_url) || ''
      })
    })
    .then(res => res.json())
    .then(res => {
      if (res.success && body) {
        body.innerHTML = res.data.solution_html;
        body.querySelectorAll('.baloa-solution-code').forEach(function(pre) {
          if (pre.querySelector('.baloa-solution-copy-btn')) return;
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'baloa-solution-copy-btn';
          btn.textContent = 'Copiar';
          btn.addEventListener('click', function() {
            const code = pre.querySelector('code') || pre;
            navigator.clipboard.writeText(code.textContent).then(function() {
              btn.textContent = 'Copiado!';
              setTimeout(function() { btn.textContent = 'Copiar'; }, 1800);
            });
          });
          pre.style.position = 'relative';
          pre.appendChild(btn);
        });
      } else if (body) {
        body.innerHTML = '<p style="color:red;">Error: ' + (res.data?.message || 'Error desconocido') + '</p>';
      }
    })
    .catch(function(err) {
      if (body) {
        body.innerHTML = '<p style="color:var(--red);">Error de conexión al cargar la solución. Verifica tu conexión a internet y vuelve a intentarlo.</p>';
      }
      console.error('[BALOA] Solution fetch failed:', err);
    });
  }
});

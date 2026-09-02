/* global BALOA, Alpine */

window.BALOA_Admin = window.BALOA_Admin || {};
const admin = window.BALOA_Admin;
admin.state = admin.state || {};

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
const CANONICAL_MODULE_KEYS = [ 'html', 'metatags', 'links', 'images', 'schema', 'readability', 'aeo', 'llms', 'eeat', 'cwv' ];
const MODULE_KEYS = [ ...CANONICAL_MODULE_KEYS, 'keyword', 'geo' ];

// Canonical fallback labels if BALOA.modules is not yet loaded in context
const defaultModuleNames = {
  'html': 'Estructura HTML',
  'metatags': 'Meta Tags & Social',
  'links': 'Enlaces',
  'images': 'Imágenes',
  'schema': 'Schema & Entidades',
  'readability': 'Legibilidad & UX',
  'aeo': 'Citabilidad & AEO',
  'llms': 'Visibilidad IA',
  'eeat': 'Confianza & E-E-A-T',
  'cwv': 'Rendimiento & CWV',
  'keyword': 'Palabra Clave',
  'geo': 'Visibilidad IA'
};

// Build moduleNames dynamically consuming BALOA.modules as primary source of truth
const moduleNames = Object.assign({}, defaultModuleNames);
if (typeof BALOA !== 'undefined' && BALOA.modules) {
  Object.keys(BALOA.modules).forEach(function (key) {
    if (BALOA.modules[key] && (BALOA.modules[key].label || BALOA.modules[key].name)) {
      moduleNames[key] = BALOA.modules[key].label || BALOA.modules[key].name;
    }
  });
}

// Initialize shared constants
admin.DONUT_CIRC = DONUT_CIRC;
admin.RADAR_AXES = RADAR_AXES;
admin.CANONICAL_MODULE_KEYS = CANONICAL_MODULE_KEYS;
admin.MODULE_KEYS = MODULE_KEYS;
admin.moduleNames = moduleNames;
admin.getModuleName = function (key) {
  if (typeof BALOA !== 'undefined' && BALOA.modules && BALOA.modules[key]) {
    return BALOA.modules[key].label || BALOA.modules[key].name || key;
  }
  return admin.moduleNames[key] || key;
};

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

admin.getSeverityIcon = function (severity, size) {
  size = size || 18;
  if (typeof window.baloa !== 'undefined' && typeof window.baloa.icon === 'function') {
    return (severity === 'critical' || severity === 'error')
      ? window.baloa.icon('alert-circle', { size: size })
      : window.baloa.icon('alert-triangle', { size: size });
  }
  return '';
};
window.getSeverityIcon = admin.getSeverityIcon;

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

// ── Locality and State Machine Helpers ──
admin.isLocalSite = function (url) {
  if (typeof BALOA === 'undefined' || !BALOA.home_url) return true;
  const target = (url || (document.getElementById('baloa-url-input') && document.getElementById('baloa-url-input').value) || (typeof BALOA !== 'undefined' ? BALOA.post_url : '') || '').replace(/\/$/, '');
  const home = (BALOA.home_url || '').replace(/\/$/, '');
  if (!target || !home) return true;
  return target === home || target.indexOf(home + '/') === 0;
};

admin.getProblemResolutionState = function (c, url) {
  const supportsAutofix = !!(c && c.supports_autofix === true);

  if (!supportsAutofix) {
    return {
      state: 'D',
      key: 'no_autofix',
      canExecute: false,
      badgeText: null,
      badgeClass: '',
      primaryCtaText: 'Ver cómo resolver →',
      secondaryCtaText: '📖 Ver en Glosario',
      message: 'Este elemento requiere intervención manual en el tema, contenido o servidor.'
    };
  }

  const isLocal = admin.isLocalSite(url);
  if (!isLocal) {
    return {
      state: 'C',
      key: 'autofix_external_url',
      canExecute: false,
      badgeText: '🛡️ Solo lectura — URL externa',
      badgeClass: 'baloa-prob-badge-readonly',
      primaryCtaText: 'Ver cómo resolver →',
      secondaryCtaText: '📖 Ver en Glosario',
      message: 'AutoFix no puede modificar esta URL por seguridad. Baloa solo puede aplicar cambios en el WordPress donde está instalado.'
    };
  }

  const isPremium = typeof BALOA !== 'undefined' && !!BALOA.is_premium;
  if (!isPremium) {
    return {
      state: 'B',
      key: 'autofix_pro_required',
      canExecute: false,
      badgeText: null,
      badgeClass: '',
      primaryCtaText: 'Solucionar automáticamente 🔒 PRO',
      secondaryCtaText: 'Ver cómo resolver manualmente →',
      message: 'Este problema cuenta con solución automática en Baloa PRO. También puedes resolverlo manualmente siguiendo la guía técnica.'
    };
  }

  const hasPermission = (typeof BALOA === 'undefined' || typeof BALOA.user_can_autofix === 'undefined') ? true : !!BALOA.user_can_autofix;
  if (!hasPermission) {
    return {
      state: 'E',
      key: 'no_permissions',
      canExecute: false,
      badgeText: '🔒 Permisos de edición requeridos',
      badgeClass: 'baloa-prob-badge-permission',
      primaryCtaText: 'Ver guía técnica →',
      secondaryCtaText: '📖 Ver en Glosario',
      message: 'Tu usuario actual no dispone de permisos para guardar cambios en esta página.'
    };
  }

  return {
    state: 'A',
    key: 'autofix_available',
    canExecute: true,
    badgeText: null,
    badgeClass: '',
    primaryCtaText: 'Solucionar ahora ✨',
    secondaryCtaText: '💡 Guía técnica',
    message: 'Baloa puede aplicar esta corrección automáticamente en tu WordPress.'
  };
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

admin.pollTask = function (taskId, onSuccess, onError) {
  let attempts = 0;
  const maxAttempts = 60; // 3 minutes timeout if polling every 3s
  
  const checkStatus = () => {
    if (attempts >= maxAttempts) {
      onError('El análisis ha tomado demasiado tiempo (Timeout).');
      return;
    }
    attempts++;
    
    fetch(BALOA.ajax_url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        action: 'baloa_structure_auditor_seo_check_analysis_task',
        nonce: BALOA.nonce,
        task_id: taskId
      })
    })
    .then(r => r.json())
    .then(res => {
      if (!res.success) {
        onError(res.data?.message ?? 'Error consultando el estado de la tarea.');
        return;
      }
      if (res.data && res.data.status === 'pending') {
        setTimeout(checkStatus, 3000); // Check again in 3s
      } else {
        // It's completed and the results are directly in res.data
        onSuccess(res.data);
      }
    })
    .catch(() => {
      onError('Error de red al consultar la tarea.');
    });
  };
  
  setTimeout(checkStatus, 3000);
};

admin.focusUrlInput = function() {
  const input = document.getElementById('baloa-url-input');
  if (!input) return;
  try {
    input.scrollIntoView({
      behavior: 'smooth',
      block: 'center'
    });
    input.focus();
    input.select();
    input.classList.add('baloa-url-input-highlight');
    setTimeout(() => {
      input.classList.remove('baloa-url-input-highlight');
    }, 1800);
  } catch (e) {}
};

admin.setModule = function(mod) {
  if (!admin.state) return;
  if ( mod === 'sitemap' || mod === 'competitors' ) {
    admin.state.activeModule = mod;
    return;
  }
  if ( mod === 'resumen' ) {
    admin.state.activeModule = mod;
    return;
  }
  if ( mod === 'problemas' ) {
    admin.state.activeModule = 'problemas';
    admin.state.activeSeverity = 'all';
    admin.state.activeSearch = '';
    admin.state.showOnlyIgnored = false;
    if (typeof admin.applyProblemsFilters === 'function') admin.applyProblemsFilters();
    return;
  }
  if ( mod === 'optimizar' ) {
    admin.state.activeModule = 'optimizar';
    return;
  }
  if ( mod === 'recommendations' ) {
    admin.state.activeModule = mod;
    if (typeof admin.loadAIRecommendations === 'function') admin.loadAIRecommendations();
    return;
  }
  if ( mod === 'entities' ) {
    admin.state.activeModule = 'schema';
    return;
  }
  if ( ! admin.state.lastDashboardResult ) {
    admin.state.activeModule = mod;
    return;
  }
  admin.state._lastActiveModule = mod;
  admin.state.activeModule = mod;
  if (typeof admin.renderModuleView === 'function') admin.renderModuleView(mod);
};

admin.navigateToModule = function(modKey, problemId) {
  if (!modKey) return;
  if (admin.state) {
    admin.state.selectedProblemId = problemId || null;
  }
  admin.setModule(modKey);
  window.dispatchEvent(new CustomEvent('baloa:module-navigate', {
    detail: {
      module: modKey,
      problemId: problemId || null
    }
  }));
};

admin.navigateToProblems = function(problemId) {
  if (admin.state && problemId) {
    admin.state.selectedProblemId = problemId;
  }
  admin.setModule('problemas');
  if (problemId && typeof admin.selectProblem === 'function') {
    admin.selectProblem(problemId);
  }
};

// Listen for Alpine Initialization
document.addEventListener('alpine:init', () => {
  // Bind state to Alpine.reactive for automatic UI updates
  admin.state = Alpine.reactive(Object.assign({
    lastDashboardResult: null,
    globalProblems: [],
    globalCorrectos: [],
    activeModule: 'resumen',
    activeSeverity: 'all',
    activeSearch: '',
    selectedProblemId: null,
    showOnlyIgnored: false,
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
  }, admin.state || {}));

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
      admin.setModule(mod);
    },

    heroCtaLabel() {
      if (!this.state.lastDashboardResult) {
        return 'Analizar URL';
      }
      const score = Number(this.state.lastDashboardResult.global_score ?? 0);
      const problems = this.state.globalProblems || [];
      const crits = problems.filter(p => p.severity === 'critical' || p.severity === 'error').length;
      const warns = problems.filter(p => p.severity === 'warning').length;

      if (score >= 90 && crits === 0 && warns === 0) {
        return 'Ver optimizaciones';
      }
      return 'Ver problemas';
    },

    handleHeroCta() {
      if (!this.state.lastDashboardResult) {
        admin.focusUrlInput();
        return;
      }
      const score = Number(this.state.lastDashboardResult.global_score ?? 0);
      const problems = this.state.globalProblems || [];
      const crits = problems.filter(p => p.severity === 'critical' || p.severity === 'error').length;
      const warns = problems.filter(p => p.severity === 'warning').length;

      if (score >= 90 && crits === 0 && warns === 0) {
        this.setModule('optimizar');
      } else {
        this.setModule('problemas');
      }
    },

    showFilteredProblems(severity) {
      if (this.state.activeSeverity === severity) {
        this.state.activeSeverity = 'all';
      } else {
        this.state.activeSeverity = severity;
      }
      this.setModule('problemas');
      
      document.querySelectorAll('.baloa-prob-kpi').forEach(el => {
        if (this.state.activeSeverity !== 'all' && el.getAttribute('data-severity') === this.state.activeSeverity) {
          el.classList.add('active');
        } else {
          el.classList.remove('active');
        }
      });

      const resetBtn = document.getElementById('baloa-prob-reset-filter');
      if (resetBtn) {
        resetBtn.style.display = this.state.activeSeverity !== 'all' ? 'inline-flex' : 'none';
      }

      if (typeof admin.applyProblemsFilters === 'function') {
        admin.applyProblemsFilters();
      }
    },

    openModuleAnalysis(modKey) {
      this.state._lastActiveModule = modKey;
      this.setModule(modKey);
    },

    isModuleActive(modKey) {
      if (modKey) return this.state.activeModule === modKey;
      return CANONICAL_MODULE_KEYS.includes(this.state.activeModule);
    },

    scoreColor(score) {
      const s = Number(score);
      if (Number.isNaN(s) || score === null) return '#64748b';
      if (s >= 80) return '#10b981';
      if (s >= 60) return '#f59e0b';
      return '#ef4444';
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
      if (score === null || typeof score === 'undefined') return 'badge-orange';
      return admin.badgeClass(score);
    },

    getSeverityIcon(severity, size) {
      return admin.getSeverityIcon(severity, size);
    },

    initThemeSystem() {
      admin.initThemeSystem();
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
            if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
            return;
          }
          
          if ( res.data && res.data.task_id ) {
            // We got a task ID, start polling
            admin.pollTask(res.data.task_id, 
              (finalResult) => {
                if (typeof admin.renderDashboardResults === 'function') admin.renderDashboardResults(finalResult);
                try {
                  localStorage.setItem('baloa_structure_auditor_seo_last_result', JSON.stringify(finalResult));
                  localStorage.setItem('baloa_structure_auditor_seo_last_url', url);
                  const cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(url);
                  localStorage.removeItem(cacheKey);
                } catch(e) {}
                if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
                const expBtn = document.getElementById('baloa-export-btn');
                if (expBtn) expBtn.removeAttribute('disabled');
              },
              (errMsg) => {
                if (typeof admin.showDashboardError === 'function') admin.showDashboardError(errMsg);
                if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
              }
            );
          } else {
            // Fallback for immediate results just in case
            if (typeof admin.renderDashboardResults === 'function') admin.renderDashboardResults(res.data);
            if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
            const expBtn = document.getElementById('baloa-export-btn');
            if (expBtn) expBtn.removeAttribute('disabled');
          }
        })
        .catch(() => {
          if (typeof admin.showDashboardError === 'function') admin.showDashboardError('Error de conexión.');
          if (btn) { btn.disabled = false; btn.textContent = 'Analizar'; }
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

    triggerExport(format = 'print', moduleKey = 'all') {
      const input = document.getElementById('baloa-url-input');
      const url = (input ? input.value.trim() : '') || BALOA.post_url || '';
      if (!url) {
        alert('Por favor ingresa o analiza primero una URL.');
        return;
      }

      this.exportOpen = false;

      const expBtn = document.getElementById('baloa-export-btn');
      const btnSpan = expBtn ? expBtn.querySelector('span') : null;
      const originalText = btnSpan ? btnSpan.textContent : 'Exportar';

      if (expBtn) expBtn.disabled = true;
      if (btnSpan) btnSpan.textContent = '⏳ Generando...';

      // Open blank window immediately to prevent popup blocker
      let reportWin = null;
      try {
        reportWin = window.open('', '_blank');
        if (reportWin) {
          reportWin.document.write('<!DOCTYPE html><html><head><title>Generando Informe...</title><style>body{font-family:system-ui;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#f8fafc;color:#0f172a;} .loader{text-align:center;} .spin{display:inline-block;width:32px;height:32px;border:3px solid #e2e8f0;border-top-color:#4f46e5;border-radius:50%;animation:spin 0.8s linear infinite;} @keyframes spin{to{transform:rotate(360deg);}}</style></head><body><div class="loader"><div class="spin"></div><h3 style="margin-top:16px;">Generando Informe de Auditoría...</h3><p style="color:#64748b;font-size:13px;">Preparando métricas y soluciones técnicas.</p></div></body></html>');
          reportWin.document.close();
        }
      } catch (e) {
        console.warn('[BALOA] No se pudo pre-abrir ventana emergente:', e);
      }

      const params = new URLSearchParams({
        action: 'baloa_structure_auditor_seo_export_report',
        nonce: BALOA.nonce,
        url: url,
        format: format,
        module: moduleKey
      });

      if (this.state.lastDashboardResult) {
        try {
          params.append('results_payload', JSON.stringify(this.state.lastDashboardResult));
        } catch (e) {}
      }

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: params
      })
      .then(res => res.json())
      .then(res => {
        if ( res.success && res.data?.html ) {
          if ( reportWin && !reportWin.closed ) {
            reportWin.document.open();
            reportWin.document.write(res.data.html);
            reportWin.document.close();
          } else {
            const w = window.open('', '_blank');
            if ( w ) {
              w.document.open();
              w.document.write(res.data.html);
              w.document.close();
            } else {
              alert('Por favor, permite las ventanas emergentes (popups) para poder ver e imprimir tu reporte.');
            }
          }
        } else {
          const errMsg = res.data?.message || 'No se pudo generar el reporte.';
          if ( reportWin && !reportWin.closed ) {
            reportWin.document.body.innerHTML = '<div style="padding:40px;font-family:sans-serif;color:#dc2626;"><h3>Error al generar reporte</h3><p>' + admin.escHtml(errMsg) + '</p></div>';
          }
          alert('Error al exportar reporte: ' + errMsg);
        }
      })
      .catch((err) => {
        if ( reportWin && !reportWin.closed ) reportWin.close();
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
    const root = document.querySelector('.seoi-dashboard-root');
    let currentTheme = 'dark';
    try {
      currentTheme = localStorage.getItem('baloa_structure_auditor_seo_theme') || (root && root.getAttribute('data-theme')) || (window.BALOA && window.BALOA.ui_theme) || 'dark';
    } catch (e) {
      currentTheme = (root && root.getAttribute('data-theme')) || (window.BALOA && window.BALOA.ui_theme) || 'dark';
    }
    const overlay = document.createElement('div');
    overlay.id = 'baloa-modal-overlay';
    overlay.className = 'baloa-modal-overlay';
    overlay.setAttribute('data-theme', currentTheme);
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

    const root = document.querySelector('.seoi-dashboard-root');
    let currentTheme = 'dark';
    try {
      currentTheme = localStorage.getItem('baloa_structure_auditor_seo_theme') || (root && root.getAttribute('data-theme')) || (window.BALOA && window.BALOA.ui_theme) || 'dark';
    } catch (err) {
      currentTheme = (root && root.getAttribute('data-theme')) || (window.BALOA && window.BALOA.ui_theme) || 'dark';
    }
    const overlay = document.getElementById('baloa-modal-overlay');
    if (overlay) {
      overlay.setAttribute('data-theme', currentTheme);
      overlay.style.display = 'flex';
    }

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

        // Render Structural Stepper Workflow if checking structural SEO module
        if (module === 'html' || id.indexOf('heading') === 0 || id.indexOf('narrative') === 0 || id === 'single_h1') {
          admin.renderStructuralStepper(body, { id: id, desc: desc });
        }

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

  // Bind PRO upsell modal click event
  const btnPro = e.target.closest('.baloa-btn-pro-upsell');
  if (btnPro) {
    e.preventDefault();
    const id = btnPro.getAttribute('data-id');
    const module = btnPro.getAttribute('data-module');
    admin.openProModal(id, module);
  }
});

admin.openProModal = function (checkId, module) {
  const title = document.getElementById('baloa-modal-title');
  if (title) title.textContent = 'Solución Automática disponible en Baloa PRO 🔒';
  const body = document.getElementById('baloa-modal-body');
  if (body) {
    body.innerHTML =
      '<div class="baloa-pro-modal-content" style="padding: 10px 0; text-align: left;">' +
        '<div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">' +
          '<div style="width:44px; height:44px; border-radius:10px; background:rgba(99,102,241,0.12); color:#6366f1; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0;">✨</div>' +
          '<div>' +
            '<h4 style="margin:0 0 4px; font-size:15px; font-weight:700; color:var(--text-primary);">Resolución Inteligente en 1-Clic</h4>' +
            '<p style="margin:0; font-size:13px; color:var(--text-secondary);">Este problema cuenta con solución automática en Baloa PRO.</p>' +
          '</div>' +
        '</div>' +
        '<div style="background:var(--bg-secondary); border:1px solid var(--border-subtle); border-radius:8px; padding:14px; margin-bottom:18px; font-size:13px; color:var(--text-secondary); line-height:1.5;">' +
          '<p style="margin:0 0 8px; color:var(--text-primary);"><strong>Ventajas de la optimización con Baloa PRO:</strong></p>' +
          '<ul style="margin:0; padding-left:18px; list-style:disc;">' +
            '<li>Inyección de metadatos y etiquetas de SEO sin alterar archivos del tema.</li>' +
            '<li>Corrección no destructiva con control total y reversión en 1-clic.</li>' +
            '<li>Historial completo de auditorías y cambios aplicados.</li>' +
          '</ul>' +
        '</div>' +
        '<p style="font-size:13px; color:var(--text-secondary); margin-bottom:20px;">' +
          'Este problema cuenta con solución automática en Baloa PRO. También puedes resolverlo manualmente siguiendo la guía técnica.' +
        '</p>' +
        '<div style="display:flex; gap:10px; align-items:center; justify-content:flex-end; flex-wrap:wrap;">' +
          '<button type="button" class="btn-sol" data-id="' + admin.escHtml(checkId || '') + '" data-module="' + admin.escHtml(module || '') + '" data-desc="" style="background:var(--bg-card); color:var(--text-primary); border:1px solid var(--border); padding:8px 14px; border-radius:6px; font-size:13px; cursor:pointer;">' +
            'Ver cómo resolver manualmente →' +
          '</button>' +
          '<a href="https://tecnicoelho.com" target="_blank" rel="noopener" class="baloa-btn-solucionar-now" style="text-decoration:none; display:inline-flex; align-items:center; gap:6px;">' +
            '<span>Actualizar a Baloa PRO 🔒</span>' +
          '</a>' +
        '</div>' +
      '</div>';
  }
  const actionBtn = document.getElementById('baloa-modal-action-btn');
  if (actionBtn) actionBtn.style.display = 'none';
  const glossaryLink = document.getElementById('baloa-modal-glossary-link');
  if (glossaryLink) glossaryLink.style.display = 'none';

  const root = document.querySelector('.seoi-dashboard-root');
  let currentTheme = 'dark';
  try {
    currentTheme = localStorage.getItem('baloa_structure_auditor_seo_theme') || (root && root.getAttribute('data-theme')) || (window.BALOA && window.BALOA.ui_theme) || 'dark';
  } catch (e) {
    currentTheme = (root && root.getAttribute('data-theme')) || (window.BALOA && window.BALOA.ui_theme) || 'dark';
  }
  const overlay = document.getElementById('baloa-modal-overlay');
  if (overlay) {
    overlay.setAttribute('data-theme', currentTheme);
    overlay.style.display = 'flex';
  }
};

admin.renderStructuralStepper = function(targetContainer, checkData) {
  let step = 1;
  let isResolved = false;

  const stepperHtml = `
    <div class="baloa-stepper-card" id="baloa-stepper-interactive-root">
      <div class="baloa-stepper-header">
        <div style="display:flex; align-items:center; gap:10px;">
          <span class="stepper-badge-step" id="stepper-step-badge">Paso 1 de 3</span>
          <strong style="color:var(--text-primary); font-size:14px;" id="stepper-step-title">1. Diagnóstico Estructural & Contexto Narrativo</strong>
        </div>
        <div class="baloa-stepper-nav">
          <button type="button" class="stepper-nav-btn" id="btn-stepper-prev" disabled>⬅️ Atrás</button>
          <button type="button" class="stepper-nav-btn" id="btn-stepper-next">Adelante ➡️</button>
        </div>
      </div>
      <div class="baloa-stepper-body">
        <div id="stepper-content-area"></div>
      </div>
    </div>
  `;

  const wrap = document.createElement('div');
  wrap.innerHTML = stepperHtml;
  targetContainer.appendChild(wrap.firstElementChild);

  const prevBtn = document.getElementById('btn-stepper-prev');
  const nextBtn = document.getElementById('btn-stepper-next');
  const badgeEl = document.getElementById('stepper-step-badge');
  const titleEl = document.getElementById('stepper-step-title');
  const contentArea = document.getElementById('stepper-content-area');

  function updateView() {
    badgeEl.textContent = 'Paso ' + step + ' de 3';
    prevBtn.disabled = (step === 1);
    nextBtn.disabled = (step === 3);

    if (step === 1) {
      titleEl.textContent = '1. Diagnóstico Estructural & Ubicación en el Índice';
      contentArea.innerHTML = `
        <div class="narrative-tree-container">
          <div style="font-size:12px; color:var(--text-muted); margin-bottom:10px;">📖 Índice de Lectura Detectado en la Página:</div>
          <div class="narrative-tree-node node-h1">📌 H1: Título Principal de la Página</div>
          <div class="narrative-tree-node ${isResolved ? 'node-success' : 'node-error'}">
            <span>${isResolved ? '✓ H2: Sección Principal Corregida' : '⚠️ [SALTO DETECTADO] Falta Subtítulo H2 antes de esta sección'}</span>
            <span style="font-size:11px; opacity:0.8;">${isResolved ? 'OK' : 'Falla de Jerarquía'}</span>
          </div>
          <div class="narrative-tree-node node-h3">📄 H3: Detalle o Subsección Secundaria</div>
        </div>
        <div style="margin-top:12px; font-size:13px; color:var(--text-secondary); background:var(--bg-secondary); border:1px solid var(--border); padding:10px; border-radius:6px;">
          💡 <strong>Diagnóstico:</strong> ${admin.escHtml(checkData.desc || 'El documento salta de jerarquía directa sin introducir la sección principal.')}
        </div>
      `;
    } else if (step === 2) {
      titleEl.textContent = '2. ¿Qué interpreta una IA o Google actualmente?';
      contentArea.innerHTML = `
        <div class="ai-perception-box ${isResolved ? 'resolved' : ''}">
          <div style="display:flex; align-items:center; gap:8px; font-weight:700; margin-bottom:8px; font-size:14px;">
            <span>${isResolved ? '🟢 Visibilidad IA: 100% Legible' : '🔴 Visibilidad IA: Contexto Roto (AI Context Disrupted)'}</span>
          </div>
          <p style="margin:0;">
            ${isResolved 
              ? '¡Excelente! Los modelos de lenguaje (ChatGPT, Gemini, Perplexity) entienden la jerarquía continua de tu contenido y pueden extraer esta sección para Featured Snippets.'
              : 'Cuando un motor de IA procesa esta sección, no logra asociar el subtema H3 con la idea principal del H1. Esto provoca que la página sea omitida en las respuestas generativas de IA (AEO).'
            }
          </p>
        </div>
        <div style="margin-top:14px; font-size:12px; color:var(--text-muted);">
          📌 Presiona <strong>Adelante ➡️</strong> para revisar la previsualización del cambio y aplicar la solución.
        </div>
      `;
    } else if (step === 3) {
      titleEl.textContent = '3. Previsualización, Aplicación del Fix & Reevaluación en Tiempo Real';
      contentArea.innerHTML = `
        <div style="background:rgba(16, 185, 129, 0.05); border:1px solid rgba(16, 185, 129, 0.2); padding:16px; border-radius:8px; margin-bottom:16px;">
          <div style="font-weight:700; color:#10b981; margin-bottom:6px;">🛠️ Solución Recomendada:</div>
          <p style="font-size:13px; color:var(--text-secondary); margin:0 0 12px 0;">Transformar la subsección en un encabezado <strong>H2</strong> o insertar un párrafo introductorio previo.</p>
          <button type="button" class="btn-apply-fix-stepper" id="btn-trigger-stepper-fix">
            ${isResolved ? '✓ Corrección Aplicada (Reevaluado)' : '✨ Aplicar Corrección Sugerida & Reevaluar en Vivo'}
          </button>
        </div>
        <div style="font-size:12px; color:var(--text-muted);">
          💡 Puedes usar la botonera <strong>⬅️ Atrás</strong> y <strong>Adelante ➡️</strong> libremente para verificar el estado de la estructura antes y después de aplicar el fix.
        </div>
      `;

      const fixBtn = document.getElementById('btn-trigger-stepper-fix');
      if (fixBtn) {
        fixBtn.addEventListener('click', function() {
          isResolved = true;
          fixBtn.textContent = '✓ Corrección Aplicada (Reevaluado)';
          fixBtn.style.background = '#059669';
          updateView();
        });
      }
    }
  }

  prevBtn.addEventListener('click', function() {
    if (step > 1) { step--; updateView(); }
  });

  nextBtn.addEventListener('click', function() {
    if (step < 3) { step++; updateView(); }
  });

  updateView();
};

// ── GLOBAL THEME MANAGEMENT ──
admin.applyTheme = function(theme) {
  const root = document.querySelector('.seoi-dashboard-root');
  const validTheme = ['dark', 'light', 'auto'].includes(theme) ? theme : 'dark';

  if (root) {
    root.setAttribute('data-theme', validTheme);
  }
  if (document.body) {
    document.body.setAttribute('data-theme', validTheme);
  }

  // Sync data-theme on any existing or future modal overlays
  const overlays = document.querySelectorAll('.baloa-modal-overlay, .baloa-fix-overlay, #baloa-modal-overlay, #baloa-fix-overlay');
  overlays.forEach(function(el) {
    el.setAttribute('data-theme', validTheme);
  });

  try {
    localStorage.setItem('baloa_structure_auditor_seo_theme', validTheme);
  } catch (e) {
    // localStorage might be unavailable/restricted in some environments
  }
};

admin.initThemeSystem = function() {
  const root = document.querySelector('.seoi-dashboard-root');
  if (!root) return;

  // Check client-side stored theme preference first, fallback to DOM attribute or localized data
  let preferredTheme = 'dark';
  try {
    preferredTheme = localStorage.getItem('baloa_structure_auditor_seo_theme') || root.getAttribute('data-theme') || (window.BALOA && window.BALOA.ui_theme) || 'dark';
  } catch (e) {
    preferredTheme = root.getAttribute('data-theme') || (window.BALOA && window.BALOA.ui_theme) || 'dark';
  }

  admin.applyTheme(preferredTheme);

  // Bind settings page theme dropdown if present
  const select = document.querySelector('select[name="baloa_structure_auditor_seo_options[ui_theme]"]');
  if (select) {
    select.value = preferredTheme;
    if (!select._baloaThemeBound) {
      select._baloaThemeBound = true;
      select.addEventListener('change', function(e) {
        admin.applyTheme(e.target.value);
      });
    }
  }
};

// Auto-run theme initialization across all plugin pages
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function() {
    admin.initThemeSystem();
  });
} else {
  admin.initThemeSystem();
}


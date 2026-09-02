/* global BALOA */
window.BALOA_Admin = window.BALOA_Admin || {};

(function () {
  const DONUT_R        = 45;
  const DONUT_CIRC     = 2 * Math.PI * DONUT_R;
  const RADAR_AXES     = [
    { key: 'html',       x: 100, y: 20 },
    { key: 'llms',       x: 164, y: 57 },
    { key: 'aeo',        x: 164, y: 143 },
    { key: 'schema',     x: 100, y: 180 },
    { key: 'cwv',        x: 36,  y: 143 },
    { key: 'keyword',    x: 36,  y: 57 },
  ];
  const MODULE_KEYS    = [ 'html', 'keyword', 'schema', 'readability', 'metatags', 'llms', 'aeo', 'cwv', 'links', 'images', 'geo', 'entities' ];
  const moduleNames = {
    'html': 'SEO Estructural',
    'keyword': 'Keyword Scoring',
    'schema': 'Schema',
    'readability': 'Legibilidad',
    'metatags': 'Metatags',
    'llms': 'GEO / LLMs',
    'geo': 'GEO / LLMs',
    'aeo': 'AEO / Contenido',
    'cwv': 'Core Web Vitals',
    'links': 'Enlaces',
    'images': 'Imágenes',
    'entities': 'Autoridad Temática'
  };

  // Define global namespace
  const admin = window.BALOA_Admin;

  // Initialize shared state
  admin.DONUT_CIRC = DONUT_CIRC;
  admin.RADAR_AXES = RADAR_AXES;
  admin.MODULE_KEYS = MODULE_KEYS;
  admin.moduleNames = moduleNames;

  // Initialize dynamic properties backing store
  const stateBacking = {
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
      urls: [],
      job_id: null
    },
    lastAIRecommendations: null,
    wpIsLocal: false,
    analyzedUrl: ''
  };

  admin.state = new Proxy(stateBacking, {
    get(target, prop) {
      if (window.baloaDashboardState && prop in window.baloaDashboardState) {
        return window.baloaDashboardState[prop];
      }
      return target[prop];
    },
    set(target, prop, value) {
      if (window.baloaDashboardState && prop in window.baloaDashboardState) {
        window.baloaDashboardState[prop] = value;
      }
      target[prop] = value;
      return true;
    }
  });

  function initBaloaDashboard() {
    if (window.Alpine) {
      Alpine.data('baloaDashboard', () => ({
        activeModule: 'resumen',
      activeSearch: '',
      activeSeverity: 'all',
      wpActiveTab: 'posts',
      currentScanScope: 'single',
      url: '',
      analyzedUrl: '',
      lastAnalyzedText: '',
      isAnalyzing: false,
      lastDashboardResult: null,
      globalProblems: [],
      globalCorrectos: [],
      wpPosts: [],
      wpPages: [],
      wpIsLocal: false,

      // Sitemap
      sitemapState: {
        sitemap_url: '',
        urls: [],
        job_id: null
      },
      sitemapProgressVisible: false,
      sitemapProgressCount: '0/0',
      sitemapProgressPercent: '0%',
      sitemapProgressBarWidth: '0%',
      isSitemapBatchRunning: false,
      sitemapScanStatus: '',
      sitemapScanStatusVisible: false,

      // Entities (Topical Wall)
      bricks: [],
      selectedBrick: null,
      entitiesNiche: 'Detectando...',
      entitiesStability: 0,
      entitiesStabilityStatus: 'Muro Inestable',
      entitiesStabilityColor: 'var(--red)',
      entitiesBrickDetail: 'Haz clic en cualquier ladrillo del muro para auditar su peso y ver recomendaciones de inserción.',

      // CWV
      cwvStrategy: 'mobile',
      cwvSource: '',
      cwvSourceStyle: {},
      cwvPerf: 0,
      cwvSeo: 0,
      cwvAcc: 0,
      cwvBp: 0,
      cwvMetrics: [],
      cwvOpportunities: [],

      // SERP & Social
      serpDevice: 'desktop',
      socialActiveTab: 'facebook',

      // AEO
      aeoDevice: 'desktop',
      aeoSnippetHtml: '',
      aeoFaqStatus: { label: '—', style: '' },
      aeoFaqDesc: 'Comprobando datos estructurados...',
      aeoDefStatus: { label: '—', style: '' },
      aeoDefDesc: 'Buscando oraciones de definición...',
      aeoListStatus: { label: '—', style: '' },
      aeoListDesc: 'Buscando listas estructuradas...',
      aeoQaPairs: [],

      // GEO / LLMs
      llmsTxtFound: false,
      llmsFullTxtFound: false,
      llmsBots: [],
      llmsSimulatedAnswer: '',
      llmsCitations: '',

      // AI Recommendations
      aiProvider: 'default',
      aiActiveRole: 'all',
      aiConfidenceVal: 96,
      aiRecommendations: [],
      activeDrawerRecId: null,
      aiCritCount: '—',
      aiCountAll: 0,
      aiCountUiux: 0,
      aiCountSeoGeoAeo: 0,
      aiCountWpArch: 0,
      aiDynamicBadgeVisible: false,
      aiRecLoading: false,
      aiRecError: '',

      // Readability AI Improver
      aiReadabilityInput: '',
      aiReadabilityResult: '',
      aiReadabilityStatus: '',
      aiReadabilityVisible: false,

      // Structural Preview
      semanticRatio: 100,
      semanticRatioDesc: 'Analizando contenedores semánticos...',
      headingsTree: [],

      // Readability Preview
      spellingSuggestions: [],
      spellingLoading: false,
      spellingError: '',
      readabilityPosts: [],
      readabilitySelectedPost: '',

      // Trends
      trendsAutocomplete: [],
      trendsGeo: [],
      trendsFeed: [],

      init() {
        window.baloaDashboardState = this;
        this.$watch('activeModule', val => {
          document.dispatchEvent(new CustomEvent('baloa-module-changed', { detail: val }));
        });
        this.$watch('cwvStrategy', () => {
          if (typeof window.BALOA_Admin.updateCwvPreview === 'function') {
            window.BALOA_Admin.updateCwvPreview();
          }
        });
        this.$watch('aeoDevice', () => {
          if (typeof window.BALOA_Admin.updateAeoPreview === 'function') {
            window.BALOA_Admin.updateAeoPreview();
          }
        });
        this.$watch('wpActiveTab', () => {
          if (typeof window.BALOA_Admin.renderWpPostsList === 'function') {
            window.BALOA_Admin.renderWpPostsList(this.wpIsLocal);
          }
        });
      },

      get filteredAiRecommendations() {
        if (!this.aiRecommendations || !this.aiRecommendations.length) return [];
        if (this.aiActiveRole === 'all') return this.aiRecommendations;
        return this.aiRecommendations.filter(r => r.role === this.aiActiveRole);
      },

      cwvGaugeColor(score) {
        if (score >= 90) return 'var(--green)';
        if (score >= 50) return 'var(--orange)';
        return 'var(--red)';
      },

      getModuleScore(key) {
        if (!this.lastDashboardResult) return '—';
        if (key === 'llms') {
          return this.combinedAiScore !== null ? this.combinedAiScore : '—';
        }
        const mod = this.lastDashboardResult[key];
        if (!mod || mod.skipped || mod.error) return '—';
        return mod.score !== undefined ? mod.score : '—';
      },

      getBadgeClass(key) {
        const score = this.getModuleScore(key);
        if (score === '—' || score === 'N/A') return 'badge-orange';
        const s = Number(score);
        if (s >= 80) return 'badge-green';
        if (s >= 60) return 'badge-orange';
        return 'badge-red';
      },

      get combinedAiScore() {
        if (!this.lastDashboardResult) return null;
        const llmsScore = this.getRawModuleScore('llms');
        const geoScore = this.getRawModuleScore('geo');
        const aeoScore = this.getRawModuleScore('aeo');
        let sum = 0;
        let weight = 0;
        if (llmsScore !== null) { sum += llmsScore * 0.25; weight += 0.25; }
        if (geoScore !== null) { sum += geoScore * 0.25; weight += 0.25; }
        if (aeoScore !== null) { sum += aeoScore * 0.50; weight += 0.50; }
        return weight > 0 ? Math.round(sum / weight) : null;
      },

      getRawModuleScore(key) {
        if (!this.lastDashboardResult) return null;
        const mod = this.lastDashboardResult[key];
        if (!mod || mod.skipped || mod.error) return null;
        return typeof mod.score === 'number' ? mod.score : null;
      },

      get filteredProblems() {
        let list = this.globalProblems;
        if (this.activeModule !== 'resumen') {
          if (this.activeModule === 'llms') {
            list = list.filter(p => p.module === 'llms' || p.module === 'geo');
          } else {
            list = list.filter(p => p.module === this.activeModule);
          }
        }
        if (this.activeSeverity !== 'all') {
          list = list.filter(p => p.severity === this.activeSeverity);
        }
        if (this.activeSearch) {
          const search = this.activeSearch.toLowerCase();
          list = list.filter(p => {
            const title = (p.title || '').toLowerCase();
            const desc = (p.recommendation || p.why || '').toLowerCase();
            const modName = (window.BALOA_Admin.moduleNames[p.module] || p.module || '').toLowerCase();
            return title.includes(search) || desc.includes(search) || modName.includes(search);
          });
        }
        return list;
      },

      get countCrit() {
        return this.globalProblems.filter(p => p.severity === 'critical').length;
      },

      get countWarn() {
        return this.globalProblems.filter(p => p.severity === 'warning').length;
      },

      get countPass() {
        return this.globalCorrectos.length;
      },

      get timeEst() {
        let totalMin = 0;
        this.globalProblems.forEach(p => {
          const heur = window.BALOA_Admin.getHeuristics(p, p.module, p.severity);
          totalMin += heur.tiempo_min;
        });
        return totalMin;
      },

      get quickWins() {
        return this.globalProblems.slice(0, 3);
      },

      get correctosList() {
        return this.globalCorrectos.slice(0, 5);
      },

      get hasMoreCorrectos() {
        return this.globalCorrectos.length > 5;
      },

      get globalScore() {
        if (!this.lastDashboardResult) return '—';
        return this.lastDashboardResult.global_score ?? 0;
      },

      get globalScoreTier() {
        return window.BALOA_Admin.scoreTier(this.globalScore);
      },

      get globalScoreColor() {
        return this.globalScoreTier.color;
      },

      get globalScoreOffset() {
        const score = Number(this.globalScore) || 0;
        const radius = 40;
        const circ = 2 * Math.PI * radius;
        return circ - (Math.max(0, Math.min(100, score)) / 100) * circ;
      },

      get readabilityScore() {
        if (!this.lastDashboardResult) return '—';
        return this.getModuleScore('readability');
      },

      get readabilityScoreTier() {
        return window.BALOA_Admin.scoreTier(this.readabilityScore);
      },

      get readabilityScoreColor() {
        return this.readabilityScoreTier.color;
      },

      get aiScore() {
        return this.combinedAiScore !== null ? this.combinedAiScore : '—';
      },

      get aiScoreTier() {
        return window.BALOA_Admin.scoreTier(this.aiScore);
      },

      get aiScoreColor() {
        return this.aiScoreTier.color;
      },

      get owlMascotUrl() {
        if (typeof BALOA === 'undefined' || !BALOA.plugin_url) return '';
        let file = 'feliz con marco.png';
        const score = Number(this.globalScore) || 0;
        if (score >= 80) file = 'feliz con marco.png';
        else if (score >= 50) file = 'curioso con marco.png';
        else file = 'sorprendido con marco.png';
        return BALOA.plugin_url + 'assets/animation/buho/' + file;
      },

      get topRecommendation() {
        if (!this.globalProblems.length) {
          return '<strong>¡Todo listo!</strong> Sin problemas críticos detectados en esta página.';
        }
        const top = this.globalProblems[0];
        const title = top.title || top.id || 'Mejora detectada';
        const rec = top.recommendation || top.why || 'Revisa este punto.';
        return '<strong>Tip:</strong> ' + window.BALOA_Admin.escHtml(title) + ' - ' + window.BALOA_Admin.escHtml(rec);
      },

      get isLocalSite() {
        if (!this.lastDashboardResult) return false;
        const analyzedUrl = (window.baloaDashboardState.url || BALOA.post_url || '').replace(/\/$/, '');
        return analyzedUrl === BALOA.home_url || analyzedUrl.indexOf(BALOA.home_url + '/') === 0;
      },

      get radarPoints() {
        if (!this.lastDashboardResult) return '100,100 100,100 100,100 100,100 100,100 100,100';
        const cx = 100;
        const cy = 100;
        const data = this.lastDashboardResult;
        const pts = window.BALOA_Admin.RADAR_AXES.map(axis => {
          const mod = data[axis.key];
          const score = window.BALOA_Admin.moduleScore(mod);
          const t = score === null ? 0 : Math.max(0, Math.min(100, score)) / 100;
          const x = cx + (axis.x - cx) * t;
          const y = cy + (axis.y - cy) * t;
          return x.toFixed(1) + ',' + y.toFixed(1);
        });
        return pts.join(' ');
      },

      get radarColor() {
        return this.globalScoreColor;
      },

      get radarFill() {
        return window.BALOA_Admin.hexToRgba(this.radarColor, 0.15);
      },

      isIssueCritical(iss) {
        const lower = iss.toLowerCase();
        return lower.includes('crítico') || lower.includes('critical') || lower.includes('h1') || lower.includes('meta title') || lower.includes('robots');
      },

      getCleanIssue(iss) {
        return iss.replace(/^\[.*?\]\s*/, '');
      },

      getFixableCount(item) {
        if (!item || !item.problems) return 0;
        return item.problems.filter(p => p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present').length;
      },

      getHeuristics(c) {
        return window.BALOA_Admin.getHeuristics(c, c.module, c.severity);
      },

      get wpScoreAvg() {
        const items = this.wpPosts.concat(this.wpPages);
        let sum = 0, count = 0;
        items.forEach(item => {
          if (item.score !== undefined && item.score !== null) {
            sum += Number(item.score);
            count++;
          }
        });
        return count > 0 ? Math.round(sum / count) : null;
      },

      get wpScoreAvgTier() {
        const avg = this.wpScoreAvg;
        return window.BALOA_Admin.scoreTier(avg !== null ? avg : NaN);
      }
    }));
      return true;
    }
    return false;
  }
  window.initBaloaDashboard = initBaloaDashboard;

  // Base Helper Utilities
  admin.debounce = function (func, wait) {
    let timeout;
    return function (...args) {
      clearTimeout(timeout);
      timeout = setTimeout(() => func.apply(this, args), wait);
    };
  };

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
})();

document.addEventListener('DOMContentLoaded', () => {
  const admin = window.BALOA_Admin;

  // Theme selector controller
  function initGlobalThemeSystem() {
    const root = document.querySelector('.seoi-dashboard-root');
    if (!root) return;

    const themeSelect = document.querySelector('select[name="baloa_structure_auditor_seo_options[ui_theme]"]');

    const currentTheme = root.getAttribute('data-theme') || 'dark';
    localStorage.setItem('baloa_structure_auditor_seo_theme', currentTheme);

    if (themeSelect) {
      themeSelect.addEventListener('change', function () {
        const selectedTheme = themeSelect.value;
        root.setAttribute('data-theme', selectedTheme);
        localStorage.setItem('baloa_structure_auditor_seo_theme', selectedTheme);
      });
    }
  }

  function restoreLastAnalysis() {
    try {
      const lastUrl = localStorage.getItem('baloa_structure_auditor_seo_last_url');
      const lastResultStr = localStorage.getItem('baloa_structure_auditor_seo_last_result');

      if (lastUrl) {
        const urlInput = document.getElementById('baloa-url-input');
        if (urlInput) {
          urlInput.value = lastUrl;
        }
        admin.state.url = lastUrl;
        admin.state.analyzedUrl = lastUrl;
      }

      if (lastResultStr && typeof admin.renderDashboardResults === 'function') {
        const lastResult = JSON.parse(lastResultStr);
        if (lastResult) {
          admin.renderDashboardResults(lastResult);
          const lastAnalyzed = document.getElementById('baloa-last-analyzed');
          if (lastAnalyzed) {
            lastAnalyzed.textContent = 'Cargado desde el último análisis';
          }
          const exportBtn = document.getElementById('baloa-export-btn');
          if (exportBtn) {
            exportBtn.disabled = false;
          }
        }
      }
    } catch (e) {
      console.error('[BALOA] Error al restaurar el último análisis:', e);
    }
  }

  function initScanScopeDropdown() {
    const trigger = document.getElementById('baloa-scope-btn');
    const menu    = document.getElementById('baloa-scope-menu');
    const banner  = document.getElementById('baloa-batch-warning-banner');

    if (!trigger) return;

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      const isOpen = menu && menu.style.display !== 'none' && getComputedStyle(menu).display !== 'none';
      if (isOpen) {
        if (menu) menu.style.display = 'none';
        trigger.setAttribute('aria-expanded', 'false');
      } else {
        if (menu) {
          menu.style.display = 'block';
          menu.style.opacity = '0';
          // Fade in implementation
          let op = 0;
          const timer = setInterval(() => {
            if (op >= 1) clearInterval(timer);
            menu.style.opacity = op;
            op += 0.1;
          }, 10);
        }
        trigger.setAttribute('aria-expanded', 'true');
      }
    });

    document.addEventListener('click', function () {
      if (menu) menu.style.display = 'none';
      trigger.setAttribute('aria-expanded', 'false');
    });

    if (menu) {
      menu.addEventListener('click', function (e) {
        const item = e.target.closest('.scope-item');
        if (!item) return;
        e.preventDefault();
        
        const scope = item.getAttribute('data-scope');
        const icon  = item.getAttribute('data-icon');
        const strong = item.querySelector('strong');
        const label = strong ? strong.textContent : '';

        menu.querySelectorAll('.scope-item').forEach(el => el.classList.remove('active'));
        item.classList.add('active');

        const scopeIcon = trigger.querySelector('.scope-icon');
        if (scopeIcon) scopeIcon.textContent = icon;
        const scopeText = trigger.querySelector('.scope-text');
        if (scopeText) scopeText.textContent = label;

        admin.state.currentScanScope = scope;

        if (scope !== 'single') {
          if (banner) {
            banner.style.display = 'block';
          }
          const urlInput = document.getElementById('baloa-url-input');
          if (urlInput) {
            const currentUrl = urlInput.value.trim();
            if (!currentUrl) {
              if (scope === 'sitemap') {
                urlInput.value = BALOA.home_url ? BALOA.home_url.replace(/\/$/, '') + '/wp-sitemap.xml' : '';
              } else if (scope === 'posts' || scope === 'pages') {
                urlInput.value = BALOA.home_url || '';
              }
            }
          }
        } else {
          if (banner) {
            banner.style.display = 'none';
          }
        }

        menu.style.display = 'none';
        trigger.setAttribute('aria-expanded', 'false');
      });
    }
  }

  // Dashboard Page Core Handlers
  const analyzeBtn = document.getElementById('baloa-analyze-btn-dash');
  const urlInput   = document.getElementById('baloa-url-input');

  if (urlInput && analyzeBtn) {
    urlInput.addEventListener('keypress', function (e) {
      if (e.key === 'Enter' || e.keyCode === 13) {
        e.preventDefault();
        analyzeBtn.click();
      }
    });
  }

  if (analyzeBtn) {
    document.addEventListener('baloa-module-changed', function (e) {
      const mod = e.detail;
      // Permitir que todos los módulos rendericen aunque no haya análisis previo
      // (mostrarán placeholders vacíos en lugar de bloquear la UI)
      const previewModules = ['aeo', 'llms', 'cwv', 'html', 'metatags', 'schema', 'readability', 'links', 'images', 'keyword'];
      const requiresAnalysis = !admin.state.lastDashboardResult && mod !== 'sitemap' && mod !== 'resumen' && previewModules.indexOf(mod) === -1;
      if (requiresAnalysis) {
          if (mod !== 'recommendations' && mod !== 'entities') {
              return;
          }
      }

      if ( mod === 'sitemap' ) {
        if (typeof admin.renderSitemapTable === 'function' && admin.state.sitemapState && admin.state.sitemapState.urls && admin.state.sitemapState.urls.length > 0) {
          admin.renderSitemapTable();
        }
        return;
      }

      if ( mod === 'resumen' ) {
        admin.state.activeModule = mod;
        const sectionTitle = document.getElementById('baloa-prob-section-title');
        if (sectionTitle) sectionTitle.textContent = 'Problemas por Prioridad: Resumen General';
        if (typeof admin.applyProblemsFilters === 'function') admin.applyProblemsFilters();
        return;
      }

      if ( mod === 'recommendations' ) {
        admin.state.activeModule = mod;
        if (typeof admin.loadAIRecommendations === 'function') admin.loadAIRecommendations();
        return;
      }

      if ( mod === 'entities' ) {
        admin.state.activeModule = mod;
        if (typeof admin.renderEntitiesMap === 'function') admin.renderEntitiesMap();
        return;
      }

      admin.state.activeModule = mod;
      const sectionTitle = document.getElementById('baloa-prob-section-title');
      if (sectionTitle) {
        sectionTitle.textContent = 'Problemas por Prioridad: ' + (admin.moduleNames[mod] || mod);
      }
      if (typeof admin.applyProblemsFilters === 'function') admin.applyProblemsFilters();

      // Llamar a las funciones de preview específicas de cada módulo
      if (mod === 'aeo' && typeof admin.updateAeoPreview === 'function') {
        admin.updateAeoPreview();
      } else if (mod === 'llms' && typeof admin.updateLlmsPreview === 'function') {
        admin.updateLlmsPreview();
      } else if (mod === 'cwv' && typeof admin.updateCwvPreview === 'function') {
        admin.updateCwvPreview();
      } else if (mod === 'entities' && typeof admin.renderEntitiesMap === 'function') {
        admin.renderEntitiesMap();
      }
    });

    analyzeBtn.addEventListener('click', function (e) {
      e.preventDefault();
      const url = urlInput ? urlInput.value.trim() : '';
      if ( ! url && admin.state.currentScanScope !== 'posts' && admin.state.currentScanScope !== 'pages' ) return;

      if (admin.state.currentScanScope === 'single') {
        analyzeBtn.disabled = true;
        analyzeBtn.textContent = '⏳';
        const lastAnalyzed = document.getElementById('baloa-last-analyzed');
        if (lastAnalyzed) lastAnalyzed.textContent = 'Analizando...';
        if (typeof admin.showMainUIAnalysisLoading === 'function') admin.showMainUIAnalysisLoading();

        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_analyze');
        params.append('nonce', BALOA.nonce);
        params.append('url', url);
        params.append('keyword', '');

        fetch(BALOA.ajax_url, {
          method: 'POST',
          body: params,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        })
        .then(r => r.json())
        .then(res => {
          if ( ! res.success ) {
            if (typeof admin.showDashboardError === 'function') admin.showDashboardError(res.data?.message ?? 'Error desconocido');
            return;
          }
          if (typeof admin.renderDashboardResults === 'function') admin.renderDashboardResults(res.data);

          try {
            localStorage.setItem('baloa_structure_auditor_seo_last_result', JSON.stringify(res.data));
            localStorage.setItem('baloa_structure_auditor_seo_last_url', url);
            localStorage.setItem('baloa_structure_auditor_seo_last_kwd', '');
            
            const cacheKey = 'baloa_structure_auditor_seo_ai_cache_' + encodeURIComponent(url);
            localStorage.removeItem(cacheKey);
          } catch(e) {
            console.error('[BALOA] Error al guardar en localStorage:', e);
          }
        })
        .catch(err => {
          if (typeof admin.showDashboardError === 'function') admin.showDashboardError('Error de conexión.');
        })
        .finally(() => {
          analyzeBtn.disabled = false;
          analyzeBtn.textContent = '🔍';
          const exportBtn = document.getElementById('baloa-export-btn');
          if (exportBtn) exportBtn.disabled = false;
        });
        return;
      }

      // Batch scopes
      analyzeBtn.disabled = true;
      analyzeBtn.textContent = '⏳';
      const lastAnalyzed = document.getElementById('baloa-last-analyzed');
      if (lastAnalyzed) lastAnalyzed.textContent = 'Descubriendo recursos...';

      document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
      const sitemapNav = document.querySelector('.nav-item[data-module="sitemap"]');
      if (sitemapNav) sitemapNav.classList.add('active');
      
      const viewResumen = document.getElementById('view-resumen');
      if (viewResumen) viewResumen.style.display = 'none';
      const viewSitemap = document.getElementById('view-sitemap');
      if (viewSitemap) {
        viewSitemap.style.display = 'block';
        viewSitemap.style.opacity = '0';
        let op = 0;
        const timer = setInterval(() => {
          if (op >= 1) clearInterval(timer);
          viewSitemap.style.opacity = op;
          op += 0.1;
        }, 10);
      }

      if (admin.state.currentScanScope === 'sitemap') {
        const sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
        if (sitemapUrlInput) sitemapUrlInput.value = url;
      }

      const scanStatus = document.getElementById('baloa-sitemap-scan-status');
      if (scanStatus) {
        scanStatus.textContent = '⏳ Descubriendo páginas de la opción seleccionada...';
        scanStatus.style.display = 'block';
        scanStatus.style.opacity = '1';
      }

      const params = new URLSearchParams();
      params.append('action', 'baloa_structure_auditor_seo_discover_resources');
      params.append('nonce', BALOA.nonce);
      params.append('scope', admin.state.currentScanScope);
      params.append('url', url);

      fetch(BALOA.ajax_url, {
        method: 'POST',
        body: params,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
      })
      .then(r => r.json())
      .then(res => {
        if (res.success && res.data && Array.isArray(res.data.urls)) {
          admin.state.sitemapState.sitemap_url = (admin.state.currentScanScope === 'sitemap') ? url : BALOA.home_url;
          admin.state.sitemapState.urls = res.data.urls.map(item => ({
            url: item.url,
            lastmod: item.lastmod || '—',
            score: null,
            issues: null
          }));
          
          if (typeof admin.saveSitemapState === 'function') admin.saveSitemapState();
          if (typeof admin.renderSitemapTable === 'function') admin.renderSitemapTable();

          if (scanStatus) {
            scanStatus.textContent = '✓ Páginas descubiertas con éxito.';
            setTimeout(() => {
              scanStatus.style.display = 'none';
            }, 3000);
          }

          setTimeout(function() {
            const selectedIndices = admin.state.sitemapState.urls.map((_, i) => i);
            if (selectedIndices.length > 0 && typeof admin.analyzeUrlsInBatch === 'function') {
              admin.analyzeUrlsInBatch(selectedIndices, '');
            }
          }, 1500);
        } else {
          if (scanStatus) {
            scanStatus.innerHTML = '<span style="color:var(--red)">✗ ' + admin.escHtml(res.data?.message || 'No se pudieron descubrir recursos.') + '</span>';
          }
        }
      })
      .catch(err => {
        if (scanStatus) {
          scanStatus.innerHTML = '<span style="color:var(--red)">✗ Error de conexión al descubrir recursos.</span>';
        }
      })
      .finally(() => {
        if (analyzeBtn) {
          analyzeBtn.disabled = false;
          analyzeBtn.textContent = '🔍';
        }
        const singleScopeItem = document.querySelector('.scope-item[data-scope="single"]');
        if (singleScopeItem) {
          singleScopeItem.click();
        }
      });
    });

    const exportBtn = document.getElementById('baloa-export-btn');
    const exportMenu = document.getElementById('baloa-export-menu');

    if (exportBtn && exportMenu) {
      exportBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (exportBtn.disabled) return;
        
        const isHidden = exportMenu.style.display === 'none' || getComputedStyle(exportMenu).display === 'none';
        if (isHidden) {
          exportMenu.style.display = 'block';
          exportMenu.style.opacity = '0';
          let op = 0;
          const timer = setInterval(() => {
            if (op >= 1) clearInterval(timer);
            exportMenu.style.opacity = op;
            op += 0.1;
          }, 10);
        } else {
          exportMenu.style.display = 'none';
        }
      });
    }

    document.addEventListener('click', function(e) {
      if (!e.target.closest('.baloa-export-dropdown-container')) {
        if (exportMenu) {
          exportMenu.style.display = 'none';
        }
      }
    });

    document.addEventListener('click', function (e) {
      const dropdownItem = e.target.closest('.baloa-dropdown-item');
      if (!dropdownItem) return;
      e.preventDefault();

      const format = dropdownItem.getAttribute('data-format');
      const urlVal = urlInput ? urlInput.value.trim() : '';
      if (!urlVal) return;

      if (exportMenu) {
        exportMenu.style.display = 'none';
      }

      if (exportBtn) {
        const btnSpan = exportBtn.querySelector('span');
        const originalText = btnSpan ? btnSpan.textContent : '';
        if (btnSpan) btnSpan.textContent = '⏳...';
        exportBtn.disabled = true;

        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_export_report');
        params.append('nonce', BALOA.nonce);
        params.append('url', urlVal);
        params.append('format', format);

        fetch(BALOA.ajax_url, {
          method: 'POST',
          body: params,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        })
        .then(r => r.json())
        .then(res => {
          if (res.success && res.data?.html) {
            const w = window.open('', '_blank');
            if (w) {
              w.document.write(res.data.html);
              w.document.close();
            } else {
              alert('Por favor, permite las ventanas emergentes (popups) para poder ver e imprimir tu reporte.');
            }
          } else {
            alert('Error al exportar reporte: ' + (res.data?.message || 'Desconocido'));
          }
        })
        .catch(err => {
          alert('Error de conexión al exportar el reporte.');
        })
        .finally(() => {
          exportBtn.disabled = false;
          if (btnSpan) btnSpan.textContent = originalText;
        });
      }
    });

    document.addEventListener('click', function (e) {
      const actionPlanBtn = e.target.closest('#baloa-action-plan-btn');
      if (!actionPlanBtn) return;
      e.preventDefault();

      if (!admin.state.globalProblems || admin.state.globalProblems.length === 0) {
        alert('Primero debes analizar una URL para ver los problemas.');
        return;
      }

      actionPlanBtn.disabled = true;
      actionPlanBtn.textContent = 'Generando...';
      
      const filteredProblems = admin.state.globalProblems.filter(function(p) { return p.severity === 'critical' || p.severity === 'warning'; });
      const urlInput = document.getElementById('baloa-url-input');
      const analyzedUrl = (urlInput ? urlInput.value.trim() : '') || BALOA.post_url || '';

      const params = new URLSearchParams();
      params.append('action', 'baloa_structure_auditor_seo_generate_action_plan');
      params.append('nonce', BALOA.nonce);
      params.append('url', analyzedUrl);
      params.append('problems', JSON.stringify(filteredProblems));

      fetch(BALOA.ajax_url, {
        method: 'POST',
        body: params,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
      })
      .then(r => r.json())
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
      .catch(err => {
        alert('Error de conexión al generar el plan de acción.');
      })
      .finally(() => {
        actionPlanBtn.disabled = false;
        actionPlanBtn.textContent = 'Ver plan de acción';
      });
    });
  }

  // Meta Box page analyzer button
  const mbAnalyzeBtn = document.getElementById('baloa-analyze-btn');
  if (mbAnalyzeBtn) {
    mbAnalyzeBtn.addEventListener('click', function (e) {
      e.preventDefault();

      const keywordInput = document.getElementById('baloa-keyword-input');
      const keyword = keywordInput ? keywordInput.value.trim() : '';
      const url     = BALOA.post_url || '';

      if (!url) return;

      mbAnalyzeBtn.disabled = true;
      mbAnalyzeBtn.textContent = 'Analizando...';

      const params = new URLSearchParams();
      params.append('action', 'baloa_structure_auditor_seo_analyze');
      params.append('nonce', BALOA.nonce);
      params.append('url', url);
      params.append('keyword', keyword);
      params.append('post_id', String(BALOA.post_id || 0));

      fetch(BALOA.ajax_url, {
        method: 'POST',
        body: params,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
      })
      .then(r => r.json())
      .then(res => {
        const metaboxResult = document.getElementById('baloa-metabox-result');
        if (metaboxResult) {
          if (res.success) {
            const score = res.data.global_score ?? '—';
            metaboxResult.innerHTML = '<p style="color:#22c55e">✓ Análisis completado. Score: ' + admin.escHtml(String(score)) + '</p>';
            metaboxResult.style.display = 'block';
          } else {
            metaboxResult.innerHTML = '<p style="color:#ef4444">✗ ' + admin.escHtml(res.data?.message ?? 'Error') + '</p>';
            metaboxResult.style.display = 'block';
          }
        }
      })
      .catch(err => {
        const metaboxResult = document.getElementById('baloa-metabox-result');
        if (metaboxResult) {
          metaboxResult.innerHTML = '<p style="color:#ef4444">✗ Error de conexión.</p>';
          metaboxResult.style.display = 'block';
        }
      })
      .finally(() => {
        mbAnalyzeBtn.disabled = false;
        mbAnalyzeBtn.textContent = 'Analizar';
      });
    });
  }

  restoreLastAnalysis();
  initGlobalThemeSystem();
  initScanScopeDropdown();
  }

  if (!window.initBaloaDashboard || !window.initBaloaDashboard()) {
    document.addEventListener('alpine:init', function() {
      if (window.initBaloaDashboard) {
        window.initBaloaDashboard();
      }
    });
  }

// Baloa View Registry core (safe append)
(function () {
  window.admin = window.admin || {};
  var adminTarget = window.BALOA_Admin || window.admin;

  adminTarget.viewRegistry = adminTarget.viewRegistry || {};

  adminTarget.registerView = adminTarget.registerView || function(viewId, config) { adminTarget.viewRegistry[viewId] = config; };

  adminTarget.logger = adminTarget.logger || {
    info: function(view, msg) { console.log('[Baloa][View][' + view + '] ' + msg); },
    warn: function(view, msg) { console.warn('[Baloa][View][' + view + '] ' + msg); },
    error: function(view, msg) { console.error('[Baloa][View][' + view + '] ' + msg); },
    debug: function(view, msg) { if (window.BALOA_DEBUG) console.debug('[Baloa][View][' + view + '] ' + msg); }
  };

  adminTarget.viewHealth = adminTarget.viewHealth || {};
  adminTarget.errorStore = adminTarget.errorStore || [];

  // Audit utility: produces a report about registered views
  adminTarget.auditViews = adminTarget.auditViews || function() {
    var report = { total: 0, healthy: 0, failed: 0, views: {} };
    if (!adminTarget.viewRegistry) return report;
    var keys = Object.keys(adminTarget.viewRegistry);
    report.total = keys.length;
    keys.forEach(function(key) {
      var view = adminTarget.viewRegistry[key] || {};
      report.views[key] = {
        status: view.healthy ? 'OK' : 'FAILED',
        initialized: !!view.initialized,
        rendered: !!view.rendered,
        error: view.error ? String(view.error) : null
      };
      if (view.healthy) report.healthy++; else report.failed++;
    });
    if (adminTarget.logger && typeof adminTarget.logger.info === 'function') {
      try { adminTarget.logger.info('Core', 'Audit Report: ' + JSON.stringify(report, null, 2)); } catch (e) { /* ignore logging errors */ }
    }
    return report;
  };

  adminTarget.diagnostics = adminTarget.diagnostics || function() {
    return {
      registeredViews: Object.keys(adminTarget.viewRegistry),
      viewHealth: adminTarget.viewHealth,
      errors: adminTarget.errorStore
    };
  };

  window.BALOA_ViewHealth = adminTarget.viewHealth;
  window.BALOA_Diagnostics = function() {
    return {
      registry: adminTarget.viewRegistry ? Object.keys(adminTarget.viewRegistry) : [],
      health: adminTarget.viewHealth || {},
      errors: adminTarget.errorStore || [],
      audit: adminTarget.auditViews()
    };
  };
  window.BALOA_DEBUG = window.BALOA_DEBUG || false;
})();

// Baloa ActivateView Controller (integrates with View Registry)
(function () {
  window.admin = window.admin || {};
  var adminTarget = window.BALOA_Admin || window.admin;

  adminTarget.activateView = adminTarget.activateView || function(viewId) {
    var view = adminTarget.viewRegistry ? adminTarget.viewRegistry[viewId] : null;
    if (!view) {
      if (adminTarget.logger && typeof adminTarget.logger.error === 'function') {
        adminTarget.logger.error('Core', 'View not registered: ' + viewId);
      } else {
        console.error('[Baloa][View][Core] View not registered: ' + viewId);
      }
      return;
    }

    try {
      if (typeof view.init === 'function' && !view.initialized) {
        view.init();
        view.initialized = true;
        if (adminTarget.logger && typeof adminTarget.logger.info === 'function') adminTarget.logger.info(viewId, 'Initialized');
      }

      if (typeof view.validateDependencies === 'function' && !view.validateDependencies()) {
        view.healthy = false;
        if (adminTarget.logger && typeof adminTarget.logger.error === 'function') adminTarget.logger.error(viewId, 'Dependencies failed');
        adminTarget.viewHealth = adminTarget.viewHealth || {};
        adminTarget.viewHealth[viewId] = view.healthy;
        return;
      }

      if (typeof view.load === 'function') {
        view.load();
        view.loaded = true;
      }

      if (typeof view.render === 'function') {
        view.render();
        view.rendered = true;
        view.lastRender = Date.now();
      }

      view.healthy = true;
      adminTarget.viewHealth = adminTarget.viewHealth || {};
      adminTarget.viewHealth[viewId] = view.healthy;
    } catch (err) {
      view.healthy = false;
      adminTarget.viewHealth = adminTarget.viewHealth || {};
      adminTarget.viewHealth[viewId] = view.healthy;
      adminTarget.errorStore = adminTarget.errorStore || [];
      adminTarget.errorStore.push({ view: viewId, error: String(err) });
      if (adminTarget.logger && typeof adminTarget.logger.error === 'function') {
        adminTarget.logger.error(viewId, 'Activation error: ' + (err && err.message ? err.message : String(err)));
      } else {
        console.error('[Baloa][View][' + viewId + '] Activation error:', err);
      }
    }
  };

  document.addEventListener('baloa-module-changed', function(e) {
    var vid = e && e.detail;
    if (vid && vid !== 'html') {
      var viewExists = adminTarget.viewRegistry && adminTarget.viewRegistry[vid];
      if (viewExists) {
        try { adminTarget.activateView(vid); } catch (ignored) {}
      }
    }
  });
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
      var target = window.BALOA_Admin || window.admin;
      if (target && target.activateView) {
        var current = window.baloaDashboardState ? window.baloaDashboardState.activeModule : 'dashboard';
        // Si la vista está registrada, actívala; si es una sub-vista, activa el contenedor 'dashboard'
        if (target.viewRegistry && target.viewRegistry[current]) {
          target.activateView(current);
        } else {
          target.activateView('dashboard');
        }
      }
    }, 150);
  });
})();

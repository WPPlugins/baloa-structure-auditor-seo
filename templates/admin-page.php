<?php
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals
/**
 * Template: Admin Page - Dark Theme Dashboard
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$bsa_options = get_option( 'baloa_structure_auditor_seo_options', [] );
$bsa_theme   = $bsa_options['ui_theme'] ?? 'dark';
$bsa_is_premium = \BaloaStructureAuditorSEO\Core\Plugin::get_instance()->get_license()->is_premium();
?>
<div class="seoi-dashboard-root" data-theme="<?php echo esc_attr( $bsa_theme ); ?>"
     x-data="baloaDashboard">
<aside class="sidebar">
  <div class="logo">
    <div class="logo-icon" aria-hidden="true" style="width: 44px; height: 44px; background: transparent; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center;">
      <img src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/idle con marco.png' ); ?>" style="width: 100%; height: 100%; object-fit: contain;" alt="Baloa Owl Mascot" />
    </div>
    <div class="logo-text">
      <strong>BALOA</strong>
      <span>Structure Auditor</span>
    </div>
  </div>

  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'resumen' }" @click.prevent="activeModule = 'resumen'" data-module="resumen">
    <span class="nav-left"><span class="nav-icon">📊</span> Resumen</span>
  </a>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'sitemap' }" @click.prevent="activeModule = 'sitemap'" data-module="sitemap">
    <span class="nav-left"><span class="nav-icon">🗺️</span> Explorar Sitio</span>
  </a>
  <?php endif; ?>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'html' }" @click.prevent="activeModule = 'html'" data-module="html">
    <span class="nav-left"><span class="nav-icon">🔧</span> SEO Estructural</span>
    <span class="score-badge" :class="getBadgeClass('html')" x-text="getModuleScore('html')">—</span>
  </a>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'llms' }" @click.prevent="activeModule = 'llms'" data-module="llms">
    <span class="nav-left"><span class="nav-icon">🌐</span> GEO / LLMs</span>
    <span class="score-badge" :class="getBadgeClass('llms')" x-text="getModuleScore('llms')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'aeo' }" @click.prevent="activeModule = 'aeo'" data-module="aeo">
    <span class="nav-left"><span class="nav-icon">📝</span> AEO / Contenido</span>
    <span class="score-badge" :class="getBadgeClass('aeo')" x-text="getModuleScore('aeo')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'cwv' }" @click.prevent="activeModule = 'cwv'" data-module="cwv">
    <span class="nav-left"><span class="nav-icon">⚡</span> Core Web Vitals</span>
    <span class="score-badge" :class="getBadgeClass('cwv')" x-text="getModuleScore('cwv')">—</span>
  </a>
  <?php endif; ?>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'schema' }" @click.prevent="activeModule = 'schema'" data-module="schema">
    <span class="nav-left"><span class="nav-icon">🔗</span> Schema</span>
    <span class="score-badge" :class="getBadgeClass('schema')" x-text="getModuleScore('schema')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'metatags' }" @click.prevent="activeModule = 'metatags'" data-module="metatags">
    <span class="nav-left"><span class="nav-icon">🏷️</span> Metatags</span>
    <span class="score-badge" :class="getBadgeClass('metatags')" x-text="getModuleScore('metatags')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'links' }" @click.prevent="activeModule = 'links'" data-module="links">
    <span class="nav-left"><span class="nav-icon">🔗</span> Enlaces</span>
    <span class="score-badge" :class="getBadgeClass('links')" x-text="getModuleScore('links')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'images' }" @click.prevent="activeModule = 'images'" data-module="images">
    <span class="nav-left"><span class="nav-icon">🖼️</span> Imágenes</span>
    <span class="score-badge" :class="getBadgeClass('images')" x-text="getModuleScore('images')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'readability' }" @click.prevent="activeModule = 'readability'" data-module="readability">
    <span class="nav-left"><span class="nav-icon">📖</span> Legibilidad</span>
    <span class="score-badge" :class="getBadgeClass('readability')" x-text="getModuleScore('readability')">—</span>
  </a>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'keyword' }" @click.prevent="activeModule = 'keyword'" data-module="keyword">
    <span class="nav-left"><span class="nav-icon">⭐</span> EEAT</span>
    <span class="score-badge" :class="getBadgeClass('keyword')" x-text="getModuleScore('keyword')">—</span>
  </a>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'entities' }" @click.prevent="activeModule = 'entities'" data-module="entities">
    <span class="nav-left"><span class="nav-icon">🌳</span> Autoridad Temática</span>
    <span class="score-badge" :class="getBadgeClass('entities')" x-text="getModuleScore('entities')">—</span>
  </a>
  <?php endif; ?>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" :class="{ 'active': activeModule === 'recommendations' }" @click.prevent="activeModule = 'recommendations'" data-module="recommendations" style="border-left: 2px dashed var(--accent-purple);">
    <span class="nav-left"><span class="nav-icon">🧠</span> Recomendaciones IA</span>
    <span class="score-badge" style="background:var(--accent-purple); color:#fff" data-score-for="recommendations">✨</span>
  </a>
  <?php endif; ?>

  <div class="nav-divider"></div>

  <a class="nav-item" href="<?php echo esc_url( admin_url( 'admin.php?page=baloa-settings' ) ); ?>">
    <span class="nav-left"><span class="nav-icon">⚙️</span> Configuración</span>
  </a>
</aside>

<div class="main">
  <header class="topbar">
    <div class="url-input-wrap">
      <div class="baloa-scope-dropdown">
        <button type="button" id="baloa-scope-btn" class="scope-dropdown-trigger" aria-haspopup="true" aria-expanded="false">
          <span class="scope-icon">📄</span> <span class="scope-text">Esta página</span> <span class="scope-arrow">▼</span>
        </button>
        <div id="baloa-scope-menu" class="scope-dropdown-menu">
          <div class="scope-item active" data-scope="single" data-icon="📄">
            <span class="item-icon">📄</span>
            <div class="item-details">
              <strong>Esta página</strong>
              <span>Analiza solo la URL especificada</span>
            </div>
          </div>
          <?php if ( $bsa_is_premium ) : ?>
          <div class="scope-item" data-scope="sitemap" data-icon="🌐">
            <span class="item-icon">🌐</span>
            <div class="item-details">
              <strong>Sitio completo</strong>
              <span>Escanea todas las páginas del sitemap.xml ⏳</span>
            </div>
          </div>
          <?php endif; ?>
          <div class="scope-item" data-scope="posts" data-icon="📝">
            <span class="item-icon">📝</span>
            <div class="item-details">
              <strong>Últimos posts</strong>
              <span>Analiza las últimas 20 entradas locales</span>
            </div>
          </div>
          <div class="scope-item" data-scope="pages" data-icon="📑">
            <span class="item-icon">📑</span>
            <div class="item-details">
              <strong>Últimas páginas</strong>
              <span>Analiza las últimas 20 páginas estáticas</span>
            </div>
          </div>
        </div>
      </div>
      <input id="baloa-url-input" class="url-input" type="url" x-model="url" placeholder="https://tudominio.com/slug/" />
    </div>
    <button id="baloa-analyze-btn-dash" class="btn btn-primary" type="button">Analizar</button>
    <span id="baloa-last-analyzed" class="topbar-meta"></span>
    
    <?php if ( $bsa_is_premium ) : ?>
    <!-- Premium Export Dropdown -->
    <div class="baloa-export-dropdown-container" style="position: relative; display: inline-block;">
      <button type="button" class="btn btn-secondary" id="baloa-export-btn" disabled style="display: inline-flex; align-items: center; gap: 6px;">
        <span>⬆ Exportar</span>
        <span class="dropdown-caret" style="font-size: 9px; opacity: 0.7;">▼</span>
      </button>
      <div class="baloa-dropdown-menu" id="baloa-export-menu" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 6px; z-index: 1000; min-width: 220px;">
        <div class="baloa-dropdown-item" data-format="print">
          <span class="item-icon">📄</span>
          <div class="item-desc">
            <strong>Imprimir / Guardar PDF</strong>
            <span>Genera vista y abre impresión</span>
          </div>
        </div>
        <div class="baloa-dropdown-item" data-format="html">
          <span class="item-icon">🌐</span>
          <div class="item-desc">
            <strong>HTML Interactivo</strong>
            <span>Descarga el reporte completo</span>
          </div>
        </div>
        <div class="baloa-dropdown-item" data-format="action_plan">
          <span class="item-icon">⚡</span>
          <div class="item-desc">
            <strong>Plan de Acción (PDF)</strong>
            <span>Soluciones paso a paso</span>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
    
    <button type="button" class="btn btn-primary" id="baloa-compare-btn" disabled>⬆ Comparar</button>
  </header>

  <!-- Banner de Advertencia de Lote -->
  <div id="baloa-batch-warning-banner" class="baloa-warning-banner" style="display:none; margin: 10px 40px 0 40px;">
    <span class="warning-icon">⏳</span>
    <span class="warning-text">El escaneo masivo de sitio o recursos descubrirá y procesará múltiples páginas en lote. Esta acción requerirá un poco más de tiempo.</span>
  </div>

  <div class="content">
    <!-- VISTA: RESUMEN -->
    <div id="view-resumen" class="baloa-view" x-show="['html', 'keyword', 'schema', 'readability', 'metatags', 'llms', 'aeo', 'links', 'images', 'resumen'].includes(activeModule)">
      <div class="dash-kpis">
        <!-- 1. SEO Score -->
        <div class="kpi-card">
          <div class="kpi-title">SEO Score</div>
          <template x-if="isAnalyzing">
            <div style="display:contents;">
              <div class="baloa-skeleton baloa-skeleton-circle" style="margin-top: 12px; width: 80px; height: 80px; border-radius: 50%;"></div>
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 70px; margin: 16px auto 0; height: 14px;"></div>
            </div>
          </template>
          <template x-if="!isAnalyzing">
            <div style="display:contents;">
              <div class="score-circle-wrapper">
                <svg class="score-circle-svg" viewBox="0 0 90 90">
                  <circle class="score-circle-bg" cx="45" cy="45" r="40"></circle>
                  <circle class="score-circle-value" cx="45" cy="45" r="40"
                          :style="{ strokeDashoffset: globalScoreOffset, stroke: globalScoreColor }"
                          style="stroke-dasharray: 251.2; transition: stroke-dashoffset 1s ease;"></circle>
                </svg>
                <div class="score-circle-text">
                  <div class="score-circle-big" x-text="globalScore">—</div>
                  <div class="score-circle-small">/100</div>
                </div>
              </div>
              <div class="kpi-footer" :class="globalScore === '—' ? 'good' : (Number(globalScore) >= 80 ? 'good' : (Number(globalScore) >= 50 ? 'warning' : 'critical'))" x-text="globalScoreTier.label">Sin datos</div>
            </div>
          </template>
        </div>

        <!-- 2. Legibilidad -->
        <div class="kpi-card">
          <div class="kpi-title">Legibilidad</div>
          <template x-if="isAnalyzing">
            <div style="display:contents;">
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 50px; height: 32px; margin: 26px auto 26px;"></div>
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 70px; margin: 0 auto; height: 14px;"></div>
            </div>
          </template>
          <template x-if="!isAnalyzing">
            <div style="display:contents;">
              <div class="score-circle-text" style="position:relative; transform:none; top:0; left:0; margin-bottom:12px;">
                <div style="display:flex; align-items:baseline; justify-content:center; gap:4px">
                  <span class="score-circle-big" x-text="readabilityScore">—</span>
                  <span class="score-circle-small">/100</span>
                </div>
              </div>
              <div class="kpi-footer" :class="readabilityScore === '—' ? 'good' : (Number(readabilityScore) >= 80 ? 'good' : (Number(readabilityScore) >= 50 ? 'warning' : 'critical'))" x-text="readabilityScoreTier.label">Sin datos</div>
              <div class="sparkline" style="background:#f1f5f9; border-radius:4px; opacity:0.6"></div>
            </div>
          </template>
        </div>

        <?php if ( $bsa_is_premium ) : ?>
        <!-- 3. IA / Visibilidad -->
        <div class="kpi-card">
          <div class="kpi-title">IA / Visibilidad</div>
          <template x-if="isAnalyzing">
            <div style="display:contents;">
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 50px; height: 32px; margin: 26px auto 26px;"></div>
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 70px; margin: 0 auto; height: 14px;"></div>
            </div>
          </template>
          <template x-if="!isAnalyzing">
            <div style="display:contents;">
              <div class="score-circle-text" style="position:relative; transform:none; top:0; left:0; margin-bottom:12px;">
                <div style="display:flex; align-items:baseline; justify-content:center; gap:4px">
                  <span class="score-circle-big" x-text="aiScore">—</span>
                  <span class="score-circle-small">/100</span>
                </div>
              </div>
              <div class="kpi-footer" :class="aiScore === '—' ? 'warning' : (Number(aiScore) >= 80 ? 'good' : (Number(aiScore) >= 50 ? 'warning' : 'critical'))" x-text="aiScoreTier.label">Sin datos</div>
              <div class="sparkline" style="background:#f1f5f9; border-radius:4px; opacity:0.6"></div>
            </div>
          </template>
        </div>
        <?php endif; ?>

        <!-- 4. Problemas encontrados -->
        <div class="kpi-card" style="justify-content:flex-start">
          <div class="kpi-title" style="margin-bottom:0">Problemas encontrados</div>
          <template x-if="isAnalyzing">
            <div style="display:flex; flex-direction:column; gap:16px; margin-top:20px; width:100%;">
              <div style="display:flex; align-items:center; gap:8px;">
                <div class="baloa-skeleton" style="width:16px; height:16px; border-radius:50%; flex-shrink: 0;"></div>
                <div class="baloa-skeleton baloa-skeleton-text" style="width:70%; height:12px; margin:0;"></div>
              </div>
              <div style="display:flex; align-items:center; gap:8px;">
                <div class="baloa-skeleton" style="width:16px; height:16px; border-radius:50%; flex-shrink: 0;"></div>
                <div class="baloa-skeleton baloa-skeleton-text" style="width:60%; height:12px; margin:0;"></div>
              </div>
              <div style="display:flex; align-items:center; gap:8px;">
                <div class="baloa-skeleton" style="width:16px; height:16px; border-radius:50%; flex-shrink: 0;"></div>
                <div class="baloa-skeleton baloa-skeleton-text" style="width:50%; height:12px; margin:0;"></div>
              </div>
            </div>
          </template>
          <template x-if="!isAnalyzing">
            <div class="prob-stats-list" style="width:100%;">
              <div class="prob-stat-item">
                <div class="prob-stat-icon crit">!</div>
                <div class="prob-stat-val" x-text="countCrit">0</div>
                <span>Críticos</span>
              </div>
              <div class="prob-stat-item">
                <div class="prob-stat-icon warn">!</div>
                <div class="prob-stat-val" x-text="countWarn">0</div>
                <span>Advertencias</span>
              </div>
              <div class="prob-stat-item">
                <div class="prob-stat-icon pass">✓</div>
                <div class="prob-stat-val" x-text="countPass">0</div>
                <span>Correctos</span>
              </div>
            </div>
          </template>
        </div>

        <!-- 5. Tiempo estimado -->
        <div class="kpi-card" id="baloa-time-kpi-card" x-show="!(lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress)" style="background:#f8fafc; align-items:center; justify-content:center;">
          <template x-if="isAnalyzing">
            <div style="display:contents;">
              <div class="baloa-skeleton" style="width: 32px; height: 32px; border-radius: 50%; margin: 8px auto 12px;"></div>
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 80px; height: 28px; margin: 0 auto 12px;"></div>
              <div class="baloa-skeleton baloa-skeleton-text" style="width: 100px; height: 12px; margin: 0 auto 8px;"></div>
            </div>
          </template>
          <template x-if="!isAnalyzing">
            <div style="display:flex; flex-direction:column; align-items:center;">
              <div class="time-kpi-icon">🕒</div>
              <div class="time-kpi-val"><span x-text="timeEst">0</span> <span style="font-size: 13px; font-weight: 500;">min</span></div>
              <div class="time-kpi-sub">para resolver todo</div>
              <?php if ( $bsa_is_premium ) : ?>
              <button type="button" id="baloa-action-plan-btn" class="btn-action-light">Ver plan de acción</button>
              <?php endif; ?>
            </div>
          </template>
        </div>

        <!-- 5 (ALT). Estado de WordPress -->
        <div class="kpi-card" id="baloa-wp-kpi-card" x-show="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress" style="display:none; align-items:center; justify-content:center; background:rgba(79, 142, 247, 0.05); border-color:rgba(79, 142, 247, 0.15);">
          <div class="wp-kpi-icon" style="font-size:24px; margin-bottom:8px;">🌐</div>
          <div class="wp-kpi-title" style="font-size:13px; font-weight:700; color:var(--text-primary); margin-bottom:4px;">Sitio WordPress</div>
          <div class="wp-kpi-val" :style="{ color: wpScoreAvg !== null ? wpScoreAvgTier.color : 'var(--text-muted)' }" style="font-size:28px; font-weight:800; text-align:center;" x-text="wpScoreAvg !== null ? wpScoreAvg : '—'">—</div>
          <div class="wp-kpi-sub" :style="{ color: wpScoreAvg !== null ? wpScoreAvgTier.color : 'var(--text-muted)' }" style="text-align:center; font-size:11px;" x-text="wpScoreAvg !== null ? wpScoreAvgTier.label : 'Analizando contenido...'">Cargando contenido...</div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title" id="baloa-prob-section-title">Problemas por Prioridad: Resumen General</div>
      </div>

      <!-- NUEVO: Barra de Búsqueda y Filtros de Problemas -->
      <div class="baloa-problems-filter-bar">
        <div class="filter-chips">
          <button type="button" class="filter-chip" :class="{ 'active': activeSeverity === 'all' }" @click="activeSeverity = 'all'">
            Todos <span class="chip-count" x-text="globalProblems.length">0</span>
          </button>
          <button type="button" class="filter-chip chip-crit" :class="{ 'active': activeSeverity === 'critical' }" @click="activeSeverity = 'critical'">
            Críticos <span class="chip-count" x-text="countCrit">0</span>
          </button>
          <button type="button" class="filter-chip chip-warn" :class="{ 'active': activeSeverity === 'warning' }" @click="activeSeverity = 'warning'">
            Advertencias <span class="chip-count" x-text="countWarn">0</span>
          </button>
          <button type="button" id="btn-autofix-all-problems" class="filter-chip" 
                  x-show="lastDashboardResult && globalProblems.filter(p => p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present').length > 0"
                  style="background: rgba(16, 185, 129, 0.1); color: var(--green); border-color: rgba(16, 185, 129, 0.2); margin-left: 8px;"
                  x-text="'✨ Aplicar todos los Auto-fixes (' + globalProblems.filter(p => p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present').length + ')'">
            ✨ Aplicar todos los Auto-fixes
          </button>
        </div>
        <div class="problems-search-wrap">
          <span class="search-icon" aria-hidden="true">🔍</span>
          <input type="text" id="baloa-problems-search" placeholder="Buscar problema..." x-model="activeSearch" />
          <button type="button" id="baloa-search-clear" class="search-clear-btn" x-show="activeSearch" @click="activeSearch = ''" title="Limpiar búsqueda">&times;</button>
        </div>
      </div>

      <!-- Contenedor con Scroll para la Lista de Problemas -->
      <div class="baloa-problems-scroll-container">
        <div id="baloa-problems-list">
          <template x-if="!lastDashboardResult">
            <div style="text-align:center; color:var(--text-muted); padding:40px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
              Ingresa una URL y presiona analizar.
            </div>
          </template>
          <template x-if="lastDashboardResult && filteredProblems.length === 0">
            <div style="text-align:center;color:var(--green);padding:40px; background:var(--bg-card); border-radius:12px; border:1px solid var(--border);">🚀 ¡Felicidades! Tu estructura es perfecta y no hay problemas.</div>
          </template>
          <template x-if="lastDashboardResult && filteredProblems.length > 0">
            <div>
              <template x-for="(c, index) in filteredProblems" :key="(c.id || 'problem') + '-' + index">
                <div class="problem-card" :class="c.severity === 'critical' ? 'prob-card-crit' : 'prob-card-warn'">
                  <div class="prob-left-col">
                    <div class="prob-icon-box" :class="c.severity === 'critical' ? 'crit' : 'warn'" x-text="c.severity === 'critical' ? '</>' : '⚠'"></div>
                    <div class="prob-label-badge" :class="c.severity === 'critical' ? 'crit' : 'warn'" x-text="c.severity === 'critical' ? 'Crítico' : 'Advertencia'"></div>
                  </div>
                  <div class="prob-content">
                    <div class="prob-title" x-text="c.title || c.id || '—'"></div>
                    <div class="prob-desc" x-text="c.recommendation || c.why || 'Se detectó un problema en este check.'"></div>
                    <template x-if="c.context && c.context.allow_directives">
                      <div class="prob-directives-box" style="margin-top:10px;">
                        <label style="display:block;font-size:12px;font-weight:700;color:var(--text-secondary);margin-bottom:6px;">📋 Directivas Allow para copiar en robots.txt:</label>
                        <textarea readonly style="width:100%;height:140px;padding:10px;font-family:monospace;font-size:12px;background:var(--bg-secondary);color:var(--text-primary);border:1px solid var(--border);border-radius:6px;resize:vertical;" onclick="this.select()" x-text="c.context.allow_directives"></textarea>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Haz clic en el textarea para seleccionar todo el contenido y luego Ctrl+C para copiar.</div>
                      </div>
                    </template>
                    <div class="prob-badges">
                      <span class="prob-badge">SEO Impacto: <strong :class="getHeuristics(c).seo_impact === 'Alto' ? 'red' : 'orange'" x-text="getHeuristics(c).seo_impact"></strong></span>
                      <span class="prob-badge">IA Visibilidad: <strong :class="getHeuristics(c).ai_impact === 'Alta' ? 'red' : (getHeuristics(c).ai_impact === 'Media' ? 'orange' : 'green')" x-text="getHeuristics(c).ai_impact"></strong></span>
                      <span class="prob-badge" style="color:var(--text-muted)" x-text="'⏱ Tiempo: ' + getHeuristics(c).tiempo_min + ' min'"></span>
                    </div>
                  </div>
                  <div class="prob-divider"></div>
                  <div class="prob-right">
                    <div class="why-box">
                      <div class="why-box-title">¿Por qué es importante?</div>
                      <div class="why-box-text" x-text="c.why || 'Mejora la experiencia y lectura de bots.'"></div>
                      <button type="button" class="btn-sol" :data-id="c.id" :data-module="c.module" :data-url="url || BALOA.post_url" :data-desc="c.recommendation || c.why">Ver solución</button>
                      <a :href="'admin.php?page=baloa-glossary#term-' + c.id" class="btn-sol btn-glossary-link" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 4px;">Ver en Glosario 📖</a>
                      <template x-if="isLocalSite && c.supports_autofix === true && BALOA.is_premium">
                        <button type="button" class="btn-autofix" :data-id="c.id" :data-module="c.module" :data-url="url || BALOA.post_url">Auto-fix</button>
                      </template>
                    </div>
                  </div>
                </div>
              </template>
            </div>
          </template>
        </div>
      </div>

      <!-- NUEVO: Panel de SEO Estructural (Visible solo para HTML) -->
      <div id="baloa-structural-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>🔧</span> Mapa Jerárquico y Densidad Semántica
        </h3>
        <div class="structural-preview-grid" style="display:grid; grid-template-columns: 1fr 2fr; gap:20px; min-height: 250px;">
          <!-- Columna Izquierda: Densidad de Etiquetas Semánticas -->
          <div class="semantic-gauge-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Densidad de Marcado Semántico</div>
            
            <div class="gauge-container" style="position:relative; width:120px; height:120px;">
              <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="var(--border)" stroke-width="2.5" />
                <path id="baloa-semantic-gauge-path" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#06b6d4" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;" />
              </svg>
              <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:24px; font-weight:800; color:var(--text-primary);">
                <span id="baloa-semantic-ratio-val">0</span><span style="font-size:12px; color:var(--text-muted);">%</span>
              </div>
            </div>
            
            <div style="font-size:12px; color:var(--text-secondary); margin-top:16px;" id="baloa-semantic-ratio-desc">
              Analizando contenedores semánticos...
            </div>
          </div>
          
          <!-- Columna Derecha: Árbol de Encabezados (Outline) -->
          <div class="headings-tree-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Esquema de Encabezados (Heading Outline)</div>
            <div id="baloa-headings-tree-container" style="flex-grow:1; overflow-y:auto; max-height:220px; padding:8px 0; display:flex; flex-direction:column; gap:8px; font-family:var(--font-mono);">
              <!-- Renderizado dinámico -->
            </div>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de Google SERP Preview (Visible solo para Metatags) -->
      <div id="baloa-serp-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>🔍</span> Simulador Google SERP e Indexabilidad
        </h3>
        
        <div class="serp-preview-grid" style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">
          <!-- Columna Izquierda: Simulador Google SERP -->
          <div class="google-serp-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
              <span style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Vista Previa de Google</span>
              <div class="serp-tabs" style="display:flex; gap:6px;">
                <button type="button" class="serp-tab active" data-device="desktop" style="background:var(--bg-primary); color:var(--text-primary); border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">💻 Escritorio</button>
                <button type="button" class="serp-tab" data-device="mobile" style="background:var(--bg-primary); color:var(--text-muted); border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">📱 Móvil</button>
              </div>
            </div>

            <!-- Simulador de Snippet de Google -->
            <div id="baloa-google-snippet-box" class="google-desktop-view" style="background:#ffffff; color:#1a0dab; font-family:arial, sans-serif; padding:16px; border-radius:6px; border:1px solid #dadce0; max-width:600px; line-height:1.4;">
              <!-- URL verde/gris de Google -->
              <div class="google-url-line" style="color:#202124; font-size:12px; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                <span class="google-domain">tudominio.com</span> <span style="color:#70757a;" class="google-slug">› post-slug</span>
              </div>
              <!-- Título Azul -->
              <h3 class="google-title-line" style="color:#1a0dab; font-size:20px; font-weight:normal; margin:0 0 6px 0; text-decoration:none; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; cursor:pointer;">
                Título de la página - Marca
              </h3>
              <!-- Meta Descripción -->
              <div class="google-desc-line" style="color:#4d5156; font-size:14px; word-wrap:break-word;">
                Meta descripción optimizada de la página que explica detalladamente el contenido...
              </div>
            </div>
          </div>
          
          <!-- Columna Derecha: Estado de Indexabilidad -->
          <div class="indexability-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:16px;">Salud de Indexación</div>
            <div style="display:flex; flex-direction:column; gap:12px;" id="baloa-indexability-status-list">
              <!-- Renderizado dinámico -->
            </div>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de Schema Preview (Visible solo para Schema) -->
      <div id="baloa-schema-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>🔗</span> Visor de Entidades Schema y Elegibilidad Rich Results
        </h3>
        
        <div class="schema-preview-grid" style="display:grid; grid-template-columns:2fr 1fr; gap:20px; min-height: 250px;">
          <!-- Columna Izquierda: Visor Interactivo JSON-LD -->
          <div class="schema-json-visualizer-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Estructura de Entidades JSON-LD</div>
            <div id="baloa-schema-entities-tree" style="flex-grow:1; overflow-y:auto; max-height:240px; padding:10px; background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; font-family:var(--font-mono); font-size:12px; line-height:1.5; color:var(--text-primary);">
              <!-- Renderizado interactivo -->
            </div>
          </div>
          
          <!-- Columna Derecha: Elegibilidad de Google -->
          <div class="schema-eligibility-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:16px;">Elegibilidad en Google</div>
            <div style="display:flex; flex-direction:column; gap:12px;" id="baloa-schema-eligibility-list">
              <!-- Renderizado dinámico -->
            </div>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de Legibilidad Preview (Visible solo para Readability) -->
      <div id="baloa-readability-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
          <span style="display:flex; align-items:center; gap:8px;"><span>📖</span> Asistente de Legibilidad y Ortografía</span>
          <!-- Selector rápido de posts -->
          <div style="font-size:12px; font-weight:normal; display:flex; align-items:center; gap:6px;">
            <span style="color:var(--text-muted);">Analizar contenido local:</span>
            <select id="baloa-readability-post-select" style="background:var(--bg-secondary); color:var(--text-primary); border:1px solid var(--border); border-radius:4px; padding:4px 8px; font-size:12px; cursor:pointer;">
              <option value="">Cargando entradas...</option>
            </select>
          </div>
        </h3>
        
        <div class="readability-preview-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:16px;">
          <!-- Columna Izquierda: Auditoría de Ortografía y Gramática (LanguageTool) -->
          <div class="readability-spelling-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Alertas Ortográficas y Estilo</div>
            <div id="baloa-spelling-suggestions-list" style="flex-grow:1; overflow-y:auto; max-height:220px; display:flex; flex-direction:column; gap:10px;">
              <!-- Se renderiza dinámicamente -->
              <div style="color:var(--text-muted); font-size:12px; font-style:italic;">Realizando análisis ortográfico gratuito...</div>
            </div>
          </div>
          
          <!-- Columna Derecha: Owl AI Readability Improver -->
          <div class="readability-ai-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Owl AI Readability Improver</div>
            
            <div style="font-size:11px; color:var(--text-secondary); line-height:1.4;">
              Pega un párrafo complejo o con mala legibilidad detectado en la página para optimizarlo y adaptarlo con Inteligencia Artificial.
            </div>
            
            <textarea id="baloa-ai-readability-input" style="width:100%; height:80px; padding:8px; background:var(--bg-primary); border:1px solid var(--border); border-radius:4px; font-size:12px; color:var(--text-primary); resize:vertical;" placeholder="Introduce el párrafo aquí..."></textarea>
            
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <button type="button" id="baloa-ai-readability-btn" class="btn btn-primary" style="font-size:11px; padding:6px 12px;">✨ Optimizar con IA</button>
              <span id="baloa-ai-readability-status" style="font-size:11px; color:var(--text-muted);"></span>
            </div>
            
            <div id="baloa-ai-readability-result-box" style="display:none; background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:12px; font-size:12px; font-family:monospace; line-height:1.4; color:var(--text-primary);">
              <strong>Sugerencia de la IA:</strong>
              <p id="baloa-ai-readability-result-text" style="margin:6px 0 0 0; color:var(--green); white-space:pre-wrap;"></p>
            </div>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de Social Preview (Visible solo para Metatags) -->
      <div id="baloa-social-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>📱</span> Previsualización en Redes Sociales
        </h3>
        
        <div class="social-preview-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px;">
          <!-- Facebook Card -->
          <div class="facebook-mockup" style="background:#18191a; border:1px solid #3e4042; border-radius:8px; overflow:hidden; font-family:Helvetica, Arial, sans-serif; color:#e4e6eb; max-width:500px; margin:0 auto; width:100%;">
            <div style="padding:12px; display:flex; align-items:center; gap:8px; border-bottom:1px solid #2f3031;">
              <div style="width:36px; height:36px; border-radius:50%; background:#3a3b3c; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:14px; color:#fff;">B</div>
              <div>
                <div style="font-size:14px; font-weight:bold; color:#e4e6eb;">Tu Marca</div>
                <div style="font-size:12px; color:#b0b3b8;">Publicidad / Recomendado</div>
              </div>
            </div>
            <div style="padding:12px; font-size:14px; line-height:1.4;" class="fb-post-text">Échale un vistazo a nuestro nuevo artículo...</div>
            <div class="fb-preview-img-box" style="height:200px; background:#242526; display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative;">
              <img class="fb-preview-img" src="" style="width:100%; height:100%; object-fit:cover; display:none;" />
              <div class="fb-preview-placeholder" style="color:#8a8d91; font-size:12px;">Sin imagen destacada (Falta og:image)</div>
            </div>
            <div style="padding:12px; background:#242526; border-top:1px solid #3e4042;">
              <div class="fb-preview-domain" style="font-size:12px; color:#b0b3b8; text-transform:uppercase; margin-bottom:4px;">TUDOMINIO.COM</div>
              <div class="fb-preview-title" style="font-size:16px; font-weight:bold; color:#e4e6eb; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Título del Post (og:title)</div>
              <div class="fb-preview-desc" style="font-size:13px; color:#b0b3b8; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.3;">Descripción corta del post. Optimiza el texto en la etiqueta og:description.</div>
            </div>
          </div>
          
          <!-- Twitter/X Card -->
          <div class="twitter-mockup" style="background:#000000; border:1px solid #2f3336; border-radius:12px; overflow:hidden; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#e7e9ea; max-width:500px; margin:0 auto; width:100%;">
            <div style="padding:12px; display:flex; align-items:center; gap:8px;">
              <div style="width:36px; height:36px; border-radius:50%; background:#2f3336; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:14px; color:#fff;">𝕏</div>
              <div>
                <div style="font-size:14px; font-weight:bold; color:#e7e9ea; display:flex; align-items:center; gap:4px;">Tu Cuenta <span style="font-size:12px; color:#71767b; font-weight:normal;">@tu_cuenta</span></div>
                <div style="font-size:12px; color:#71767b;">Ahora</div>
              </div>
            </div>
            <div style="padding:12px; padding-top:0; font-size:14px; line-height:1.4;" class="tw-post-text">Aquí un adelanto de nuestro contenido...</div>
            <div style="margin:12px; margin-top:0; border:1px solid #2f3336; border-radius:16px; overflow:hidden;">
              <div class="tw-preview-img-box" style="height:180px; background:#16181c; display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative; border-bottom:1px solid #2f3336;">
                <img class="tw-preview-img" src="" style="width:100%; height:100%; object-fit:cover; display:none;" />
                <div class="tw-preview-placeholder" style="color:#71767b; font-size:12px;">Falta twitter:image / og:image</div>
              </div>
              <div style="padding:12px; background:#000000;">
                <div class="tw-preview-domain" style="font-size:12px; color:#71767b; margin-bottom:2px;">tudominio.com</div>
                <div class="tw-preview-title" style="font-size:14px; font-weight:bold; color:#e7e9ea; margin-bottom:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Título del Post (twitter:title)</div>
                <div class="tw-preview-desc" style="font-size:13px; color:#71767b; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.3;">Descripción en twitter:description.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de Enlaces Preview (Visible solo para Links) -->
      <div id="baloa-links-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>🔗</span> Inventario de Enlaces e Indicadores de Anclas
        </h3>
        <div class="links-preview-grid" style="display:grid; grid-template-columns:1.8fr 1.2fr; gap:20px; min-height: 250px;">
          <!-- Columna Izquierda: Tabla Inventario de Enlaces -->
          <div class="links-inventory-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
              <span style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Inventario de Enlaces Detectados</span>
              <span style="font-size:11px; color:var(--text-muted); font-weight:600;" id="baloa-links-total-summary">0 enlaces en total</span>
            </div>
            <div style="flex-grow:1; overflow-y:auto; max-height:260px;">
              <table style="width:100%; border-collapse:collapse; font-size:12px; text-align:left;" id="baloa-links-inventory-table">
                <thead>
                  <tr style="border-bottom:1px solid var(--border); color:var(--text-muted); font-weight:600;">
                    <th style="padding:8px 4px;">Texto Ancla</th>
                    <th style="padding:8px 4px;">Tipo</th>
                    <th style="padding:8px 4px;">Destino</th>
                    <th style="padding:8px 4px; text-align:center;">Estado HTTP</th>
                  </tr>
                </thead>
                <tbody id="baloa-links-inventory-tbody" style="color:var(--text-primary);">
                  <!-- Dinámico -->
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- Columna Derecha: Salud de Textos Ancla (Alertas y Alternativas) -->
          <div class="links-health-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:16px;">Salud de Textos Ancla</div>
            <div style="flex-grow:1; overflow-y:auto; max-height:260px; display:flex; flex-direction:column; gap:12px;" id="baloa-links-health-list">
              <!-- Dinámico -->
            </div>
          </div>
      </div>
    </div> <!-- /baloa-links-preview-panel -->

      <!-- NUEVO: Panel de Imágenes Preview (Visible solo para Images) -->
      <div id="baloa-images-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>🖼️</span> Biblioteca de Imágenes Auditada y Optimización CLS/LCP
        </h3>
        <div class="images-preview-grid" style="display:grid; grid-template-columns:1.8fr 1.2fr; gap:20px; min-height: 250px;">
          <!-- Columna Izquierda: Tabla Biblioteca de Imágenes -->
          <div class="images-library-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
              <span style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Galería de Imágenes de la Página</span>
              <span style="font-size:11px; color:var(--text-muted); font-weight:600;" id="baloa-images-total-summary">0 imágenes en total</span>
            </div>
            <div style="flex-grow:1; overflow-y:auto; max-height:280px;">
              <table style="width:100%; border-collapse:collapse; font-size:12px; text-align:left;" id="baloa-images-library-table">
                <thead>
                  <tr style="border-bottom:1px solid var(--border); color:var(--text-muted); font-weight:600;">
                    <th style="padding:8px 4px; width:50px;">Miniatura</th>
                    <th style="padding:8px 4px;">Texto Alt</th>
                    <th style="padding:8px 4px;">Atributos (Lazy / WebP / CLS)</th>
                    <th style="padding:8px 4px; text-align:center;">Solución</th>
                  </tr>
                </thead>
                <tbody id="baloa-images-library-tbody" style="color:var(--text-primary);">
                  <!-- Dinámico -->
                </tbody>
              </table>
            </div>
          </div>
          
          <!-- Columna Derecha: Indicadores LCP & CLV -->
          <div class="images-optimization-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:16px;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Indicadores de Carga Crítica</div>
            
            <!-- Diagnóstico LCP -->
            <div class="opt-indicator-item" style="border:1px solid var(--border); border-radius:6px; padding:12px; background:var(--bg-primary);">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <strong style="font-size:12px; color:var(--text-primary);">Pre-carga de Banner (LCP)</strong>
                <span id="baloa-images-lcp-status" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">Analizando...</span>
              </div>
              <p style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;" id="baloa-images-lcp-desc">
                Comprobando el estado de lazy-loading de la primera imagen de la página.
              </p>
            </div>

            <!-- Diagnóstico CLS (Layout Shift) -->
            <div class="opt-indicator-item" style="border:1px solid var(--border); border-radius:6px; padding:12px; background:var(--bg-primary);">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                <strong style="font-size:12px; color:var(--text-primary);">Estabilidad del Diseño (CLS)</strong>
                <span id="baloa-images-cls-status" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">Analizando...</span>
              </div>
              <p style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;" id="baloa-images-cls-desc">
                Comprobando la presencia de dimensiones width/height o aspect-ratio.
              </p>
            </div>
          </div>
      </div>
    </div> <!-- /baloa-images-preview-panel -->

      <!-- NUEVO: Panel de Keyword/EEAT (Visible solo para Keyword) -->
      <div id="baloa-keyword-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>⭐</span> Distribución de Palabra Clave y Densidad Semántica
        </h3>
        
        <div class="keyword-preview-grid" style="display:grid; grid-template-columns:1.2fr 0.8fr; gap:20px; min-height:220px;">
          <!-- Columna Izquierda: Checklist de Ubicaciones -->
          <div class="keyword-placements-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Ubicaciones Estratégicas (Checklist SEO)</div>
            <div id="baloa-keyword-placements-list" style="display:flex; flex-direction:column; gap:10px;">
              <!-- Dinámico -->
            </div>
          </div>
          
          <!-- Columna Derecha: Densidad de la Keyword -->
          <div class="keyword-density-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Densidad de Palabra Clave</div>
            
            <div class="density-gauge-container" style="position:relative; width:110px; height:110px;">
              <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
                <circle class="score-circle-bg" cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
                <circle id="baloa-keyword-density-circle" cx="18" cy="18" r="16" fill="none" stroke="#eab308" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
              </svg>
              <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:20px; font-weight:800; color:var(--text-primary);">
                <span id="baloa-keyword-density-val">0.0</span><span style="font-size:10px; color:var(--text-muted);">%</span>
              </div>
            </div>
            
            <div id="baloa-keyword-density-status" style="font-size:12px; font-weight:bold; margin-top:10px; color:var(--text-primary);">Analizando...</div>
            <div id="baloa-keyword-density-desc" style="font-size:11px; color:var(--text-secondary); margin-top:4px;">Calculando proporción en base al volumen total de palabras.</div>
          </div>
        </div>
      </div>

      <!-- Panel de GEO / LLMs (Visible solo para LLMs) -->
      <div x-show="activeModule === 'llms'" style="margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>🌐</span> Visibilidad ante Motores de Respuesta de IA (GEO / LLMs)
        </h3>
        
        <div class="llms-preview-grid" style="display:grid; grid-template-columns:1.2fr 0.8fr; gap:20px; min-height:220px;">
          <!-- Columna Izquierda: Simulador de Mención por IA -->
          <div class="llms-simulator-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Simulación de Citación en ChatGPT / Gemini</div>
            
            <div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:16px; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto; line-height:1.6; color:var(--text-primary);">
              <div style="display:flex; align-items:center; gap:6px; font-size:11px; color:var(--text-muted); margin-bottom:10px;">
                <span>🤖</span> Respuesta generada por el buscador de IA:
              </div>
              <p style="font-size:13px; margin:0;" x-html="llmsSimulatedAnswer || 'Generando respuesta semántica...'"></p>
              <div style="margin-top:12px; padding-top:10px; border-top:1px solid var(--border); font-size:11px; display:flex; gap:10px;" x-html="llmsCitations"></div>
            </div>
          </div>
          
          <!-- Columna Derecha: Estado de Robots.txt y llms.txt -->
          <div class="llms-status-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:16px;">
            <div>
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Acceso de Agentes de IA (Robots.txt)</div>
              <div style="display:flex; flex-direction:column; gap:8px;">
                <template x-for="bot in llmsBots">
                  <div style="display:flex; align-items:center; justify-content:space-between; padding:6px 0; border-bottom:1px solid var(--border); font-size:12px;">
                    <span x-text="bot.name"></span>
                    <span :style="bot.style" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;" x-text="bot.label"></span>
                  </div>
                </template>
              </div>
            </div>

            <div style="border-top:1px solid var(--border); padding-top:12px;">
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Archivos de Visibilidad (GEO Spec)</div>
              <div style="display:flex; flex-direction:column; gap:8px;">
                <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px;">
                  <span>Estatuto /llms.txt</span>
                  <span :style="llmsTxtFound ? 'background:#e2fcdb; color:#1e5a14; border:1px solid #c2f5b5;' : 'background:#fee2e2; color:#991b1b; border:1px solid #fecaca;'" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;" x-text="llmsTxtFound ? 'Encontrado' : 'Ausente'">—</span>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px;">
                  <span>Índice /llms-full.txt</span>
                  <span :style="llmsFullTxtFound ? 'background:#e2fcdb; color:#1e5a14; border:1px solid #c2f5b5;' : 'background:rgba(245,158,11,0.1); color:var(--orange); border:1px solid rgba(245,158,11,0.2);'" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;" x-text="llmsFullTxtFound ? 'Encontrado' : 'Ausente (Opcional)'">—</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Panel de AEO / Contenido (Visible solo para AEO) -->
      <div x-show="activeModule === 'aeo'" style="margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>📝</span> Visibilidad en Fragmentos Destacados y Motores de Respuesta (AEO)
        </h3>
        
        <div class="aeo-preview-grid" style="display:grid; grid-template-columns:1.2fr 0.8fr; gap:20px; min-height:220px;">
          <!-- Columna Izquierda: Simulador de Featured Snippet (Google AI Overviews / Featured Snippet) -->
          <div class="aeo-simulator-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <span style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Simulación de Fragmento Destacado</span>
              <div class="aeo-serp-tabs" style="display:flex; gap:6px;">
                <button type="button" class="aeo-serp-tab" :class="{ 'active': aeoDevice === 'desktop' }" @click="aeoDevice = 'desktop'" :style="{ background: aeoDevice === 'desktop' ? 'var(--bg-secondary)' : 'var(--bg-primary)', color: aeoDevice === 'desktop' ? 'var(--text-primary)' : 'var(--text-muted)' }" style="border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">💻 Escritorio</button>
                <button type="button" class="aeo-serp-tab" :class="{ 'active': aeoDevice === 'mobile' }" @click="aeoDevice = 'mobile'" :style="{ background: aeoDevice === 'mobile' ? 'var(--bg-secondary)' : 'var(--bg-primary)', color: aeoDevice === 'mobile' ? 'var(--text-primary)' : 'var(--text-muted)' }" style="border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">📱 Móvil</button>
              </div>
            </div>
            
            <div style="margin-top: 8px;" x-html="aeoSnippetHtml"></div>
          </div>
          
          <!-- Columna Derecha: Indicadores y Preguntas Detectadas -->
          <div class="aeo-status-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:16px;">
            <div>
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Salud del Contenido AEO</div>
              <div style="display:flex; flex-direction:column; gap:12px;">
                <!-- Schema FAQ / Q&A -->
                <div style="border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                  <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px; margin-bottom:4px;">
                    <strong>Schema FAQ / Q&A</strong>
                    <span :style="aeoFaqStatus.style" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;" x-text="aeoFaqStatus.label">—</span>
                  </div>
                  <p style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;" x-text="aeoFaqDesc">Comprobando datos estructurados...</p>
                </div>
                
                <!-- Oraciones Definitorias -->
                <div style="border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                  <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px; margin-bottom:4px;">
                    <strong>Oraciones Definitorias</strong>
                    <span :style="aeoDefStatus.style" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;" x-text="aeoDefStatus.label">—</span>
                  </div>
                  <p style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;" x-text="aeoDefDesc">Buscando oraciones de definición...</p>
                </div>

                <!-- Listas de Respuesta -->
                <div style="padding-bottom: 4px;">
                  <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px; margin-bottom:4px;">
                    <strong>Listas de Respuesta</strong>
                    <span :style="aeoListStatus.style" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;" x-text="aeoListStatus.label">—</span>
                  </div>
                  <p style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;" x-text="aeoListDesc">Buscando listas estructuradas...</p>
                </div>
              </div>
            </div>

            <div style="border-top:1px solid var(--border); padding-top:12px; flex-grow:1; display:flex; flex-direction:column;">
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:8px;">Pares Pregunta-Respuesta (DOM)</div>
              <div style="overflow-y:auto; max-height:140px; display:flex; flex-direction:column; gap:8px;">
                <template x-if="aeoQaPairs.length === 0">
                  <div style="color:var(--text-muted); font-size:12px; font-style:italic;">No se detectaron pares de pregunta-respuesta explícitos en el DOM (H2-H4 seguidos de párrafo).</div>
                </template>
                <template x-for="(pair, idx) in aeoQaPairs">
                  <div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:10px; font-size:12px;">
                    <div style="font-weight:bold; color:var(--text-primary); margin-bottom:4px;" x-text="'Q: ' + pair.question"></div>
                    <div style="color:var(--text-muted);" x-text="'A: ' + pair.answer + '...'"></div>
                  </div>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="split-bottom">
        <div class="qw-card">
          <div class="qw-header" style="justify-content: space-between; display: flex; width: 100%; align-items: center;">
            <div style="display:flex; align-items:center; gap:8px;">
              <span class="qw-icon" x-text="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress ? '🌐' : '⚡'">⚡</span> 
              <span x-text="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress ? 'Optimizador de Contenido WP' : 'Quick wins'">Quick wins</span> (<span x-text="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress ? (wpActiveTab === 'posts' ? wpPosts : wpPages).length : quickWins.length">0</span>)
            </div>
            <div class="wp-toggle-group" x-show="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress" style="display:none; gap:6px;">
              <button type="button" class="wp-toggle-btn" :class="{ 'active': wpActiveTab === 'posts' }" @click="wpActiveTab = 'posts'">Entradas</button>
              <button type="button" class="wp-toggle-btn" :class="{ 'active': wpActiveTab === 'pages' }" @click="wpActiveTab = 'pages'">Páginas</button>
            </div>
          </div>
          <div class="qw-list" id="baloa-qw-list">
            <!-- WordPress content list -->
            <template x-if="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress">
              <div style="display:flex; flex-direction:column; gap:12px; width:100%;">
                <template x-if="(wpActiveTab === 'posts' ? wpPosts : wpPages).length === 0">
                  <div style="color:var(--text-muted); font-size:13px">Sin contenido reciente encontrado.</div>
                </template>
                <template x-for="(item, index) in (wpActiveTab === 'posts' ? wpPosts : wpPages)" :key="item.url || index">
                  <div class="wp-post-item">
                    <div class="wp-post-title" :title="item.title" x-text="item.title"></div>
                    <div class="wp-post-meta">
                      <template x-if="item.score === undefined || item.score === null">
                        <span class="wp-post-score score-none">⏳</span>
                      </template>
                      <template x-if="item.score !== undefined && item.score !== null">
                        <span class="wp-post-score" :class="item.score >= 80 ? 'score-good' : (item.score >= 40 ? 'score-mid' : 'score-bad')" x-text="item.score"></span>
                      </template>
                      <?php if ( $bsa_is_premium ) : ?>
                        <template x-if="item.score === undefined || item.score === null">
                          <button type="button" class="wp-post-btn-autofix" disabled style="opacity: 0.5;">Analizando...</button>
                        </template>
                        <template x-if="item.score !== undefined && item.score !== null">
                          <div style="display:contents;">
                            <template x-if="wpIsLocal">
                              <div style="display:contents;">
                                <template x-if="getFixableCount(item) > 0">
                                  <button type="button" class="wp-post-btn-autofix btn-trigger-wp-autofix" :data-index="index" :data-type="wpActiveTab" x-text="'Auto-fix (' + getFixableCount(item) + ')'"></button>
                                </template>
                                <template x-if="getFixableCount(item) === 0">
                                  <button type="button" class="wp-post-btn-autofix" disabled style="background: rgba(34, 197, 94, 0.15); color: var(--green); border: 1px solid rgba(34, 197, 94, 0.25);">✓ Optimizado</button>
                                </template>
                              </div>
                            </template>
                            <template x-if="!wpIsLocal">
                              <span style="font-size:11px; color:var(--text-muted);">Externo (Solo lectura)</span>
                            </template>
                          </div>
                        </template>
                      <?php else : ?>
                        <template x-if="item.score === undefined || item.score === null">
                          <span style="font-size:11px; color:var(--text-muted);">Analizando...</span>
                        </template>
                        <template x-if="item.score !== undefined && item.score !== null && !wpIsLocal">
                          <span style="font-size:11px; color:var(--text-muted);">Externo</span>
                        </template>
                      <?php endif; ?>
                    </div>
                  </div>
                </template>
              </div>
            </template>
            <!-- Non-WordPress Quick wins list -->
            <template x-if="!(lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress)">
              <div style="display:flex; flex-direction:column; gap:12px; width:100%;">
                <template x-if="quickWins.length === 0">
                  <div style="color:var(--text-muted); font-size:13px">Excelente, no hay arreglos pendientes.</div>
                </template>
                <template x-for="q in quickWins" :key="q.id">
                  <div class="qw-item">
                    <span class="qw-check">◎</span>
                    <span x-text="q.title || 'Check pendiente'"></span>
                    <span class="qw-time" x-text="getHeuristics(q, q.module, q.severity).tiempo_min + ' min'"></span>
                  </div>
                </template>
              </div>
            </template>
          </div>
          <button type="button" class="btn-qw" id="btn-qw-apply" :disabled="lastDashboardResult && lastDashboardResult.wordpress_data && lastDashboardResult.wordpress_data.is_wordpress ? !(wpActiveTab === 'posts' ? wpPosts : wpPages).some(item => getFixableCount(item) > 0) : quickWins.length === 0">🌟 Aplicar todas las sugerencias</button>
        </div>

        <div class="ok-card">
          <div class="ok-header"><span class="ok-icon">✓</span> Correctos (<span x-text="globalCorrectos.length">0</span>)</div>
          <div class="qw-list" id="baloa-ok-list">
            <template x-if="globalCorrectos.length === 0">
              <div style="color:var(--text-muted); font-size:13px">Sin checks correctos.</div>
            </template>
            <template x-for="ok in correctosList" :key="ok.id">
              <div class="ok-item">
                <div class="ok-item-left">
                  <span class="ok-icon">◎</span>
                  <span x-text="ok.title || 'Check correcto'"></span>
                </div>
                <span style="transform:rotate(-90deg); color:var(--border)">⌄</span>
              </div>
            </template>
            <template x-if="hasMoreCorrectos">
              <div style="display:flex; flex-direction:column; gap:4px; margin-top:8px; width:100%;">
                <div style="font-size:12px; color:var(--text-muted);" x-text="'... y ' + (globalCorrectos.length - 5) + ' más'"></div>
                <button type="button" class="btn-action-light" style="margin-top:12px; font-weight:500;" @click="activeModule = 'problems'; activeSeverity = 'pass'">Ver todos los correctos</button>
              </div>
            </template>
          </div>
        </div>
      </div>

      <div class="tip-card">
        <div class="tip-icon" style="width:50px; height:50px; flex-shrink:0;">
          <img id="baloa-dynamic-tip-owl" src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/feliz con marco.png' ); ?>" style="width:100%; height:100%; object-fit:contain;" alt="Owl Mascot Tip" />
        </div>
        <div class="tip-content">
          <div class="tip-label">Tip IA</div>
          <div class="tip-text" id="baloa-tip-text">Completa los campos recomendados y mejorarás significativamente tu visibilidad.</div>
        </div>
        <button type="button" class="btn-tip" id="btn-tip-ia">Ver recomendaciones IA →</button>
      </div>

    </div> <!-- /view-resumen -->

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: EXPLORADOR DE SITIO / SITEMAP -->
    <div id="view-sitemap" class="baloa-view" x-show="activeModule === 'sitemap'" style="position:relative;">
      <div class="sitemap-explorer-header" style="margin-bottom: 20px;">
        <h2 class="sitemap-explorer-title" style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin-bottom: 6px;">🗺️ Explorador de Sitio & Sitemap</h2>
        <p class="sitemap-explorer-desc" style="color: var(--text-secondary); font-size: 13px; line-height: 1.5;">Descubre todas las páginas de tu sitio escaneando el sitemap.xml. Analiza las URLs en lote para obtener un diagnóstico general o selecciona una para optimizarla a fondo.</p>
      </div>

      <!-- Tarjeta de Escaneo -->
      <div class="sitemap-scanner-card" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
        <div class="sitemap-scanner-inputs" style="display: flex; gap: 12px; align-items: flex-end;">
          <div class="sitemap-input-wrap" style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
            <label for="baloa-sitemap-url-input" class="sitemap-input-label" style="font-size: 12px; font-weight: 700; color: var(--text-secondary);">URL del Sitemap o del Sitio</label>
            <input type="url" id="baloa-sitemap-url-input" class="url-input" placeholder="https://tudominio.com/wp-sitemap.xml" />
          </div>
          <button type="button" id="baloa-sitemap-discover-btn" class="btn btn-primary" style="height: 38px;" :disabled="isSitemapBatchRunning">🔍 Descubrir Páginas</button>
        </div>
        <div id="baloa-sitemap-scan-status" class="sitemap-scan-status-msg" style="display:none; margin-top:12px; font-size:13px; font-weight:600; color:var(--text-secondary);"></div>
      </div>

      <!-- Panel de Control y Progreso Lote (Oculto inicialmente) -->
      <div id="baloa-sitemap-controls-panel" class="sitemap-controls-panel" x-show="sitemapState.urls && sitemapState.urls.length > 0" style="display:none; background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
        <div class="sitemap-summary-info" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
          <span id="baloa-sitemap-summary-text" style="font-size: 14px; color: var(--text-primary);">Se encontraron <strong id="baloa-sitemap-count-badge" style="font-size: 16px; color: var(--accent-blue);" x-text="sitemapState.urls ? sitemapState.urls.length : 0">0</strong> páginas en el sitemap.</span>
          <div class="sitemap-batch-actions" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <div class="sitemap-keyword-batch-wrap" style="display:flex; align-items:center; gap:8px;">
              <input type="text" id="baloa-sitemap-batch-keyword" class="url-input" style="width:180px; padding:8px 12px; font-size:12px;" placeholder="Palabra clave opcional" />
            </div>
            <button type="button" id="baloa-sitemap-batch-btn" class="btn btn-primary" style="background:var(--green)" :disabled="isSitemapBatchRunning" x-text="isSitemapBatchRunning ? '⚡ Analizando...' : '⚡ Iniciar Análisis Masivo'">⚡ Iniciar Análisis Masivo</button>
            <button type="button" id="baloa-sitemap-clear-btn" class="btn btn-secondary" :disabled="isSitemapBatchRunning">Limpiar lista</button>
            <button type="button" id="baloa-sitemap-export-btn" class="btn btn-secondary" x-show="sitemapState.job_id" style="display: none; background: rgba(16, 185, 129, 0.1); color: var(--green); border-color: rgba(16, 185, 129, 0.2);">⬆ Exportar Lote (CSV)</button>
          </div>
        </div>

        <!-- Barra de Progreso Lote -->
        <div id="baloa-sitemap-progress-wrap" class="sitemap-progress-wrap" x-show="sitemapProgressVisible" style="display:none; margin-top: 16px; border-top: 1px solid var(--border); padding-top: 16px;">
          <div class="sitemap-progress-header" style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 6px;">
            <span>Procesando páginas: <strong id="baloa-sitemap-progress-count" style="color: var(--text-primary);" x-text="sitemapProgressCount">0/0</strong></span>
            <span id="baloa-sitemap-progress-percent" style="color: var(--accent-blue);" x-text="sitemapProgressPercent">0%</span>
          </div>
          <div class="sitemap-progress-bar-bg" style="width: 100%; height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
            <div id="baloa-sitemap-progress-bar-fill" class="sitemap-progress-bar-fill" :style="'width: ' + sitemapProgressBarWidth" style="width:0%; height: 100%; background: linear-gradient(135deg, var(--green), var(--green-dim)); transition: width 0.3s ease; border-radius: 4px;"></div>
          </div>
        </div>
      </div>

      <!-- Tabla de Páginas Descubiertas -->
      <div id="baloa-sitemap-table-container" class="sitemap-table-container" x-show="sitemapState.urls && sitemapState.urls.length > 0" style="display:none; margin-top:16px;">
        <div class="sitemap-table-wrap" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm);">
          <table class="sitemap-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13px;">
            <thead>
              <tr style="background: var(--bg-secondary); border-bottom: 1px solid var(--border); font-weight: 700; color: var(--text-primary);">
                <th style="width:45px; text-align:center; padding: 12px;"><input type="checkbox" id="baloa-sitemap-select-all" checked style="cursor:pointer;" /></th>
                <th style="padding: 12px; font-weight: 700;">Página / URL</th>
                <th style="width:160px; padding: 12px; font-weight: 700;">Última Modificación</th>
                <th style="width:110px; text-align:center; padding: 12px; font-weight: 700;">Score SEO</th>
                <th style="padding: 12px; font-weight: 700;">Diagnóstico Rápido</th>
                <th style="width:250px; text-align:right; padding: 12px; font-weight: 700;">Acciones</th>
              </tr>
            </thead>
            <tbody id="baloa-sitemap-table-body">
              <!-- Renderizado dinámico desde JS -->
            </tbody>
          </table>
        </div>
      </div>
    </div> <!-- /view-sitemap -->
    <?php endif; ?>

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: AUTORIDAD TEMÁTICA -->
    <div id="view-entities" class="baloa-view" x-show="activeModule === 'entities'" style="position:relative;">
      <div id="baloa-entities-map-container" style="display:grid; grid-template-columns: 1.6fr 0.9fr; gap:20px;">
        <!-- Columna Izquierda: El Muro Semántico de Ladrillos -->
        <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div>
              <h3 style="margin:0 0 4px 0; font-size:16px; font-weight:800; color:var(--text-primary);">Muro de Autoridad Temática (Topical Wall)</h3>
              <p style="margin:0; font-size:11px; color:var(--text-muted);">Los ladrillos verdes representan conceptos cubiertos. Los grises/punteados son brechas de conocimiento que debilitan tu muro.</p>
            </div>
            <span style="font-size:10px; font-weight:bold; background:rgba(6, 182, 212, 0.1); color:#06b6d4; border:1px solid rgba(6, 182, 212, 0.2); padding:2px 8px; border-radius:4px;" x-text="'Nicho: ' + entitiesNiche">Nicho: Detectando...</span>
          </div>

          <!-- Muro de ladrillos interactivo -->
          <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:12px; padding:16px; background:var(--bg-primary); border:1px solid var(--border); border-radius:8px; min-height:260px; align-content:start;">
            <template x-if="bricks.length === 0">
              <div style="grid-column: span 3; text-align:center; padding:40px; color:var(--text-muted);">Realiza un análisis primero para ver el mapa de autoridad temática.</div>
            </template>
            <template x-for="brick in bricks" :key="brick.name">
              <div 
                @click="selectedBrick = brick"
                :style="brick.isPresent 
                  ? { background: 'rgba(16, 185, 129, 0.08)', border: '1px solid var(--green)', color: 'var(--green)' }
                  : { background: 'rgba(239, 68, 68, 0.04)', border: '1px dashed var(--red)', color: 'var(--red)' }"
                style="padding:12px 16px; border-radius:6px; text-align:center; font-size:11px; font-weight:bold; cursor:pointer; transition:all 0.2s;"
                class="brick-item"
                x-text="brick.name.toUpperCase()">
              </div>
            </template>
          </div>
        </div>

        <!-- Columna Derecha: Estabilidad y Sugerencias de Ladrillos (Owl Tips) -->
        <div style="display:flex; flex-direction:column; gap:16px;">
          <!-- Estabilidad del Muro -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; text-align:center; display:flex; flex-direction:column; align-items:center; justify-content:center;">
            <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Estabilidad Estructural del Post</div>
            <div class="stability-gauge-wrap" style="position:relative; width:100px; height:100px;">
              <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
                <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
                <circle cx="18" cy="18" r="16" fill="none" :stroke="entitiesStabilityColor" stroke-width="2.5" :stroke-dasharray="entitiesStability + ', 100'" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
              </svg>
              <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:20px; font-weight:800; color:var(--text-primary);">
                <span x-text="entitiesStability">0</span><span style="font-size:10px; color:var(--text-muted);">%</span>
              </div>
            </div>
            <div :style="{ color: entitiesStabilityColor }" style="font-size:12px; font-weight:bold; margin-top:10px;" x-text="entitiesStabilityStatus">Muro Inestable</div>
          </div>

          <!-- Ladrillo en Detalle (Sugerencia) -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; flex-grow:1; display:flex; flex-direction:column; gap:8px;">
            <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Detalle de Bloque Semántico</div>
            <div style="display:flex; gap:16px; align-items:center; flex-grow:1;">
              <div style="width:60px; height:60px; flex-shrink:0;">
                <img src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/atento con marco.png' ); ?>" style="width:100%; height:100%; object-fit:contain;" alt="Búho Constructor" />
              </div>
              <div style="font-size:12px; color:var(--text-muted); line-height:1.5; flex-grow:1;">
                <template x-if="!selectedBrick">
                  <span>Haz clic en cualquier ladrillo del muro para auditar su peso y ver recomendaciones de inserción.</span>
                </template>
                <template x-if="selectedBrick">
                  <div>
                    <template x-if="selectedBrick.isPresent">
                      <div style="text-align:center; padding:12px;">
                        <span style="font-size:24px; display:block; margin-bottom:8px;">🧱</span>
                        <strong style="color:var(--green); font-size:14px; display:block; margin-bottom:6px;">Ladrillo Colocado: <span x-text="selectedBrick.name.toUpperCase()"></span></strong>
                        <p style="color:var(--text-secondary); margin:0;">Este concepto ya está presente en tu artículo. Aporta solidez semántica al nicho.</p>
                      </div>
                    </template>
                    <template x-if="!selectedBrick.isPresent">
                      <div>
                        <strong style="color:var(--red); font-size:13px; display:block; margin-bottom:6px;">Ladrillo Faltante: <span x-text="selectedBrick.name.toUpperCase()"></span></strong>
                        <p style="color:var(--text-secondary); line-height:1.4; margin-bottom:12px;">Google espera ver este término en una guía experta sobre el tema. Agrega este ladrillo para cerrar brechas de conocimiento.</p>
                        <div style="padding:10px; background:rgba(245,158,11,0.08); border-left:3px solid var(--orange); border-radius:4px; font-style:italic; font-size:11px; color:var(--text-primary);" x-text="selectedBrick.tip"></div>
                      </div>
                    </template>
                  </div>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- /view-entities -->
    <?php endif; ?>

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: CORE WEB VITALS -->
    <div id="view-cwv" class="baloa-view" x-show="activeModule === 'cwv'" style="position:relative;">
      <div class="cwv-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
          <h2 style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0; display:flex; align-items:center; gap:8px;">
            <span>⚡</span> Diagnóstico de Rendimiento (Core Web Vitals)
            <span :style="cwvSourceStyle" style="font-size:10px; font-weight:bold; padding:3px 8px; border-radius:12px; text-transform:uppercase;" x-text="cwvSource || 'Cargando...'">Cargando...</span>
          </h2>
          <p style="color: var(--text-secondary); font-size: 13px; margin: 0; line-height: 1.5;">
            Estadísticas y tiempos de carga de la página. Muestra los pilares oficiales de Lighthouse o una estimación heurística offline basada en el DOM local.
          </p>
        </div>

        <div class="cwv-device-selector-wrap" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 6px 12px; display:flex; align-items:center; gap:8px;">
          <span style="font-size: 12px; font-weight:700; color:var(--text-secondary);">Dispositivo:</span>
          <div class="cwv-strategy-tabs" style="display:flex; gap:6px;">
            <button type="button" class="cwv-strategy-tab" :class="{ 'active': cwvStrategy === 'mobile' }" @click="cwvStrategy = 'mobile'" :style="{ background: cwvStrategy === 'mobile' ? 'var(--bg-secondary)' : 'var(--bg-primary)', color: cwvStrategy === 'mobile' ? 'var(--text-primary)' : 'var(--text-muted)' }" style="border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">📱 Móvil</button>
            <button type="button" class="cwv-strategy-tab" :class="{ 'active': cwvStrategy === 'desktop' }" @click="cwvStrategy = 'desktop'" :style="{ background: cwvStrategy === 'desktop' ? 'var(--bg-secondary)' : 'var(--bg-primary)', color: cwvStrategy === 'desktop' ? 'var(--text-primary)' : 'var(--text-muted)' }" style="border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">💻 Escritorio</button>
          </div>
        </div>
      </div>

      <!-- Medidores de Categorías de Lighthouse -->
      <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:16px; margin-bottom:24px;">
        <!-- Performance -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Rendimiento</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle cx="18" cy="18" r="16" fill="none" :stroke="cwvGaugeColor(cwvPerf)" stroke-width="2.5" :stroke-dasharray="cwvPerf + ', 100'" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" x-text="cwvPerf || '—'">—</div>
          </div>
        </div>
        <!-- SEO -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">SEO</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle cx="18" cy="18" r="16" fill="none" :stroke="cwvGaugeColor(cwvSeo)" stroke-width="2.5" :stroke-dasharray="cwvSeo + ', 100'" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" x-text="cwvSeo || '—'">—</div>
          </div>
        </div>
        <!-- Accessibility -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Accesibilidad</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle cx="18" cy="18" r="16" fill="none" :stroke="cwvGaugeColor(cwvAcc)" stroke-width="2.5" :stroke-dasharray="cwvAcc + ', 100'" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" x-text="cwvAcc || '—'">—</div>
          </div>
        </div>
        <!-- Best Practices -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Prácticas</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle cx="18" cy="18" r="16" fill="none" :stroke="cwvGaugeColor(cwvBp)" stroke-width="2.5" :stroke-dasharray="cwvBp + ', 100'" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" x-text="cwvBp || '—'">—</div>
          </div>
        </div>
      </div>

      <!-- Grilla de Web Vitals de Laboratorio -->
      <div class="cwv-metrics-grid" style="display:grid; grid-template-columns: 1.5fr 1fr; gap:20px; min-height: 250px;">
        <!-- Columna Izquierda: Listado de Web Vitals -->
        <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
          <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Métricas Clave de Tiempos</div>
          
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap:12px;">
            <template x-if="cwvMetrics.length === 0">
              <div style="grid-column: 1 / -1; color:var(--text-muted); font-size:12px; font-style:italic; text-align:center; padding:20px;">Sin métricas. Realiza un análisis.</div>
            </template>
            <template x-for="met in cwvMetrics" :key="met.key">
              <div :style="{ background: met.bg, border: '1px solid ' + met.color }" style="border-radius:6px; padding:10px; text-align:center;">
                <span style="font-size:10px; color:var(--text-secondary); text-transform:uppercase; display:block; margin-bottom:4px;" x-text="met.key"></span>
                <strong :style="{ color: met.color }" style="font-size:16px; display:block; margin-bottom:4px;" x-text="met.display"></strong>
                <span style="font-size:9px; color:var(--text-muted); display:block; text-transform:uppercase;" x-text="met.label.split(' (')[0]"></span>
              </div>
            </template>
          </div>
        </div>
        
        <!-- Columna Derecha: Oportunidades de Ahorro / Lighthouse Opportunities -->
        <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
          <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Oportunidades de Optimización</div>
          <div style="overflow-y:auto; max-height:220px; display:flex; flex-direction:column; gap:10px;">
            <template x-if="cwvOpportunities.length === 0">
              <div style="color:var(--text-muted); font-size:12px; font-style:italic; text-align:center; padding:20px;">Sin oportunidades detectadas o estimación local limpia.</div>
            </template>
            <template x-for="opp in cwvOpportunities">
              <div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:10px; font-size:12px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                  <strong style="color:var(--text-primary); display:block;" x-text="opp.title"></strong>
                  <span style="font-size:11px; color:var(--text-muted);" x-text="opp.desc"></span>
                </div>
                <template x-if="opp.savings">
                  <span style="font-size:11px; font-weight:bold; color:var(--red); white-space:nowrap; background:rgba(239, 68, 68, 0.08); padding:4px 8px; border-radius:4px;" x-text="'Ahorro: ' + opp.savings"></span>
                </template>
              </div>
            </template>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: RECOMENDACIONES IA -->
    <div id="view-recommendations" class="baloa-view" x-show="activeModule === 'recommendations'" style="position:relative;">
      <div class="recommendations-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
          <div style="width:64px; height:64px; flex-shrink:0;">
            <img src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/saludando con marco.png' ); ?>" style="width:100%; height:100%; object-fit:contain;" alt="Búho Experto IA" />
          </div>
          <div>
            <h2 style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
              <span>🧠</span> Recomendaciones del Grupo de Expertos
              <span x-show="aiDynamicBadgeVisible" class="baloa-badge-contextual" style="background:linear-gradient(135deg, #10b981, #059669); color:#fff; font-size:10px; padding:2px 8px; border-radius:12px; font-weight:700; margin-left:8px; vertical-align:middle; text-transform:uppercase;">
                  ✦ Contextual
              </span>
            </h2>
            <p style="color: var(--text-secondary); font-size: 13px; margin: 0; line-height: 1.5;">
              Análisis semántico consolidado de nuestro equipo experto impulsado por IA para auditar accesibilidad, visibilidad e infraestructura.
            </p>
          </div>
        </div>
        
        <!-- Motor de IA Selector Dinámico -->
        <?php
        $openai_key  = ! empty( $bsa_options['openai_api_key'] );
        $gemini_key  = ! empty( $bsa_options['gemini_api_key'] );
        $claude_key  = ! empty( $bsa_options['claude_api_key'] );
        $active_prov = $bsa_options['ai_provider'] ?? 'default';
        ?>
        <div class="ai-provider-selector-wrap" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 6px 12px; display:flex; align-items:center; gap:8px;">
          <span style="font-size: 12px; font-weight:700; color:var(--text-secondary);">Motor Activo:</span>
          <select id="baloa-ai-provider-select" style="background:var(--bg-secondary); color:var(--text-primary); border:1px solid var(--border); border-radius:4px; padding:4px 8px; font-size:12px; cursor:pointer; font-weight:600;">
            <option value="default" <?php selected( $active_prov, 'default' ); ?>>🤖 BSA Expert Engine (Local)</option>
            <option value="openai" <?php selected( $active_prov, 'openai' ); ?> <?php echo $openai_key ? '' : esc_attr( 'disabled' ); ?>>🔮 OpenAI GPT-4o <?php echo $openai_key ? '' : '(API Key Requerida)'; ?></option>
            <option value="gemini" <?php selected( $active_prov, 'gemini' ); ?> <?php echo $gemini_key ? '' : esc_attr( 'disabled' ); ?>>♊ Google Gemini 1.5 Pro <?php echo $gemini_key ? '' : '(API Key Requerida)'; ?></option>
            <option value="claude" <?php selected( $active_prov, 'claude' ); ?> <?php echo $claude_key ? '' : esc_attr( 'disabled' ); ?>>🦉 Anthropic Claude 3.5 Sonnet <?php echo $claude_key ? '' : '(API Key Requerida)'; ?></option>
          </select>
        </div>
      </div>

      <!-- KPI Summary Cards for IA -->
      <div class="dash-kpis" style="margin-bottom: 24px;">
        <div class="kpi-card" style="padding: 16px; min-height: auto;">
          <div class="kpi-title" style="margin-bottom:4px;">Índice de Confianza IA</div>
          <div style="font-size: 24px; font-weight: 800; color: var(--accent-purple); display:flex; align-items:baseline; gap:4px;">
            <span x-text="aiConfidenceVal">96</span><span style="font-size:12px; color:var(--text-muted);">%</span>
          </div>
          <div style="font-size:11px; color:var(--green); margin-top:2px;">✓ Precisión Óptima</div>
        </div>
        <div class="kpi-card" style="padding: 16px; min-height: auto;">
          <div class="kpi-title" style="margin-bottom:4px;">Expertos Colaboradores</div>
          <div style="font-size: 24px; font-weight: 800; color: var(--text-primary);">
            3 <span style="font-size:13px; font-weight:500; color:var(--text-secondary);">Activos</span>
          </div>
          <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">UI-UX | SEO | WP Architect</div>
        </div>
        <div class="kpi-card" style="padding: 16px; min-height: auto;">
          <div class="kpi-title" style="margin-bottom:4px;">Problemas Sugeridos</div>
          <div style="font-size: 24px; font-weight: 800; color: var(--red); display:flex; align-items:baseline; gap:4px;">
            <span x-text="aiCritCount">—</span>
          </div>
          <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">Por resolver e implementar</div>
        </div>
      </div>

      <!-- Barra de Filtros por Perfil Experto -->
      <div class="baloa-problems-filter-bar" style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div class="filter-chips" style="display:flex; gap:8px;">
          <button type="button" class="filter-chip" :class="{ 'active': aiActiveRole === 'all' }" @click="aiActiveRole = 'all'">
            👥 Todos los Expertos (<span x-text="aiCountAll">0</span>)
          </button>
          <button type="button" class="filter-chip" :class="{ 'active': aiActiveRole === 'ui_ux' }" @click="aiActiveRole = 'ui_ux'" style="border-left: 3px solid #3b82f6;">
            🎨 Consultor UI-UX (<span x-text="aiCountUiux">0</span>)
          </button>
          <button type="button" class="filter-chip" :class="{ 'active': aiActiveRole === 'seo_geo_aeo' }" @click="aiActiveRole = 'seo_geo_aeo'" style="border-left: 3px solid #10b981;">
            📈 SEO-GEO-AEO (<span x-text="aiCountSeoGeoAeo">0</span>)
          </button>
          <button type="button" class="filter-chip" :class="{ 'active': aiActiveRole === 'wp_architect' }" @click="aiActiveRole = 'wp_architect'" style="border-left: 3px solid #8b5cf6;">
            ⚙️ WP Architect (<span x-text="aiCountWpArch">0</span>)
          </button>
        </div>
        
        <div style="font-size: 11px; color: var(--text-muted); font-style:italic;">
          * Haz clic en una tarjeta para ver la solución técnica paso a paso.
        </div>
      </div>

      <!-- Contenedor de la Lista de Recomendaciones de IA -->
      <div style="margin-bottom:28px;">
        <div style="display:flex; flex-direction:column; gap:16px;">
          <!-- Placeholder si no hay URL analizada -->
          <template x-if="!url && !aiRecLoading">
            <div style="text-align:center; color:var(--text-muted); padding:48px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
              <span style="font-size:32px; display:block; margin-bottom:12px;">🔍</span>
              Ingresa una URL en el panel superior y presiona analizar para que el grupo de expertos genere sugerencias detalladas.
            </div>
          </template>

          <!-- Loader de Carga -->
          <template x-if="aiRecLoading">
            <div style="text-align:center; padding:48px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
              <div class="ai-skeleton-loader" style="margin: 0 auto 16px auto; width: 48px; height: 48px; border: 4px solid var(--border); border-top-color: var(--accent-purple); border-radius: 50%; animation: spin 1s linear infinite;"></div>
              <p style="color:var(--text-secondary); font-size:14px; font-weight:700; margin:0 0 4px 0;">Reuniendo al Grupo de Trabajo...</p>
              <p style="color:var(--text-muted); font-size:12px; margin:0;">El Consultor UI-UX, Especialista SEO-GEO-AEO y el Arquitecto de WordPress están evaluando <span x-text="url"></span>...</p>
            </div>
          </template>

          <!-- Error Message -->
          <template x-if="aiRecError && !aiRecLoading">
            <div style="text-align:center; color:var(--red); padding:48px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);" x-text="'✗ Error: ' + aiRecError"></div>
          </template>

          <!-- No recommendations / Empty filtered list -->
          <template x-if="url && !aiRecLoading && !aiRecError && filteredAiRecommendations.length === 0">
            <div style="text-align:center; color:var(--text-muted); padding:48px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">No hay recomendaciones para este experto.</div>
          </template>

          <!-- Loop over filteredAiRecommendations -->
          <template x-if="url && !aiRecLoading && !aiRecError && filteredAiRecommendations.length > 0">
            <div style="display:flex; flex-direction:column; gap:16px;">
              <template x-for="rec in filteredAiRecommendations" :key="rec.id">
                <div class="ai-rec-card" 
                     @click="if (!$event.target.closest('button, select, input, textarea, pre')) activeDrawerRecId = (activeDrawerRecId === rec.id ? null : rec.id)"
                     :style="{ 'border-left': '5px solid ' + (rec.role === 'seo_geo_aeo' ? '#10b981' : (rec.role === 'wp_architect' ? '#8b5cf6' : '#3b82f6')) }"
                     style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:20px; transition:all 0.3s ease; box-shadow:var(--shadow-sm); cursor:pointer; margin-bottom:16px;">
                  <div class="ai-rec-header" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:8px;">
                    <div>
                      <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                        <span class="sitemap-issue-indicator" :class="rec.severity === 'critical' ? 'crit' : 'warn'" x-text="rec.severity === 'critical' ? 'Crítico' : 'Advertencia'"></span>
                        <span style="font-size:11px; font-weight:700; color:var(--text-muted); background:var(--bg-secondary); padding:2px 8px; border-radius:4px; border:1px solid var(--border); text-transform:uppercase;" x-text="rec.role_label"></span>
                      </div>
                      <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 6px 0;" x-text="rec.title"></h3>
                    </div>
                    <span class="ai-rec-toggle-arrow" :style="{ transform: activeDrawerRecId === rec.id ? 'rotate(180deg)' : 'rotate(0deg)' }" style="font-size:14px; color:var(--text-muted); transition:transform 0.2s ease; display:inline-block;">▼</span>
                  </div>
                  
                  <p style="color:var(--text-secondary); font-size:13px; line-height:1.5; margin:8px 0 0 0;" x-text="rec.friction"></p>

                  <div x-show="activeDrawerRecId === rec.id" style="margin-top:16px; border-top:1px dashed var(--border); padding-top:16px;">
                    <div style="margin-bottom:12px;">
                      <strong style="font-size:12px; color:var(--text-primary); display:block; margin-bottom:4px;">💡 Solución Recomendada:</strong>
                      <p style="font-size:13px; color:var(--text-secondary); margin:0 0 4px 0; font-weight:700;" x-text="rec.solution_title"></p>
                      <p style="font-size:13px; color:var(--text-secondary); margin:0;" x-text="rec.solution_desc"></p>
                    </div>

                    <div style="margin-bottom:12px;">
                      <strong style="font-size:12px; color:var(--text-primary); display:block; margin-bottom:4px;">📊 Justificación y Estándar:</strong>
                      <p style="font-size:12px; color:var(--text-muted); margin:0; line-height:1.4;" x-text="rec.justification"></p>
                    </div>

                    <div class="ai-rec-code-box-wrap" style="position:relative; margin-top:12px; border-radius:var(--radius-sm); overflow:hidden; background:#1e293b; border:1px solid #334155;">
                      <div style="background:#0f172a; color:#94a3b8; font-size:11px; font-weight:700; padding:6px 12px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #334155;">
                        <span x-text="'CÓDIGO SUGERIDO (' + rec.code_lang.toUpperCase() + ')'"></span>
                        <button type="button" class="btn-copy-code" :data-code="rec.code_content" style="background:transparent; border:none; color:#3b82f6; cursor:pointer; font-weight:bold; font-size:11px; padding:2px 6px; border-radius:3px; transition:all 0.2s;">Copiar</button>
                      </div>
                      <pre style="margin:0; padding:12px; overflow-x:auto; font-family:Consolas, Monaco, 'Courier New', monospace; font-size:12px; color:#f8fafc; line-height:1.5;"><code x-text="rec.code_content"></code></pre>
                    </div>

                    <div style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                      <span style="font-size:12px; color:var(--green); font-weight:700; display:flex; align-items:center; gap:4px;">
                        <span>📈</span> Impacto Técnico: <span x-text="rec.impact"></span>
                      </span>
                      <div style="display:flex; gap:8px;">
                        <button type="button" class="btn-copy-prompt" :data-prompt="rec.ai_prompt" style="background:var(--bg-secondary); color:var(--text-primary); border:1px solid var(--border); padding:6px 14px; border-radius:4px; font-size:12px; font-weight:700; cursor:pointer; transition:all 0.2s;">
                          💬 Copiar Prompt
                        </button>
                        <button type="button" class="btn-ai-simulate-fix" :data-id="rec.id" style="background:linear-gradient(135deg, var(--accent-purple), #9b72e8); color:#fff; border:none; padding:6px 14px; border-radius:4px; font-size:12px; font-weight:700; cursor:pointer; box-shadow:0 2px 4px rgba(155, 114, 232, 0.25); transition:transform 0.2s;">
                          ✨ Aplicar Sugerencia
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </template>
            </div>
          </template>
        </div>
      </div>

      <!-- NUEVO SUB-PANEL: Centro de Tendencias Editoriales & Descubrimiento de Ideas -->
      <div id="baloa-ai-trends-panel" style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:20px; box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>📈</span> Ideas de Contenido & Tendencias en Tiempo Real (Google)
        </h3>

        <div style="display:grid; grid-template-columns: 1.2fr 0.8fr 1fr; gap:20px;">
          <!-- Columna 1: Predicciones de Autocompletado del Buscador -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:16px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Preguntas de Usuarios (Autocompletar)</div>
            <div style="display:flex; flex-direction:column; gap:8px; overflow-y:auto; max-height:200px; font-size:12px; color:var(--text-secondary);">
              <template x-if="typeof trendsAutocomplete === 'undefined' || trendsAutocomplete.length === 0">
                <div style="font-style:italic; color:var(--text-muted);">Realiza un análisis para cargar preguntas frecuentes en Google.</div>
              </template>
              <template x-for="item in (typeof trendsAutocomplete !== 'undefined' ? trendsAutocomplete : [])">
                <div style="padding:6px; background:var(--bg-primary); border:1px solid var(--border); border-radius:4px; display:flex; align-items:center; gap:6px;">
                  <span>🔍</span>
                  <span x-text="item"></span>
                </div>
              </template>
            </div>
          </div>

          <!-- Columna 2: Densidad Geográfica por País -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:16px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Interés Geográfico (Tendencias)</div>
            <div style="display:flex; flex-direction:column; gap:8px; font-size:12px; color:var(--text-secondary);">
              <template x-if="typeof trendsGeo === 'undefined' || trendsGeo.length === 0">
                <div style="font-style:italic; color:var(--text-muted);">Cargando distribución por países...</div>
              </template>
              <template x-for="item in (typeof trendsGeo !== 'undefined' ? trendsGeo : [])">
                <div style="display:flex; justify-content:space-between; align-items:center; padding:6px 0; border-bottom:1px solid var(--border);">
                  <span x-text="item.country"></span>
                  <span style="font-weight:bold; color:var(--accent-blue);" x-text="item.interest"></span>
                </div>
              </template>
            </div>
          </div>

          <!-- Columna 3: Temas Calientes en Tendencia del Nicho -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:16px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Artículos en Tendencia del Nicho</div>
            <div style="display:flex; flex-direction:column; gap:8px; overflow-y:auto; max-height:200px; font-size:12px; color:var(--text-secondary);">
              <template x-if="typeof trendsFeed === 'undefined' || trendsFeed.length === 0">
                <div style="font-style:italic; color:var(--text-muted);">Cargando feeds RSS de Google...</div>
              </template>
              <template x-for="item in (typeof trendsFeed !== 'undefined' ? trendsFeed : [])">
                <div style="padding:6px; background:var(--bg-primary); border:1px solid var(--border); border-radius:4px; display:flex; justify-content:space-between; align-items:center;">
                  <div>
                    <strong style="color:var(--text-primary); display:block; font-size:11px;" x-text="item.title"></strong>
                    <span style="font-size:10px; color:var(--text-muted);" x-text="item.description"></span>
                  </div>
                  <span style="font-size:9px; font-weight:bold; color:var(--green); background:rgba(16,185,129,0.08); padding:2px 6px; border-radius:4px; white-space:nowrap;" x-text="item.traffic"></span>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- /view-recommendations -->
    <?php endif; ?>
  </div>
</div>
</div>

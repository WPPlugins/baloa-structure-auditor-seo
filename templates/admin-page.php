<?php
/**
 * Template: Admin Page - Dark Theme Dashboard
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$bsa_options = get_option( 'baloa_structure_auditor_seo_options', [] );
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$bsa_theme   = $bsa_options['ui_theme'] ?? 'dark';
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$bsa_is_premium = \BaloaStructureAuditorSEO\Core\Plugin::get_instance()->get_license()->is_premium();
?>
<div class="seoi-dashboard-root" data-theme="<?php echo esc_attr( $bsa_theme ); ?>" x-data="baloaDashboard">
<aside class="sidebar">
  <div class="logo">
    <div class="logo-icon" aria-hidden="true">
      <?php \BaloaStructureAuditorSEO\Core\ViewRenderer::render_echo( 'partials/mascot', [ 'size' => 36, 'class' => 'logo-mascot' ] ); ?>
    </div>
    <div class="logo-text">
      <strong>BALOA</strong>
      <span><?php echo esc_html__( 'Structure Auditor', 'baloa-structure-auditor-seo' ); ?></span>
    </div>
  </div>

  <?php
  // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
  $bsa_nav_items = \BaloaStructureAuditorSEO\Admin\AdminPage::get_dashboard_navigation();

  $bsa_pillars = [
      'resumen' => __( '1. Resumen & Plan', 'baloa-structure-auditor-seo' ),
      'html'    => __( '2. SEO On-Page', 'baloa-structure-auditor-seo' ),
      'aeo'     => __( '3. Visibilidad IA', 'baloa-structure-auditor-seo' ),
      'cwv'     => __( '4. Rendimiento & UX', 'baloa-structure-auditor-seo' ),
  ];

  foreach ( $bsa_nav_items as $key => $item ) :
      if ( isset( $bsa_pillars[ $key ] ) ) :
          ?>
          <div class="nav-pillar-header"><?php echo esc_html( $bsa_pillars[ $key ] ); ?></div>
          <?php
      endif;
      ?>
      <a class="nav-item" :class="{ active: state.activeModule === '<?php echo esc_attr( $key ); ?>' }" href="#" @click.prevent="setModule('<?php echo esc_attr( $key ); ?>')" data-module="<?php echo esc_attr( $key ); ?>"<?php if ( ! empty( $item['style'] ) ) : ?> style="<?php echo esc_attr( $item['style'] ); ?>"<?php endif; ?>>
          <span class="nav-left">
               <span class="nav-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( $item['icon'], [ 'size' => 18 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span> 
              <?php echo esc_html( $item['label'] ); ?>
          </span>
          <?php if ( ! empty( $item['has_score'] ) ) : 
              // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
              $badge_default = $item['badge_default'] ?? '—';
              ?>
              <span class="score-badge"<?php if ( ! empty( $item['badge_style'] ) ) : ?> style="<?php echo esc_attr( $item['badge_style'] ); ?>"<?php endif; ?> :class="badgeClass(moduleScore('<?php echo esc_attr( $key ); ?>'))" x-text="moduleScoreText('<?php echo esc_attr( $key ); ?>')"><?php echo esc_html( $badge_default ); ?></span>
          <?php endif; ?>
      </a>
  <?php endforeach; ?>

  <div class="nav-divider"></div>

  <a class="nav-item" href="<?php echo esc_url( admin_url( 'admin.php?page=baloa-settings' ) ); ?>">
    <span class="nav-left"><span class="nav-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'gear', [ 'size' => 18 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span> <?php echo esc_html__( 'Configuración', 'baloa-structure-auditor-seo' ); ?></span>
  </a>
</aside>

<div class="main">
  <header class="topbar">
    <div class="url-input-wrap">
      <div class="baloa-scope-dropdown" @click.away="scopeOpen = false">
        <button type="button" id="baloa-scope-btn" class="scope-dropdown-trigger" aria-haspopup="true" :aria-expanded="scopeOpen ? 'true' : 'false'" @click="scopeOpen = !scopeOpen">
          <span class="scope-icon-wrap">
            <?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'file-text', [ 'size' => 14 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </span>
          <span class="scope-text" x-text="state.currentScanScope === 'single' ? '<?php echo esc_js( __( 'Esta página', 'baloa-structure-auditor-seo' ) ); ?>' : (state.currentScanScope === 'sitemap' ? '<?php echo esc_js( __( 'Sitio completo', 'baloa-structure-auditor-seo' ) ); ?>' : (state.currentScanScope === 'posts' ? '<?php echo esc_js( __( 'Últimos posts', 'baloa-structure-auditor-seo' ) ); ?>' : '<?php echo esc_js( __( 'Últimas páginas', 'baloa-structure-auditor-seo' ) ); ?>'))"><?php echo esc_html__( 'Esta página', 'baloa-structure-auditor-seo' ); ?></span>
          <span class="scope-arrow"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'chevron-down', [ 'size' => 12 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
        </button>
        <div id="baloa-scope-menu" class="scope-dropdown-menu" x-show="scopeOpen" style="display: none;" role="menu">
          <div class="scope-item" :class="{ active: state.currentScanScope === 'single' }" @click="setScope('single', '', '<?php echo esc_js( __( 'Esta página', 'baloa-structure-auditor-seo' ) ); ?>')" role="menuitem">
            <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'file-text', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <div class="item-details">
              <strong><?php echo esc_html__( 'Esta página', 'baloa-structure-auditor-seo' ); ?></strong>
              <span><?php echo esc_html__( 'Analiza solo la URL especificada', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
          </div>
          <?php if ( $bsa_is_premium ) : ?>
          <div class="scope-item" :class="{ active: state.currentScanScope === 'sitemap' }" @click="setScope('sitemap', '', '<?php echo esc_js( __( 'Sitio completo', 'baloa-structure-auditor-seo' ) ); ?>')" role="menuitem">
            <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'globe', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <div class="item-details">
              <strong><?php echo esc_html__( 'Sitio completo', 'baloa-structure-auditor-seo' ); ?></strong>
              <span><?php echo esc_html__( 'Escanea todas las páginas del sitemap.xml', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
          </div>
          <?php endif; ?>
          <div class="scope-item" :class="{ active: state.currentScanScope === 'posts' }" @click="setScope('posts', '', '<?php echo esc_js( __( 'Últimos posts', 'baloa-structure-auditor-seo' ) ); ?>')" role="menuitem">
            <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'clipboard-list', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <div class="item-details">
              <strong><?php echo esc_html__( 'Últimos posts', 'baloa-structure-auditor-seo' ); ?></strong>
              <span><?php echo esc_html__( 'Analiza las últimas 20 entradas locales', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
          </div>
          <div class="scope-item" :class="{ active: state.currentScanScope === 'pages' }" @click="setScope('pages', '', '<?php echo esc_js( __( 'Últimas páginas', 'baloa-structure-auditor-seo' ) ); ?>')" role="menuitem">
            <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'layers', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <div class="item-details">
              <strong><?php echo esc_html__( 'Últimas páginas', 'baloa-structure-auditor-seo' ); ?></strong>
              <span><?php echo esc_html__( 'Analiza las últimas 20 páginas estáticas', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
          </div>
        </div>
      </div>
      <input id="baloa-url-input" class="url-input" type="url" value="" placeholder="<?php echo esc_attr__( 'https://tudominio.com/slug/', 'baloa-structure-auditor-seo' ); ?>" aria-label="<?php echo esc_attr__( 'URL a analizar', 'baloa-structure-auditor-seo' ); ?>" />
    </div>
    <button id="baloa-analyze-btn-dash" class="btn btn-primary" type="button" @click="triggerAnalysis"><?php echo esc_html__( 'Analizar', 'baloa-structure-auditor-seo' ); ?></button>
    <span id="baloa-last-analyzed" class="topbar-meta"></span>
    
    <?php if ( $bsa_is_premium ) : ?>
    <!-- Premium Export Dropdown -->
    <div class="baloa-export-dropdown-container">
      <button type="button" class="btn btn-secondary baloa-export-btn" id="baloa-export-btn" disabled>
        <span><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'download', [ 'size' => 14 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html__( 'Exportar', 'baloa-structure-auditor-seo' ); ?></span>
        <span class="dropdown-caret"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'chevron-down', [ 'size' => 12 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
      </button>
      <div class="baloa-dropdown-menu baloa-dropdown-menu-styled" id="baloa-export-menu" style="display: none;" role="menu">
        <div class="baloa-dropdown-item" data-format="print" role="menuitem">
          <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'printer', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
          <div class="item-desc">
            <strong><?php echo esc_html__( 'Imprimir / Guardar PDF', 'baloa-structure-auditor-seo' ); ?></strong>
            <span><?php echo esc_html__( 'Genera vista y abre impresión', 'baloa-structure-auditor-seo' ); ?></span>
          </div>
        </div>
        <div class="baloa-dropdown-item" data-format="html" role="menuitem">
          <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'file-code', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
          <div class="item-desc">
            <strong><?php echo esc_html__( 'HTML Interactivo', 'baloa-structure-auditor-seo' ); ?></strong>
            <span><?php echo esc_html__( 'Descarga el reporte completo', 'baloa-structure-auditor-seo' ); ?></span>
          </div>
        </div>
        <div class="baloa-dropdown-item" data-format="action_plan" role="menuitem">
          <span class="item-icon"><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'zap', [ 'size' => 16 ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
          <div class="item-desc">
            <strong><?php echo esc_html__( 'Plan de Acción (PDF)', 'baloa-structure-auditor-seo' ); ?></strong>
            <span><?php echo esc_html__( 'Soluciones paso a paso', 'baloa-structure-auditor-seo' ); ?></span>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
    
    <?php do_action( 'baloa_structure_auditor_seo_topbar_actions' ); ?>
  </header>

  <!-- Banner de Advertencia de Lote -->
  <div id="baloa-batch-warning-banner" class="baloa-warning-banner" style="display:none; margin: 10px 40px 0 40px;">
    <span class="warning-icon">⏳</span>
    <span class="warning-text"><?php echo esc_html__( 'El escaneo masivo de sitio o recursos descubrirá y procesará múltiples páginas en lote. Esta acción requerirá un poco más de tiempo.', 'baloa-structure-auditor-seo' ); ?></span>
  </div>

  <div class="content">
    <!-- VISTA: RESUMEN -->
    <div id="view-resumen" class="baloa-view" x-show="state.activeModule === 'resumen'">
      <div class="dash-kpis<?php if ( ! $bsa_is_premium ) { echo ' dash-kpis--free'; } ?>">
        <!-- 1. SEO Score -->
        <div class="kpi-card">
          <div class="kpi-title"><?php echo esc_html__( 'SEO Score', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="score-circle-wrapper">
            <svg class="score-circle-svg" viewBox="0 0 90 90">
              <circle class="score-circle-bg" cx="45" cy="45" r="40"></circle>
              <circle class="score-circle-value" id="baloa-global-donut" cx="45" cy="45" r="40"></circle>
            </svg>
            <div class="score-circle-text">
              <div class="score-circle-big" id="baloa-global-score">—</div>
              <div class="score-circle-small">/100</div>
            </div>
          </div>
          <div class="kpi-footer good" id="baloa-global-status"><?php echo esc_html__( 'Sin datos', 'baloa-structure-auditor-seo' ); ?></div>
        </div>

        <!-- 2. Legibilidad -->
        <div class="kpi-card">
          <div class="kpi-title"><?php echo esc_html__( 'Legibilidad', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="score-circle-text" style="position:relative; transform:none; top:0; left:0; margin-bottom:12px;">
            <div style="display:flex; align-items:baseline; justify-content:center; gap:4px">
              <span class="score-circle-big" id="baloa-read-score">—</span>
              <span class="score-circle-small">/100</span>
            </div>
          </div>
          <div class="kpi-footer good" id="baloa-read-status"><?php echo esc_html__( 'Sin datos', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="sparkline" style="background:#f1f5f9; border-radius:4px; opacity:0.6"></div>
        </div>

        <?php if ( $bsa_is_premium ) : ?>
        <!-- 3. IA / Visibilidad -->
        <div class="kpi-card">
          <div class="kpi-title"><?php echo esc_html__( 'IA / Visibilidad', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="score-circle-text" style="position:relative; transform:none; top:0; left:0; margin-bottom:12px;">
            <div style="display:flex; align-items:baseline; justify-content:center; gap:4px">
              <span class="score-circle-big" id="baloa-ai-score">—</span>
              <span class="score-circle-small">/100</span>
            </div>
          </div>
          <div class="kpi-footer warning" id="baloa-ai-status"><?php echo esc_html__( 'Sin datos', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="sparkline" style="background:#f1f5f9; border-radius:4px; opacity:0.6"></div>
        </div>
        <?php endif; ?>

        <!-- 4. Problemas encontrados -->
        <div class="kpi-card" style="justify-content:flex-start">
          <div class="kpi-title" style="margin-bottom:0"><?php echo esc_html__( 'Problemas encontrados', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="prob-stats-list">
            <div class="prob-stat-item">
              <div class="prob-stat-icon crit">!</div>
              <div class="prob-stat-val" id="baloa-count-crit">0</div>
              <span><?php echo esc_html__( 'Críticos', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
            <div class="prob-stat-item">
              <div class="prob-stat-icon warn">!</div>
              <div class="prob-stat-val" id="baloa-count-warn">0</div>
              <span><?php echo esc_html__( 'Advertencias', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
            <div class="prob-stat-item">
              <div class="prob-stat-icon pass">✓</div>
              <div class="prob-stat-val" id="baloa-count-pass">0</div>
              <span><?php echo esc_html__( 'Correctos', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
            <div class="prob-stat-item">
              <div class="prob-stat-icon muted">⊘</div>
              <div class="prob-stat-val" id="baloa-count-skipped">0</div>
              <span><?php echo esc_html__( 'No analizados', 'baloa-structure-auditor-seo' ); ?></span>
            </div>
          </div>
        </div>

        <!-- 5. Tiempo estimado -->
        <div class="kpi-card" id="baloa-time-kpi-card" style="background:#f8fafc; align-items:center; justify-content:center;">
          <div class="time-kpi-icon">🕒</div>
          <div class="time-kpi-val" id="baloa-time-est">— <span>min</span></div>
          <div class="time-kpi-sub" id="baloa-time-sub"><?php echo esc_html__( 'para resolver todo', 'baloa-structure-auditor-seo' ); ?></div>
          <?php if ( $bsa_is_premium ) : ?>
          <button type="button" id="baloa-action-plan-btn" class="btn-action-light"><?php echo esc_html__( 'Ver plan de acción', 'baloa-structure-auditor-seo' ); ?></button>
          <?php endif; ?>
        </div>

        <!-- 5 (ALT). Estado de WordPress -->
        <div class="kpi-card" id="baloa-wp-kpi-card" style="display:none; align-items:center; justify-content:center; background:rgba(79, 142, 247, 0.05); border-color:rgba(79, 142, 247, 0.15);">
          <div class="wp-kpi-icon" style="font-size:24px; margin-bottom:8px;">🌐</div>
          <div class="wp-kpi-title" style="font-size:13px; font-weight:700; color:var(--text-primary); margin-bottom:4px;"><?php echo esc_html__( 'Sitio WordPress', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="wp-kpi-val" id="baloa-wp-score-avg" style="font-size:28px; font-weight:800; text-align:center;">—</div>
          <div class="wp-kpi-sub" id="baloa-wp-status-text" style="text-align:center; font-size:11px; color:var(--text-muted);"><?php echo esc_html__( 'Cargando contenido...', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
      </div>

      <!-- Tarjeta de Puntuacion de IA -->
      <div class="ai-card">
        <div class="ai-card-left">
          <div class="ai-label"><?php echo esc_html__( 'PUNTUACIÓN DE IA', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="ai-score-row">
            <span class="ai-score-num" id="baloa-ai-card-score">—</span>
            <span class="ai-score-max">/100</span>
          </div>
          <div class="ai-score-label" id="baloa-ai-label">—</div>
          <div class="ai-desc" id="baloa-ai-desc"><?php echo esc_html__( 'Realiza un análisis para evaluar la visibilidad en sistemas de IA.', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
        <div class="ai-card-right">
          <div class="ai-subscores">
            <div class="ai-subscore-title"><?php echo esc_html__( 'Desglose de visibilidad IA', 'baloa-structure-auditor-seo' ); ?></div>
            <div class="ai-subscore-row">
              <span class="ai-subscore-label"><?php echo esc_html__( 'AEO', 'baloa-structure-auditor-seo' ); ?> <span class="ai-subscore-weight">50%</span></span>
              <div class="ai-subscore-track"><div class="ai-subscore-bar" id="baloa-ai-bar-aeo"></div></div>
              <span class="ai-subscore-val" id="baloa-ai-val-aeo">—</span>
            </div>
            <div class="ai-subscore-row">
              <span class="ai-subscore-label"><?php echo esc_html__( 'LLMs', 'baloa-structure-auditor-seo' ); ?> <span class="ai-subscore-weight">25%</span></span>
              <div class="ai-subscore-track"><div class="ai-subscore-bar" id="baloa-ai-bar-llms"></div></div>
              <span class="ai-subscore-val" id="baloa-ai-val-llms">—</span>
            </div>
            <div class="ai-subscore-row">
              <span class="ai-subscore-label"><?php echo esc_html__( 'GEO', 'baloa-structure-auditor-seo' ); ?> <span class="ai-subscore-weight">25%</span></span>
              <div class="ai-subscore-track"><div class="ai-subscore-bar" id="baloa-ai-bar-geo"></div></div>
              <span class="ai-subscore-val" id="baloa-ai-val-geo">—</span>
            </div>
          </div>
          <div class="ai-importance">
            <div class="ai-importance-title"><?php echo esc_html__( '¿Por qué importa?', 'baloa-structure-auditor-seo' ); ?></div>
            <p class="ai-importance-text"><?php echo esc_html__( 'Cada vez más búsquedas pasan por asistentes de IA. Una buena puntuación significa que tu contenido es citado y recomendado por sistemas como ChatGPT, Gemini, Perplexity y otros motores de IA generativa.', 'baloa-structure-auditor-seo' ); ?></p>
          </div>
          <div class="ai-tip-box" id="baloa-ai-tip-box">
            <div class="ai-tip-label">💡 <?php echo esc_html__( 'Tip clave', 'baloa-structure-auditor-seo' ); ?></div>
            <p class="ai-tip-text" id="baloa-ai-tip-text"><?php echo esc_html__( 'Ejecuta un análisis para recibir un tip personalizado según tu puntuación.', 'baloa-structure-auditor-seo' ); ?></p>
          </div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title" id="baloa-prob-section-title"><?php echo esc_html__( 'Problemas por Prioridad: Resumen General', 'baloa-structure-auditor-seo' ); ?></div>
      </div>

      <!-- NUEVO: Barra de Búsqueda y Filtros de Problemas -->
      <div class="baloa-problems-filter-bar">
        <div class="filter-chips">
          <button type="button" class="filter-chip active" data-severity="all">
            <?php echo esc_html__( 'Todos', 'baloa-structure-auditor-seo' ); ?> <span class="chip-count" id="chip-count-all">0</span>
          </button>
          <button type="button" class="filter-chip chip-crit" data-severity="critical">
            <?php echo esc_html__( 'Críticos', 'baloa-structure-auditor-seo' ); ?> <span class="chip-count" id="chip-count-crit">0</span>
          </button>
          <button type="button" class="filter-chip chip-warn" data-severity="warning">
            <?php echo esc_html__( 'Advertencias', 'baloa-structure-auditor-seo' ); ?> <span class="chip-count" id="chip-count-warn">0</span>
          </button>
          <button type="button" id="btn-autofix-all-problems" class="filter-chip" style="background: rgba(16, 185, 129, 0.1); color: var(--green); border-color: rgba(16, 185, 129, 0.2); display: none; margin-left: 8px;">
            ✨ <?php echo esc_html__( 'Aplicar todos los Auto-fixes', 'baloa-structure-auditor-seo' ); ?>
          </button>
        </div>
        <div class="problems-search-wrap">
          <span class="search-icon" aria-hidden="true">🔍</span>
          <input type="text" id="baloa-problems-search" placeholder="<?php echo esc_attr__( 'Buscar problema...', 'baloa-structure-auditor-seo' ); ?>" />
          <button type="button" id="baloa-search-clear" class="search-clear-btn" style="display: none;" title="<?php echo esc_attr__( 'Limpiar búsqueda', 'baloa-structure-auditor-seo' ); ?>">&times;</button>
        </div>
      </div>

      <!-- Contenedor con Scroll para la Lista de Problemas -->
      <div class="baloa-problems-scroll-container">
        <div id="baloa-problems-list">
          <div style="text-align:center; color:var(--text-muted); padding:40px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
            <?php echo esc_html__( 'Ingresa una URL y presiona analizar.', 'baloa-structure-auditor-seo' ); ?>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de Social Preview (Visible solo para Metatags) -->
      <div id="baloa-social-preview-panel" class="baloa-social-preview-panel">
        <h3>
          <span><?php echo \BaloaStructureAuditorSEO\UI\Icon::render( 'image', [ 'size' => 20, 'inline' => true ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span> <?php echo esc_html__( 'Previsualización en Redes Sociales', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        
        <div class="social-preview-grid">
          <!-- Facebook Card -->
          <div class="facebook-mockup" style="background:#18191a; border:1px solid #3e4042; border-radius:8px; overflow:hidden; font-family:Helvetica, Arial, sans-serif; color:#e4e6eb; max-width:500px; margin:0 auto; width:100%;">
            <div style="padding:12px; display:flex; align-items:center; gap:8px; border-bottom:1px solid #2f3031;">
              <div style="width:36px; height:36px; border-radius:50%; background:#3a3b3c; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:14px; color:#fff;">B</div>
              <div>
                <div style="font-size:14px; font-weight:bold; color:#e4e6eb;"><?php echo esc_html__( 'Tu Marca', 'baloa-structure-auditor-seo' ); ?></div>
                <div style="font-size:12px; color:#b0b3b8;"><?php echo esc_html__( 'Publicidad / Recomendado', 'baloa-structure-auditor-seo' ); ?></div>
              </div>
            </div>
            <div style="padding:12px; font-size:14px; line-height:1.4;" class="fb-post-text"><?php echo esc_html__( 'Échale un vistazo a nuestro nuevo artículo...', 'baloa-structure-auditor-seo' ); ?></div>
            <div class="fb-preview-img-box" style="height:200px; background:#242526; display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative;">
              <img class="fb-preview-img" src="" style="width:100%; height:100%; object-fit:cover; display:none;" />
              <div class="fb-preview-placeholder" style="color:#8a8d91; font-size:12px;"><?php echo esc_html__( 'Sin imagen destacada (Falta og:image)', 'baloa-structure-auditor-seo' ); ?></div>
            </div>
            <div style="padding:12px; background:#242526; border-top:1px solid #3e4042;">
              <div class="fb-preview-domain" style="font-size:12px; color:#b0b3b8; text-transform:uppercase; margin-bottom:4px;"><?php echo esc_html__( 'TUDOMINIO.COM', 'baloa-structure-auditor-seo' ); ?></div>
              <div class="fb-preview-title" style="font-size:16px; font-weight:bold; color:#e4e6eb; margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo esc_html__( 'Título del Post (og:title)', 'baloa-structure-auditor-seo' ); ?></div>
              <div class="fb-preview-desc" style="font-size:13px; color:#b0b3b8; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.3;"><?php echo esc_html__( 'Descripción corta del post. Optimiza el texto en la etiqueta og:description.', 'baloa-structure-auditor-seo' ); ?></div>
            </div>
          </div>
          
          <!-- Twitter/X Card -->
          <div class="twitter-mockup" style="background:#000000; border:1px solid #2f3336; border-radius:12px; overflow:hidden; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#e7e9ea; max-width:500px; margin:0 auto; width:100%;">
            <div style="padding:12px; display:flex; align-items:center; gap:8px;">
              <div style="width:36px; height:36px; border-radius:50%; background:#2f3336; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:14px; color:#fff;">𝕏</div>
              <div>
                <div style="font-size:14px; font-weight:bold; color:#e7e9ea; display:flex; align-items:center; gap:4px;"><?php echo esc_html__( 'Tu Cuenta', 'baloa-structure-auditor-seo' ); ?> <span style="font-size:12px; color:#71767b; font-weight:normal;">@tu_cuenta</span></div>
                <div style="font-size:12px; color:#71767b;"><?php echo esc_html__( 'Ahora', 'baloa-structure-auditor-seo' ); ?></div>
              </div>
            </div>
            <div style="padding:12px; padding-top:0; font-size:14px; line-height:1.4;" class="tw-post-text"><?php echo esc_html__( 'Aquí un adelanto de nuestro contenido...', 'baloa-structure-auditor-seo' ); ?></div>
            <div style="margin:12px; margin-top:0; border:1px solid #2f3336; border-radius:16px; overflow:hidden;">
              <div class="tw-preview-img-box" style="height:180px; background:#16181c; display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative; border-bottom:1px solid #2f3336;">
                <img class="tw-preview-img" src="" style="width:100%; height:100%; object-fit:cover; display:none;" />
                <div class="tw-preview-placeholder" style="color:#71767b; font-size:12px;"><?php echo esc_html__( 'Falta twitter:image / og:image', 'baloa-structure-auditor-seo' ); ?></div>
              </div>
              <div style="padding:12px; background:#000000;">
                <div class="tw-preview-domain" style="font-size:12px; color:#71767b; margin-bottom:2px;"><?php echo esc_html__( 'tudominio.com', 'baloa-structure-auditor-seo' ); ?></div>
                <div class="tw-preview-title" style="font-size:14px; font-weight:bold; color:#e7e9ea; margin-bottom:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo esc_html__( 'Título del Post (twitter:title)', 'baloa-structure-auditor-seo' ); ?></div>
                <div class="tw-preview-desc" style="font-size:13px; color:#71767b; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.3;"><?php echo esc_html__( 'Descripción en twitter:description.', 'baloa-structure-auditor-seo' ); ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="split-bottom">
        <div class="qw-card">
          <div class="qw-header" style="justify-content: space-between; display: flex; width: 100%; align-items: center;">
            <div style="display:flex; align-items:center; gap:8px;">
              <span class="qw-icon" id="baloa-qw-icon-symbol">⚡</span> 
              <span id="baloa-qw-title-text"><?php echo esc_html__( 'Quick wins', 'baloa-structure-auditor-seo' ); ?></span> (<span id="baloa-qw-count">0</span>)
            </div>
            <div id="baloa-wp-toggle-group" class="wp-toggle-group" style="display:none; gap:6px;">
              <button type="button" class="wp-toggle-btn active" data-type="posts"><?php echo esc_html__( 'Entradas', 'baloa-structure-auditor-seo' ); ?></button>
              <button type="button" class="wp-toggle-btn" data-type="pages"><?php echo esc_html__( 'Páginas', 'baloa-structure-auditor-seo' ); ?></button>
            </div>
          </div>
          <div class="qw-list" id="baloa-qw-list">
            <div style="color:var(--text-muted); font-size:13px"><?php echo esc_html__( 'Sin quick wins sugeridos.', 'baloa-structure-auditor-seo' ); ?></div>
          </div>
          <?php if ( $bsa_is_premium ) : ?>
          <button type="button" class="btn-qw" id="btn-qw-apply" disabled>🌟 <?php echo esc_html__( 'Aplicar todas las sugerencias', 'baloa-structure-auditor-seo' ); ?></button>
          <?php endif; ?>
        </div>

        <div class="ok-card">
          <div class="ok-header"><span class="ok-icon">✓</span> <?php echo esc_html__( 'Correctos', 'baloa-structure-auditor-seo' ); ?> (<span id="baloa-ok-count">0</span>)</div>
          <div class="qw-list" id="baloa-ok-list">
             <div style="color:var(--text-muted); font-size:13px"><?php echo esc_html__( 'Sin checks correctos.', 'baloa-structure-auditor-seo' ); ?></div>
          </div>
        </div>
      </div>

      <div class="tip-card">
        <div class="tip-icon">✨</div>
        <div class="tip-content">
          <div class="tip-label"><?php echo esc_html__( 'Tip IA', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="tip-text" id="baloa-tip-text"><?php echo esc_html__( 'Completa los campos recomendados y mejorarás significativamente tu visibilidad.', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
        <button type="button" class="btn-tip" id="btn-tip-ia" @click.prevent="setModule('recommendations')"><?php echo esc_html__( 'Ver recomendaciones IA →', 'baloa-structure-auditor-seo' ); ?></button>
      </div>

    </div> <!-- /view-resumen -->

    <!-- VISTA: MÓDULO INDIVIDUAL (Análisis por módulo) -->
    <div id="view-module" class="baloa-view" x-show="state.activeModule !== 'resumen' && state.activeModule !== 'sitemap' && state.activeModule !== 'recommendations' && state.activeModule !== 'entities' && state.activeModule !== 'competitors'" style="display:none;">
      <!-- Module Hero: Score + Descripción -->
      <div class="module-hero">
        <div class="module-hero-left">
          <div class="module-hero-icon" id="baloa-module-icon"></div>
          <div class="module-hero-info">
            <h2 class="module-hero-title" id="baloa-module-title">—</h2>
            <p class="module-hero-desc" id="baloa-module-desc"><?php echo esc_html__( 'Selecciona un módulo para ver sus resultados detallados.', 'baloa-structure-auditor-seo' ); ?></p>
          </div>
        </div>
        <div class="module-hero-right">
          <span class="module-hero-badge" id="baloa-module-badge-label">—</span>
          <div class="score-circle-wrapper" style="margin: 0;">
            <svg class="score-circle-svg" viewBox="0 0 90 90">
              <circle class="score-circle-bg" cx="45" cy="45" r="40"></circle>
              <circle class="score-circle-value" id="baloa-module-donut" cx="45" cy="45" r="40"></circle>
            </svg>
            <div class="score-circle-text">
              <div class="score-circle-big" id="baloa-module-score">—</div>
              <div class="score-circle-small">/100</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Module Quick Stats -->
      <div class="module-stats-row" id="baloa-module-stats">
        <div class="module-stat-item crit">
          <div class="module-stat-val" id="baloa-module-count-crit">0</div>
          <span><?php echo esc_html__( 'Críticos', 'baloa-structure-auditor-seo' ); ?></span>
        </div>
        <div class="module-stat-item warn">
          <div class="module-stat-val" id="baloa-module-count-warn">0</div>
          <span><?php echo esc_html__( 'Advertencias', 'baloa-structure-auditor-seo' ); ?></span>
        </div>
        <div class="module-stat-item pass">
          <div class="module-stat-val" id="baloa-module-count-pass">0</div>
          <span><?php echo esc_html__( 'Correctos', 'baloa-structure-auditor-seo' ); ?></span>
        </div>
      </div>

      <!-- Filter Bar (same data-severity attributes, events handled globally) -->
      <div class="baloa-problems-filter-bar">
        <div class="filter-chips">
          <button type="button" class="filter-chip active" data-severity="all">
            <?php echo esc_html__( 'Todos', 'baloa-structure-auditor-seo' ); ?> <span class="chip-count" id="mod-chip-count-all">0</span>
          </button>
          <button type="button" class="filter-chip chip-crit" data-severity="critical">
            <?php echo esc_html__( 'Críticos', 'baloa-structure-auditor-seo' ); ?> <span class="chip-count" id="mod-chip-count-crit">0</span>
          </button>
          <button type="button" class="filter-chip chip-warn" data-severity="warning">
            <?php echo esc_html__( 'Advertencias', 'baloa-structure-auditor-seo' ); ?> <span class="chip-count" id="mod-chip-count-warn">0</span>
          </button>
        </div>
        <div class="problems-search-wrap">
          <span class="search-icon" aria-hidden="true">🔍</span>
          <input type="text" id="baloa-module-problems-search" placeholder="<?php echo esc_attr__( 'Buscar problema...', 'baloa-structure-auditor-seo' ); ?>" />
          <button type="button" id="baloa-module-search-clear" class="search-clear-btn" style="display: none;" title="<?php echo esc_attr__( 'Limpiar búsqueda', 'baloa-structure-auditor-seo' ); ?>">&times;</button>
        </div>
      </div>

      <!-- Problems List -->
      <div class="baloa-problems-scroll-container">
        <div id="baloa-module-problems-list">
          <div style="text-align:center; color:var(--text-muted); padding:40px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
            <?php echo esc_html__( 'Realiza un análisis para ver los problemas de este módulo.', 'baloa-structure-auditor-seo' ); ?>
          </div>
        </div>
      </div>

      <!-- Passed Checks Section -->
      <div class="ok-card" id="baloa-module-ok-section" style="display:none;">
        <div class="ok-header"><span class="ok-icon">✓</span> <?php echo esc_html__( 'Correctos', 'baloa-structure-auditor-seo' ); ?> (<span id="baloa-module-ok-count">0</span>)</div>
        <div class="qw-list" id="baloa-module-ok-list">
          <div style="color:var(--text-muted); font-size:13px"><?php echo esc_html__( 'Sin checks correctos.', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
      </div>

      <!-- Module Tip -->
      <div class="tip-card" id="baloa-module-tip" style="display:none;">
        <div class="tip-icon">💡</div>
        <div class="tip-content">
          <div class="tip-label"><?php echo esc_html__( 'Tip del módulo', 'baloa-structure-auditor-seo' ); ?></div>
          <div class="tip-text" id="baloa-module-tip-text"></div>
        </div>
        <button type="button" class="btn-tip" onclick="document.getElementById('baloa-glossary-link').click();"><?php echo esc_html__( 'Ver en Glosario →', 'baloa-structure-auditor-seo' ); ?></button>
      </div>

      <!-- Module Details (raw data specific to module) -->
      <div id="baloa-module-details-section" style="display:none;"></div>
    </div> <!-- /view-module -->

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: EXPLORADOR DE SITIO / SITEMAP -->
    <div id="view-sitemap" class="baloa-view" x-show="state.activeModule === 'sitemap'" style="display:none; position:relative;">
      <div class="sitemap-explorer-header" style="margin-bottom: 20px;">
        <h2 class="sitemap-explorer-title" style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin-bottom: 6px;">🗺️ <?php echo esc_html__( 'Explorador de Sitio & Sitemap', 'baloa-structure-auditor-seo' ); ?></h2>
        <p class="sitemap-explorer-desc" style="color: var(--text-secondary); font-size: 13px; line-height: 1.5;"><?php echo esc_html__( 'Descubre todas las páginas de tu sitio escaneando el sitemap.xml. Analiza las URLs en lote para obtener un diagnóstico general o selecciona una para optimizarla a fondo.', 'baloa-structure-auditor-seo' ); ?></p>
      </div>

      <!-- Tarjeta de Escaneo -->
      <div class="sitemap-scanner-card" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
        <div class="sitemap-scanner-inputs" style="display: flex; gap: 12px; align-items: flex-end;">
          <div class="sitemap-input-wrap" style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
            <label for="baloa-sitemap-url-input" class="sitemap-input-label" style="font-size: 12px; font-weight: 700; color: var(--text-secondary);"><?php echo esc_html__( 'URL del Sitemap o del Sitio', 'baloa-structure-auditor-seo' ); ?></label>
            <input type="url" id="baloa-sitemap-url-input" class="url-input" placeholder="<?php echo esc_attr__( 'https://tudominio.com/wp-sitemap.xml', 'baloa-structure-auditor-seo' ); ?>" />
          </div>
          <button type="button" id="baloa-sitemap-discover-btn" class="btn btn-primary" style="height: 38px;">🔍 <?php echo esc_html__( 'Descubrir Páginas', 'baloa-structure-auditor-seo' ); ?></button>
        </div>
        <div id="baloa-sitemap-scan-status" class="sitemap-scan-status-msg" style="display:none; margin-top:12px; font-size:13px; font-weight:600; color:var(--text-secondary);"></div>
      </div>

      <!-- Panel de Control y Progreso Lote (Oculto inicialmente) -->
      <div id="baloa-sitemap-controls-panel" class="sitemap-controls-panel" style="display:none; background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
        <div class="sitemap-summary-info" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
          <span id="baloa-sitemap-summary-text" style="font-size: 14px; color: var(--text-primary);"><?php echo esc_html__( 'Se encontraron', 'baloa-structure-auditor-seo' ); ?> <strong id="baloa-sitemap-count-badge" style="font-size: 16px; color: var(--accent-blue);">0</strong> <?php echo esc_html__( 'páginas en el sitemap.', 'baloa-structure-auditor-seo' ); ?></span>
          <div class="sitemap-batch-actions" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <div class="sitemap-keyword-batch-wrap" style="display:flex; align-items:center; gap:8px;">
              <input type="text" id="baloa-sitemap-batch-keyword" class="url-input" style="width:180px; padding:8px 12px; font-size:12px;" placeholder="<?php echo esc_attr__( 'Palabra clave opcional', 'baloa-structure-auditor-seo' ); ?>" />
            </div>
            <button type="button" id="baloa-sitemap-batch-btn" class="btn btn-primary" style="background:var(--green)">⚡ <?php echo esc_html__( 'Iniciar Análisis Masivo', 'baloa-structure-auditor-seo' ); ?></button>
            <button type="button" id="baloa-sitemap-clear-btn" class="btn btn-secondary"><?php echo esc_html__( 'Limpiar lista', 'baloa-structure-auditor-seo' ); ?></button>
            <button type="button" id="baloa-sitemap-export-btn" class="btn btn-secondary" style="display: none; background: rgba(16, 185, 129, 0.1); color: var(--green); border-color: rgba(16, 185, 129, 0.2);">⬆ <?php echo esc_html__( 'Exportar Lote (CSV)', 'baloa-structure-auditor-seo' ); ?></button>
          </div>
        </div>

        <!-- Barra de Progreso Lote -->
        <div id="baloa-sitemap-progress-wrap" class="sitemap-progress-wrap" style="display:none; margin-top: 16px; border-top: 1px solid var(--border); padding-top: 16px;">
          <div class="sitemap-progress-header" style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 6px;">
            <span><?php echo esc_html__( 'Procesando páginas:', 'baloa-structure-auditor-seo' ); ?> <strong id="baloa-sitemap-progress-count" style="color: var(--text-primary);">0/0</strong></span>
            <span id="baloa-sitemap-progress-percent" style="color: var(--accent-blue);">0%</span>
          </div>
          <div class="sitemap-progress-bar-bg" style="width: 100%; height: 8px; background: var(--bg-secondary); border-radius: 4px; overflow: hidden;">
            <div id="baloa-sitemap-progress-bar-fill" class="sitemap-progress-bar-fill" style="width:0%; height: 100%; background: linear-gradient(135deg, var(--green), var(--green-dim)); transition: width 0.3s ease; border-radius: 4px;"></div>
          </div>
        </div>
      </div>

      <!-- Tabla de Páginas Descubiertas -->
      <div id="baloa-sitemap-table-container" class="sitemap-table-container" style="display:none; margin-top:16px;">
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
    <div id="view-entities" class="baloa-view" x-show="state.activeModule === 'entities'" style="display:none; position:relative;">
      <div id="baloa-entities-map-container">
        <div style="text-align:center; padding:40px; color:var(--text-muted);">
          <?php echo esc_html__( 'Realiza un análisis primero para ver el mapa de autoridad temática.', 'baloa-structure-auditor-seo' ); ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- VISTA: RECOMENDACIONES IA -->
    <div id="view-recommendations" class="baloa-view" x-show="state.activeModule === 'recommendations'" style="display:none; position:relative;">
      <div class="recommendations-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
          <h2 style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span>🧠</span> <?php echo esc_html__( 'Recomendaciones del Grupo de Expertos', 'baloa-structure-auditor-seo' ); ?>
            <span id="baloa-ai-dynamic-badge" class="baloa-badge-contextual" style="display:none; background:linear-gradient(135deg, #10b981, #059669); color:#fff; font-size:10px; padding:2px 8px; border-radius:12px; font-weight:700; margin-left:8px; vertical-align:middle; text-transform:uppercase;">
                ✦ <?php echo esc_html__( 'Contextual', 'baloa-structure-auditor-seo' ); ?>
            </span>
          </h2>
          <p style="color: var(--text-secondary); font-size: 13px; margin: 0; line-height: 1.5;">
            <?php echo esc_html__( 'Análisis semántico consolidado de nuestro equipo experto impulsado por IA para auditar accesibilidad, visibilidad e infraestructura.', 'baloa-structure-auditor-seo' ); ?>
          </p>
        </div>
        
        <!-- Motor de IA Selector Dinámico -->
        <?php if ( $bsa_is_premium ) : ?>
        <?php
        // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
        $openai_key  = ! empty( $bsa_options['openai_api_key'] );
        // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
        $gemini_key  = ! empty( $bsa_options['gemini_api_key'] );
        // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
        $claude_key  = ! empty( $bsa_options['claude_api_key'] );
        // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
        $active_prov = $bsa_options['ai_provider'] ?? 'default';
        ?>
        <div class="ai-provider-selector-wrap" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 6px 12px; display:flex; align-items:center; gap:8px;">
          <span style="font-size: 12px; font-weight:700; color:var(--text-secondary);"><?php echo esc_html__( 'Motor Activo:', 'baloa-structure-auditor-seo' ); ?></span>
                   <select name="baloa_structure_auditor_seo_options[ai_provider]" class="baloa-input" id="baloa-ai-provider-select">
                    <option value="default" <?php selected( $active_prov, 'default' ); ?>><?php echo esc_html__( 'Ninguno (Análisis Heurístico Local)', 'baloa-structure-auditor-seo' ); ?></option>
                    <option value="openai" <?php selected( $active_prov, 'openai' ); ?> <?php disabled( $openai_key, false ); ?>>🧠 OpenAI GPT-4o <?php if ( ! $openai_key ) : ?>(<?php echo esc_html__( 'API Key Requerida', 'baloa-structure-auditor-seo' ); ?>)<?php endif; ?></option>
                    <option value="claude" <?php selected( $active_prov, 'claude' ); ?> <?php disabled( $claude_key, false ); ?>>🧠 Anthropic Claude 3.5 <?php if ( ! $claude_key ) : ?>(<?php echo esc_html__( 'API Key Requerida', 'baloa-structure-auditor-seo' ); ?>)<?php endif; ?></option>
                    <option value="gemini" <?php selected( $active_prov, 'gemini' ); ?> <?php disabled( $gemini_key, false ); ?>>♊ Google Gemini 1.5 Pro <?php if ( ! $gemini_key ) : ?>(<?php echo esc_html__( 'API Key Requerida', 'baloa-structure-auditor-seo' ); ?>)<?php endif; ?></option>
                </select>
                <div style="margin-top: 15px; padding: 12px; background: rgba(59, 130, 246, 0.05); border-left: 3px solid #3b82f6; border-radius: 4px;">
                    <p style="margin:0 0 8px; font-weight: 500; font-size: 13px;">🔒 Privacidad Total y Modelo BYOK (Trae tu propia Key)</p>
                    <p style="margin:0; font-size: 12px; color: var(--text-muted);">
                        Baloa hace el trabajo duro: lee tu código, entiende la estructura y construye un contexto avanzado. Al usar tu propia API Key, <strong>Baloa envía la información directamente al proveedor de IA</strong> sin pasar por servidores intermedios. Tus claves y los datos de tu sitio están 100% seguros y privados.<br><br>
                        <em>¿No tienes tu clave?</em> Aprende cómo obtenerlas en nuestra documentación oficial:<br>
                        <a href="https://baloa.site/docs/seo/openai-key" target="_blank" rel="noopener">Obtener clave OpenAI</a> | 
                        <a href="https://baloa.site/docs/seo/claude-key" target="_blank" rel="noopener">Obtener clave Claude</a> | 
                        <a href="https://baloa.site/docs/seo/gemini-key" target="_blank" rel="noopener">Obtener clave Gemini</a>
                    </p>
                </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- KPI Summary Cards for IA -->
      <div class="dash-kpis" style="margin-bottom: 24px;">
        <div class="kpi-card" style="padding: 16px; min-height: auto;">
          <div class="kpi-title" style="margin-bottom:4px;"><?php echo esc_html__( 'Índice de Confianza IA', 'baloa-structure-auditor-seo' ); ?></div>
          <div style="font-size: 24px; font-weight: 800; color: var(--accent-purple); display:flex; align-items:baseline; gap:4px;">
            <span id="baloa-ai-confidence-val">96</span><span style="font-size:12px; color:var(--text-muted);">%</span>
          </div>
          <div style="font-size:11px; color:var(--green); margin-top:2px;">✓ <?php echo esc_html__( 'Precisión Óptima', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
        <div class="kpi-card" style="padding: 16px; min-height: auto;">
          <div class="kpi-title" style="margin-bottom:4px;"><?php echo esc_html__( 'Expertos Colaboradores', 'baloa-structure-auditor-seo' ); ?></div>
          <div style="font-size: 24px; font-weight: 800; color: var(--text-primary);">
            3 <span style="font-size:13px; font-weight:500; color:var(--text-secondary);"><?php echo esc_html__( 'Activos', 'baloa-structure-auditor-seo' ); ?></span>
          </div>
          <div style="font-size:11px; color:var(--text-muted); margin-top:2px;"><?php echo esc_html__( 'UI-UX | SEO | WP Architect', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
        <div class="kpi-card" style="padding: 16px; min-height: auto;">
          <div class="kpi-title" style="margin-bottom:4px;"><?php echo esc_html__( 'Problemas Sugeridos', 'baloa-structure-auditor-seo' ); ?></div>
          <div style="font-size: 24px; font-weight: 800; color: var(--red); display:flex; align-items:baseline; gap:4px;" id="baloa-ai-crit-container">
            <span id="baloa-ai-crit-count">—</span>
          </div>
          <div style="font-size:11px; color:var(--text-muted); margin-top:2px;"><?php echo esc_html__( 'Por resolver e implementar', 'baloa-structure-auditor-seo' ); ?></div>
        </div>
      </div>

      <!-- Barra de Filtros por Perfil Experto -->
      <div class="baloa-problems-filter-bar" style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div class="filter-chips" style="display:flex; gap:8px;" id="baloa-ai-filter-chips">
          <button type="button" class="filter-chip active" data-role="all">
            👥 <?php echo esc_html__( 'Todos los Expertos', 'baloa-structure-auditor-seo' ); ?> (<span id="baloa-ai-count-all">0</span>)
          </button>
          <button type="button" class="filter-chip" data-role="ui_ux" style="border-left: 3px solid #3b82f6;">
            🎨 <?php echo esc_html__( 'Consultor UI-UX', 'baloa-structure-auditor-seo' ); ?> (<span id="baloa-ai-count-uiux">0</span>)
          </button>
          <button type="button" class="filter-chip" data-role="seo_geo_aeo" style="border-left: 3px solid #10b981;">
            📈 SEO-GEO-AEO (<span id="baloa-ai-count-seogeoaeo">0</span>)
          </button>
          <button type="button" class="filter-chip" data-role="wp_architect" style="border-left: 3px solid #8b5cf6;">
            ⚙️ <?php echo esc_html__( 'WP Architect', 'baloa-structure-auditor-seo' ); ?> (<span id="baloa-ai-count-wparch">0</span>)
          </button>
        </div>
        
        <div style="font-size: 11px; color: var(--text-muted); font-style:italic;">
          * <?php echo esc_html__( 'Haz clic en una tarjeta para ver la solución técnica paso a paso.', 'baloa-structure-auditor-seo' ); ?>
        </div>
      </div>

      <!-- Contenedor de la Lista de Recomendaciones de IA -->
      <div id="baloa-ai-rec-container">
        <div id="baloa-ai-rec-list" style="display:flex; flex-direction:column; gap:16px;">
          <!-- Se renderiza dinámicamente desde JS -->
          <div style="text-align:center; color:var(--text-muted); padding:48px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
            <span style="font-size:32px; display:block; margin-bottom:12px;">🔍</span>
            <?php echo esc_html__( 'Ingresa una URL en el panel superior y presiona analizar para que el grupo de expertos genere sugerencias detalladas.', 'baloa-structure-auditor-seo' ); ?>
          </div>
        </div>
      </div>
    </div> <!-- /view-recommendations -->

    <?php do_action( 'baloa_structure_auditor_seo_dashboard_views' ); ?>
  </div>
</div>
</div>


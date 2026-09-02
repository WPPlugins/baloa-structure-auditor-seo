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
<div class="seoi-dashboard-root" data-theme="<?php echo esc_attr( $bsa_theme ); ?>">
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

  <a class="nav-item active" href="#" data-module="resumen">
    <span class="nav-left"><span class="nav-icon">📊</span> Resumen</span>
  </a>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" data-module="sitemap">
    <span class="nav-left"><span class="nav-icon">🗺️</span> Explorar Sitio</span>
  </a>
  <?php endif; ?>
  <a class="nav-item" href="#" data-module="html">
    <span class="nav-left"><span class="nav-icon">🔧</span> SEO Estructural</span>
    <span class="score-badge" data-score-for="html">—</span>
  </a>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" data-module="llms">
    <span class="nav-left"><span class="nav-icon">🌐</span> GEO / LLMs</span>
    <span class="score-badge" data-score-for="llms">—</span>
  </a>
  <a class="nav-item" href="#" data-module="aeo">
    <span class="nav-left"><span class="nav-icon">📝</span> AEO / Contenido</span>
    <span class="score-badge" data-score-for="aeo">—</span>
  </a>
  <a class="nav-item" href="#" data-module="cwv">
    <span class="nav-left"><span class="nav-icon">⚡</span> Core Web Vitals</span>
    <span class="score-badge" data-score-for="cwv">—</span>
  </a>
  <?php endif; ?>
  <a class="nav-item" href="#" data-module="schema">
    <span class="nav-left"><span class="nav-icon">🔗</span> Schema</span>
    <span class="score-badge" data-score-for="schema">—</span>
  </a>
  <a class="nav-item" href="#" data-module="metatags">
    <span class="nav-left"><span class="nav-icon">🏷️</span> Metatags</span>
    <span class="score-badge" data-score-for="metatags">—</span>
  </a>
  <a class="nav-item" href="#" data-module="links">
    <span class="nav-left"><span class="nav-icon">🔗</span> Enlaces</span>
    <span class="score-badge" data-score-for="links">—</span>
  </a>
  <a class="nav-item" href="#" data-module="images">
    <span class="nav-left"><span class="nav-icon">🖼️</span> Imágenes</span>
    <span class="score-badge" data-score-for="images">—</span>
  </a>
  <a class="nav-item" href="#" data-module="readability">
    <span class="nav-left"><span class="nav-icon">📖</span> Legibilidad</span>
    <span class="score-badge" data-score-for="readability">—</span>
  </a>
  <a class="nav-item" href="#" data-module="keyword">
    <span class="nav-left"><span class="nav-icon">⭐</span> EEAT</span>
    <span class="score-badge" data-score-for="keyword">—</span>
  </a>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" data-module="entities">
    <span class="nav-left"><span class="nav-icon">🌳</span> Autoridad Temática</span>
    <span class="score-badge" data-score-for="entities">—</span>
  </a>
  <?php endif; ?>
  <?php if ( $bsa_is_premium ) : ?>
  <a class="nav-item" href="#" data-module="recommendations" style="border-left: 2px dashed var(--accent-purple);">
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
      <input id="baloa-url-input" class="url-input" type="url" value="" placeholder="https://tudominio.com/slug/" />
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
    <div id="view-resumen" class="baloa-view">
      <div class="dash-kpis">
        <!-- 1. SEO Score -->
        <div class="kpi-card">
          <div class="kpi-title">SEO Score</div>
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
          <div class="kpi-footer good" id="baloa-global-status">Sin datos</div>
        </div>

        <!-- 2. Legibilidad -->
        <div class="kpi-card">
          <div class="kpi-title">Legibilidad</div>
          <div class="score-circle-text" style="position:relative; transform:none; top:0; left:0; margin-bottom:12px;">
            <div style="display:flex; align-items:baseline; justify-content:center; gap:4px">
              <span class="score-circle-big" id="baloa-read-score">—</span>
              <span class="score-circle-small">/100</span>
            </div>
          </div>
          <div class="kpi-footer good" id="baloa-read-status">Sin datos</div>
          <div class="sparkline" style="background:#f1f5f9; border-radius:4px; opacity:0.6"></div>
        </div>

        <?php if ( $bsa_is_premium ) : ?>
        <!-- 3. IA / Visibilidad -->
        <div class="kpi-card">
          <div class="kpi-title">IA / Visibilidad</div>
          <div class="score-circle-text" style="position:relative; transform:none; top:0; left:0; margin-bottom:12px;">
            <div style="display:flex; align-items:baseline; justify-content:center; gap:4px">
              <span class="score-circle-big" id="baloa-ai-score">—</span>
              <span class="score-circle-small">/100</span>
            </div>
          </div>
          <div class="kpi-footer warning" id="baloa-ai-status">Sin datos</div>
          <div class="sparkline" style="background:#f1f5f9; border-radius:4px; opacity:0.6"></div>
        </div>
        <?php endif; ?>

        <!-- 4. Problemas encontrados -->
        <div class="kpi-card" style="justify-content:flex-start">
          <div class="kpi-title" style="margin-bottom:0">Problemas encontrados</div>
          <div class="prob-stats-list">
            <div class="prob-stat-item">
              <div class="prob-stat-icon crit">!</div>
              <div class="prob-stat-val" id="baloa-count-crit">0</div>
              <span>Críticos</span>
            </div>
            <div class="prob-stat-item">
              <div class="prob-stat-icon warn">!</div>
              <div class="prob-stat-val" id="baloa-count-warn">0</div>
              <span>Advertencias</span>
            </div>
            <div class="prob-stat-item">
              <div class="prob-stat-icon pass">✓</div>
              <div class="prob-stat-val" id="baloa-count-pass">0</div>
              <span>Correctos</span>
            </div>
          </div>
        </div>

        <!-- 5. Tiempo estimado -->
        <div class="kpi-card" id="baloa-time-kpi-card" style="background:#f8fafc; align-items:center; justify-content:center;">
          <div class="time-kpi-icon">🕒</div>
          <div class="time-kpi-val" id="baloa-time-est">— <span>min</span></div>
          <div class="time-kpi-sub" id="baloa-time-sub">para resolver todo</div>
          <?php if ( $bsa_is_premium ) : ?>
          <button type="button" id="baloa-action-plan-btn" class="btn-action-light">Ver plan de acción</button>
          <?php endif; ?>
        </div>

        <!-- 5 (ALT). Estado de WordPress -->
        <div class="kpi-card" id="baloa-wp-kpi-card" style="display:none; align-items:center; justify-content:center; background:rgba(79, 142, 247, 0.05); border-color:rgba(79, 142, 247, 0.15);">
          <div class="wp-kpi-icon" style="font-size:24px; margin-bottom:8px;">🌐</div>
          <div class="wp-kpi-title" style="font-size:13px; font-weight:700; color:var(--text-primary); margin-bottom:4px;">Sitio WordPress</div>
          <div class="wp-kpi-val" id="baloa-wp-score-avg" style="font-size:28px; font-weight:800; text-align:center;">—</div>
          <div class="wp-kpi-sub" id="baloa-wp-status-text" style="text-align:center; font-size:11px; color:var(--text-muted);">Cargando contenido...</div>
        </div>
      </div>

      <div class="section-header">
        <div class="section-title" id="baloa-prob-section-title">Problemas por Prioridad: Resumen General</div>
      </div>

      <!-- NUEVO: Barra de Búsqueda y Filtros de Problemas -->
      <div class="baloa-problems-filter-bar">
        <div class="filter-chips">
          <button type="button" class="filter-chip active" data-severity="all">
            Todos <span class="chip-count" id="chip-count-all">0</span>
          </button>
          <button type="button" class="filter-chip chip-crit" data-severity="critical">
            Críticos <span class="chip-count" id="chip-count-crit">0</span>
          </button>
          <button type="button" class="filter-chip chip-warn" data-severity="warning">
            Advertencias <span class="chip-count" id="chip-count-warn">0</span>
          </button>
          <button type="button" id="btn-autofix-all-problems" class="filter-chip" style="background: rgba(16, 185, 129, 0.1); color: var(--green); border-color: rgba(16, 185, 129, 0.2); display: none; margin-left: 8px;">
            ✨ Aplicar todos los Auto-fixes
          </button>
        </div>
        <div class="problems-search-wrap">
          <span class="search-icon" aria-hidden="true">🔍</span>
          <input type="text" id="baloa-problems-search" placeholder="Buscar problema..." />
          <button type="button" id="baloa-search-clear" class="search-clear-btn" style="display: none;" title="Limpiar búsqueda">&times;</button>
        </div>
      </div>

      <!-- Contenedor con Scroll para la Lista de Problemas -->
      <div class="baloa-problems-scroll-container">
        <div id="baloa-problems-list">
          <div style="text-align:center; color:var(--text-muted); padding:40px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
            Ingresa una URL y presiona analizar.
          </div>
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

      <!-- NUEVO: Panel de GEO / LLMs (Visible solo para LLMs) -->
      <div id="baloa-llms-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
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
              <p style="font-size:13px; margin:0;" id="baloa-llms-simulated-answer">
                Generando respuesta semántica...
              </p>
              <div style="margin-top:12px; padding-top:10px; border-top:1px solid var(--border); font-size:11px; display:flex; gap:10px;" id="baloa-llms-citations-box">
                <!-- Citaciones -->
              </div>
            </div>
          </div>
          
          <!-- Columna Derecha: Estado de Robots.txt y llms.txt -->
          <div class="llms-status-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:16px;">
            <div>
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Acceso de Agentes de IA (Robots.txt)</div>
              <div style="display:flex; flex-direction:column; gap:8px;" id="baloa-llms-bots-list">
                <!-- Dinámico -->
              </div>
            </div>

            <div style="border-top:1px solid var(--border); padding-top:12px;">
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Archivos de Visibilidad (GEO Spec)</div>
              <div style="display:flex; flex-direction:column; gap:8px;">
                <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px;">
                  <span>Estatuto /llms.txt</span>
                  <span id="baloa-llms-txt-badge" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">—</span>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px;">
                  <span>Índice /llms-full.txt</span>
                  <span id="baloa-llms-full-badge" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">—</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- NUEVO: Panel de AEO / Contenido (Visible solo para AEO) -->
      <div id="baloa-aeo-preview-panel" style="display:none; margin-bottom:24px; padding:20px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow-sm);">
        <h3 style="font-size:16px; font-weight:800; color:var(--text-primary); margin:0 0 16px 0; display:flex; align-items:center; gap:8px;">
          <span>📝</span> Visibilidad en Fragmentos Destacados y Motores de Respuesta (AEO)
        </h3>
        
        <div class="aeo-preview-grid" style="display:grid; grid-template-columns:1.2fr 0.8fr; gap:20px; min-height:220px;">
          <!-- Columna Izquierda: Simulador de Featured Snippet (Google AI Overviews / Featured Snippet) -->
          <div class="aeo-simulator-card" style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
              <span style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Simulación de Fragmento Destacado</span>
              <div class="aeo-serp-tabs" style="display:flex; gap:6px;">
                <button type="button" class="aeo-serp-tab active" data-device="desktop" style="background:var(--bg-primary); color:var(--text-primary); border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">💻 Escritorio</button>
                <button type="button" class="aeo-serp-tab" data-device="mobile" style="background:var(--bg-primary); color:var(--text-muted); border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">📱 Móvil</button>
              </div>
            </div>
            
            <div id="baloa-aeo-snippet-box" style="margin-top: 8px;">
              <!-- Dinámico -->
            </div>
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
                    <span id="baloa-aeo-faq-status" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">—</span>
                  </div>
                  <p id="baloa-aeo-faq-desc" style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;">Comprobando datos estructurados...</p>
                </div>
                
                <!-- Oraciones Definitorias -->
                <div style="border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                  <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px; margin-bottom:4px;">
                    <strong>Oraciones Definitorias</strong>
                    <span id="baloa-aeo-def-status" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">—</span>
                  </div>
                  <p id="baloa-aeo-def-desc" style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;">Buscando oraciones de definición...</p>
                </div>

                <!-- Listas de Respuesta -->
                <div style="padding-bottom: 4px;">
                  <div style="display:flex; align-items:center; justify-content:space-between; font-size:12px; margin-bottom:4px;">
                    <strong>Listas de Respuesta</strong>
                    <span id="baloa-aeo-list-status" style="font-size:10px; font-weight:bold; padding:2px 6px; border-radius:4px;">—</span>
                  </div>
                  <p id="baloa-aeo-list-desc" style="font-size:11px; color:var(--text-secondary); margin:0; line-height:1.4;">Buscando listas estructuradas...</p>
                </div>
              </div>
            </div>

            <div style="border-top:1px solid var(--border); padding-top:12px; flex-grow:1; display:flex; flex-direction:column;">
              <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:8px;">Pares Pregunta-Respuesta (DOM)</div>
              <div id="baloa-aeo-qa-list" style="overflow-y:auto; max-height:140px; display:flex; flex-direction:column; gap:8px;">
                <!-- Dinámico -->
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
              <span id="baloa-qw-title-text">Quick wins</span> (<span id="baloa-qw-count">0</span>)
            </div>
            <div id="baloa-wp-toggle-group" class="wp-toggle-group" style="display:none; gap:6px;">
              <button type="button" class="wp-toggle-btn active" data-type="posts">Entradas</button>
              <button type="button" class="wp-toggle-btn" data-type="pages">Páginas</button>
            </div>
          </div>
          <div class="qw-list" id="baloa-qw-list">
            <div style="color:var(--text-muted); font-size:13px">Sin quick wins sugeridos.</div>
          </div>
          <button type="button" class="btn-qw" id="btn-qw-apply" disabled>🌟 Aplicar todas las sugerencias</button>
        </div>

        <div class="ok-card">
          <div class="ok-header"><span class="ok-icon">✓</span> Correctos (<span id="baloa-ok-count">0</span>)</div>
          <div class="qw-list" id="baloa-ok-list">
             <div style="color:var(--text-muted); font-size:13px">Sin checks correctos.</div>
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
    <div id="view-sitemap" class="baloa-view" style="display:none; position:relative;">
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
          <button type="button" id="baloa-sitemap-discover-btn" class="btn btn-primary" style="height: 38px;">🔍 Descubrir Páginas</button>
        </div>
        <div id="baloa-sitemap-scan-status" class="sitemap-scan-status-msg" style="display:none; margin-top:12px; font-size:13px; font-weight:600; color:var(--text-secondary);"></div>
      </div>

      <!-- Panel de Control y Progreso Lote (Oculto inicialmente) -->
      <div id="baloa-sitemap-controls-panel" class="sitemap-controls-panel" style="display:none; background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
        <div class="sitemap-summary-info" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
          <span id="baloa-sitemap-summary-text" style="font-size: 14px; color: var(--text-primary);">Se encontraron <strong id="baloa-sitemap-count-badge" style="font-size: 16px; color: var(--accent-blue);">0</strong> páginas en el sitemap.</span>
          <div class="sitemap-batch-actions" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <div class="sitemap-keyword-batch-wrap" style="display:flex; align-items:center; gap:8px;">
              <input type="text" id="baloa-sitemap-batch-keyword" class="url-input" style="width:180px; padding:8px 12px; font-size:12px;" placeholder="Palabra clave opcional" />
            </div>
            <button type="button" id="baloa-sitemap-batch-btn" class="btn btn-primary" style="background:var(--green)">⚡ Iniciar Análisis Masivo</button>
            <button type="button" id="baloa-sitemap-clear-btn" class="btn btn-secondary">Limpiar lista</button>
            <button type="button" id="baloa-sitemap-export-btn" class="btn btn-secondary" style="display: none; background: rgba(16, 185, 129, 0.1); color: var(--green); border-color: rgba(16, 185, 129, 0.2);">⬆ Exportar Lote (CSV)</button>
          </div>
        </div>

        <!-- Barra de Progreso Lote -->
        <div id="baloa-sitemap-progress-wrap" class="sitemap-progress-wrap" style="display:none; margin-top: 16px; border-top: 1px solid var(--border); padding-top: 16px;">
          <div class="sitemap-progress-header" style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 6px;">
            <span>Procesando páginas: <strong id="baloa-sitemap-progress-count" style="color: var(--text-primary);">0/0</strong></span>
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

    <!-- VISTA: AUTORIDAD TEMÁTICA -->
    <div id="view-entities" class="baloa-view" style="display:none; position:relative;">
      <div id="baloa-entities-map-container" style="display:grid; grid-template-columns: 1.6fr 0.9fr; gap:20px;">
        <!-- Columna Izquierda: El Muro Semántico de Ladrillos -->
        <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <div>
              <h3 style="margin:0 0 4px 0; font-size:16px; font-weight:800; color:var(--text-primary);">Muro de Autoridad Temática (Topical Wall)</h3>
              <p style="margin:0; font-size:11px; color:var(--text-muted);">Los ladrillos verdes representan conceptos cubiertos. Los grises/punteados son brechas de conocimiento que debilitan tu muro.</p>
            </div>
            <span id="baloa-entities-niche-badge" style="font-size:10px; font-weight:bold; background:rgba(6, 182, 212, 0.1); color:#06b6d4; border:1px solid rgba(6, 182, 212, 0.2); padding:2px 8px; border-radius:4px;">Nicho: Detectando...</span>
          </div>

          <!-- Muro de ladrillos interactivo -->
          <div id="baloa-entities-wall-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:12px; padding:16px; background:var(--bg-primary); border:1px solid var(--border); border-radius:8px; min-height:260px; align-content:start;">
            <!-- Ladrillos renderizados dinámicamente -->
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
                <circle id="baloa-entities-stability-circle" cx="18" cy="18" r="16" fill="none" stroke="var(--green)" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
              </svg>
              <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:20px; font-weight:800; color:var(--text-primary);">
                <span id="baloa-entities-stability-val">0</span><span style="font-size:10px; color:var(--text-muted);">%</span>
              </div>
            </div>
            <div id="baloa-entities-stability-status" style="font-size:12px; font-weight:bold; margin-top:10px; color:var(--text-primary);">Muro Inestable</div>
          </div>

          <!-- Ladrillo en Detalle (Sugerencia) -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; flex-grow:1; display:flex; flex-direction:column; gap:8px;">
            <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Detalle de Bloque Semántico</div>
            <div style="display:flex; gap:16px; align-items:center; flex-grow:1;">
              <div style="width:60px; height:60px; flex-shrink:0;">
                <img src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/atento con marco.png' ); ?>" style="width:100%; height:100%; object-fit:contain;" alt="Búho Constructor" />
              </div>
              <div id="baloa-entities-brick-detail" style="font-size:12px; color:var(--text-muted); line-height:1.5; flex-grow:1;">
                Haz clic en cualquier ladrillo del muro para auditar su peso y ver recomendaciones de inserción.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: CORE WEB VITALS -->
    <div id="view-cwv" class="baloa-view" style="display:none; position:relative;">
      <div class="cwv-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
          <h2 style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0; display:flex; align-items:center; gap:8px;">
            <span>⚡</span> Diagnóstico de Rendimiento (Core Web Vitals)
            <span id="baloa-cwv-source-badge" style="font-size:10px; font-weight:bold; padding:3px 8px; border-radius:12px; text-transform:uppercase;">Cargando...</span>
          </h2>
          <p style="color: var(--text-secondary); font-size: 13px; margin: 0; line-height: 1.5;">
            Estadísticas y tiempos de carga de la página. Muestra los pilares oficiales de Lighthouse o una estimación heurística offline basada en el DOM local.
          </p>
        </div>

        <div class="cwv-device-selector-wrap" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 6px 12px; display:flex; align-items:center; gap:8px;">
          <span style="font-size: 12px; font-weight:700; color:var(--text-secondary);">Dispositivo:</span>
          <div class="cwv-strategy-tabs" style="display:flex; gap:6px;">
            <button type="button" class="cwv-strategy-tab active" data-strategy="mobile" style="background:var(--bg-secondary); color:var(--text-primary); border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">📱 Móvil</button>
            <button type="button" class="cwv-strategy-tab" data-strategy="desktop" style="background:var(--bg-primary); color:var(--text-muted); border:1px solid var(--border); border-radius:4px; padding:4px 10px; font-size:11px; cursor:pointer; font-weight:bold;">💻 Escritorio</button>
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
              <circle id="baloa-cwv-perf-circle" cx="18" cy="18" r="16" fill="none" stroke="var(--accent-blue)" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" id="baloa-cwv-perf-val">—</div>
          </div>
        </div>
        <!-- SEO -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">SEO</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle id="baloa-cwv-seo-circle" cx="18" cy="18" r="16" fill="none" stroke="var(--green)" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" id="baloa-cwv-seo-val">—</div>
          </div>
        </div>
        <!-- Accessibility -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Accesibilidad</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle id="baloa-cwv-acc-circle" cx="18" cy="18" r="16" fill="none" stroke="var(--orange)" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" id="baloa-cwv-acc-val">—</div>
          </div>
        </div>
        <!-- Best Practices -->
        <div class="kpi-card" style="align-items:center; justify-content:center; text-align:center; padding:16px;">
          <div style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:10px;">Prácticas</div>
          <div class="cwv-gauge-container" style="position:relative; width:80px; height:80px;">
            <svg viewBox="0 0 36 36" style="width:100%; height:100%; transform: rotate(-90deg);">
              <circle cx="18" cy="18" r="16" fill="none" stroke="var(--border)" stroke-width="2.5"></circle>
              <circle id="baloa-cwv-bp-circle" cx="18" cy="18" r="16" fill="none" stroke="var(--accent-purple)" stroke-width="2.5" stroke-dasharray="0, 100" stroke-linecap="round" style="transition: stroke-dasharray 1s ease;"></circle>
            </svg>
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); font-size:18px; font-weight:800; color:var(--text-primary);" id="baloa-cwv-bp-val">—</div>
          </div>
        </div>
      </div>

      <!-- Grilla de Web Vitals de Laboratorio -->
      <div class="cwv-metrics-grid" style="display:grid; grid-template-columns: 1.5fr 1fr; gap:20px; min-height: 250px;">
        <!-- Columna Izquierda: Listado de Web Vitals -->
        <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
          <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:4px;">Métricas Clave de Tiempos</div>
          
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap:12px;" id="baloa-cwv-metrics-list">
            <!-- Dinámico -->
          </div>
        </div>
        
        <!-- Columna Derecha: Oportunidades de Ahorro / Lighthouse Opportunities -->
        <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:20px; display:flex; flex-direction:column; gap:12px;">
          <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">Oportunidades de Optimización</div>
          <div id="baloa-cwv-opportunities-list" style="overflow-y:auto; max-height:220px; display:flex; flex-direction:column; gap:10px;">
            <!-- Dinámico -->
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if ( $bsa_is_premium ) : ?>
    <!-- VISTA: RECOMENDACIONES IA -->
    <div id="view-recommendations" class="baloa-view" style="display:none; position:relative;">
      <div class="recommendations-header" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
          <div style="width:64px; height:64px; flex-shrink:0;">
            <img src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/saludando con marco.png' ); ?>" style="width:100%; height:100%; object-fit:contain;" alt="Búho Experto IA" />
          </div>
          <div>
            <h2 style="font-size: 22px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
              <span>🧠</span> Recomendaciones del Grupo de Expertos
              <span id="baloa-ai-dynamic-badge" class="baloa-badge-contextual" style="display:none; background:linear-gradient(135deg, #10b981, #059669); color:#fff; font-size:10px; padding:2px 8px; border-radius:12px; font-weight:700; margin-left:8px; vertical-align:middle; text-transform:uppercase;">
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
            <span id="baloa-ai-confidence-val">96</span><span style="font-size:12px; color:var(--text-muted);">%</span>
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
          <div style="font-size: 24px; font-weight: 800; color: var(--red); display:flex; align-items:baseline; gap:4px;" id="baloa-ai-crit-container">
            <span id="baloa-ai-crit-count">—</span>
          </div>
          <div style="font-size:11px; color:var(--text-muted); margin-top:2px;">Por resolver e implementar</div>
        </div>
      </div>

      <!-- Barra de Filtros por Perfil Experto -->
      <div class="baloa-problems-filter-bar" style="margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div class="filter-chips" style="display:flex; gap:8px;" id="baloa-ai-filter-chips">
          <button type="button" class="filter-chip active" data-role="all">
            👥 Todos los Expertos (<span id="baloa-ai-count-all">0</span>)
          </button>
          <button type="button" class="filter-chip" data-role="ui_ux" style="border-left: 3px solid #3b82f6;">
            🎨 Consultor UI-UX (<span id="baloa-ai-count-uiux">0</span>)
          </button>
          <button type="button" class="filter-chip" data-role="seo_geo_aeo" style="border-left: 3px solid #10b981;">
            📈 SEO-GEO-AEO (<span id="baloa-ai-count-seogeoaeo">0</span>)
          </button>
          <button type="button" class="filter-chip" data-role="wp_architect" style="border-left: 3px solid #8b5cf6;">
            ⚙️ WP Architect (<span id="baloa-ai-count-wparch">0</span>)
          </button>
        </div>
        
        <div style="font-size: 11px; color: var(--text-muted); font-style:italic;">
          * Haz clic en una tarjeta para ver la solución técnica paso a paso.
        </div>
      </div>

      <!-- Contenedor de la Lista de Recomendaciones de IA -->
      <div id="baloa-ai-rec-container" style="margin-bottom:28px;">
        <div id="baloa-ai-rec-list" style="display:flex; flex-direction:column; gap:16px;">
          <!-- Se renderiza dinámicamente desde JS -->
          <div style="text-align:center; color:var(--text-muted); padding:48px; background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border);">
            <span style="font-size:32px; display:block; margin-bottom:12px;">🔍</span>
            Ingresa una URL en el panel superior y presiona analizar para que el grupo de expertos genere sugerencias detalladas.
          </div>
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
            <div id="baloa-trends-autocomplete-list" style="display:flex; flex-direction:column; gap:8px; overflow-y:auto; max-height:200px; font-size:12px; color:var(--text-secondary);">
              <div style="font-style:italic; color:var(--text-muted);">Realiza un análisis para cargar preguntas frecuentes en Google.</div>
            </div>
          </div>

          <!-- Columna 2: Densidad Geográfica por País -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:16px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Interés Geográfico (Tendencias)</div>
            <div id="baloa-trends-geo-list" style="display:flex; flex-direction:column; gap:8px; font-size:12px; color:var(--text-secondary);">
              <div style="font-style:italic; color:var(--text-muted);">Cargando distribución por países...</div>
            </div>
          </div>

          <!-- Columna 3: Temas Calientes en Tendencia del Nicho -->
          <div style="background:var(--bg-secondary); border:1px solid var(--border); border-radius:8px; padding:16px; display:flex; flex-direction:column;">
            <div style="font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; margin-bottom:12px;">Artículos en Tendencia del Nicho</div>
            <div id="baloa-trends-feed-list" style="display:flex; flex-direction:column; gap:8px; overflow-y:auto; max-height:200px; font-size:12px; color:var(--text-secondary);">
              <div style="font-style:italic; color:var(--text-muted);">Cargando feeds RSS de Google...</div>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- /view-recommendations -->
    <?php endif; ?>
  </div>
</div>
</div>

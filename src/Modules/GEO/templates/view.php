<?php
/**
 * View template for GEO module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-geo" id="baloa-module-geo-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🌐</span>
            <?php echo esc_html__( 'Visibilidad GEO (Generative Engine Optimization)', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Métricas de citación y citabilidad para modelos LLM generativos.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-geo-content" id="baloa-geo-canvas-root">
        <!-- Renderizado dinámico de GEO -->
    </div>
</div>

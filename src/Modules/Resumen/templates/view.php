<?php
/**
 * View template for Resumen module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-resumen" id="baloa-module-resumen-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">📊</span>
            <?php echo esc_html__( 'Visión Global & KPIs', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Estado general de optimización SEO, legibilidad y visibilidad IA.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-resumen-content" id="baloa-resumen-canvas-root">
        <!-- Renderizado dinámico de KPIs y Gráficas -->
    </div>
</div>

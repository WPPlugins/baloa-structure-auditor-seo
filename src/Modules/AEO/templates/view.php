<?php
/**
 * View template for AEO module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-aeo" id="baloa-module-aeo-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🤖</span>
            <?php echo esc_html__( 'Motor AEO (Answer Engine Optimization)', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Analiza si el contenido está optimizado para ser extraído directamente por asistentes de voz y cajas de respuesta.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-aeo-content" id="baloa-aeo-canvas-root">
        <!-- Renderizado dinámico de AEO -->
    </div>
</div>

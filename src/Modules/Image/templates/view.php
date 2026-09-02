<?php
/**
 * View template for Image module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-images" id="baloa-module-images-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🖼️</span>
            <?php echo esc_html__( 'Optimización de Imágenes & Estabilidad Visual (CLS)', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Verifica texto alternativo (ALT), formatos modernos e impacto en estabilidad visual.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-images-content" id="baloa-images-canvas-root">
        <!-- Renderizado dinámico de imágenes -->
    </div>
</div>

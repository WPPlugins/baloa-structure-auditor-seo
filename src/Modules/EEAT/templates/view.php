<?php
/**
 * View template for EEAT module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-eeat" id="baloa-module-eeat-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🛡️</span>
            <?php echo esc_html__( 'Señales E-E-A-T & Confianza', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Audita factores de autoría, políticas de privacidad, transparencia y credibilidad.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-eeat-content" id="baloa-eeat-canvas-root">
        <!-- Renderizado dinámico de EEAT -->
    </div>
</div>

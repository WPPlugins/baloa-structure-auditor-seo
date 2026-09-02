<?php
/**
 * View template for Links module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-links" id="baloa-module-links-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🔗</span>
            <?php echo esc_html__( 'Auditoría de Enlaces & Arquitectura Web', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Inspecciona la distribución de enlaces internos y externos para optimizar el Link Juice.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-links-content" id="baloa-links-canvas-root">
        <!-- Renderizado dinámico de enlaces -->
    </div>
</div>

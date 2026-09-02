<?php
/**
 * View template for MetaTags module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-metatags" id="baloa-module-metatags-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🔍</span>
            <?php echo esc_html__( 'Meta Etiquetas & Redes Sociales', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Inspecciona las meta etiquetas esenciales de SEO On-Page y la representación visual en tarjetas Open Graph y Twitter Cards.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-metatags-content" id="baloa-metatags-canvas-root">
        <!-- Renderizado dinámico de meta etiquetas -->
    </div>
</div>

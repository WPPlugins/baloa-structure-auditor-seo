<?php
/**
 * View template for Readability module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-readability" id="baloa-module-readability-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">📖</span>
            <?php echo esc_html__( 'Índice de Legibilidad & Nivel de Lectura', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Calcula la claridad del texto para garantizar que la audiencia y los motores de búsqueda procesen el contenido sin esfuerzo.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-readability-content" id="baloa-readability-canvas-root">
        <!-- Renderizado dinámico de legibilidad -->
    </div>
</div>

<?php
/**
 * View template for Schema module.
 *
 * @var array $data
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-schema" id="baloa-module-schema-root">
    <div class="baloa-module-header">
        <h3 class="baloa-module-title">
            <span class="baloa-module-icon">🏷️</span>
            <?php echo esc_html__( 'Inspector de Schema JSON-LD & Entidades', 'baloa-structure-auditor-seo' ); ?>
        </h3>
        <p class="baloa-module-desc">
            <?php echo esc_html__( 'Verifica los esquemas de datos estructurados e identifica entidades semánticas reconocidas por motores de búsqueda.', 'baloa-structure-auditor-seo' ); ?>
        </p>
    </div>
    <div class="baloa-schema-content" id="baloa-schema-canvas-root">
        <!-- Renderizado dinámico de esquemas -->
    </div>
</div>

<?php
/**
 * Partial: Owl Mascot
 * Usage: include this partial to render the static owl mascot image (idle pose).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$size  = $size ?? 48;
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$class = $class ?? '';
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
$alt   = $alt ?? __( 'Baloa SEO Mascot', 'baloa-structure-auditor-seo' );
?>
<div class="baloa-mascot <?php echo esc_attr( $class ); ?>" style="width:<?php echo (int) $size; ?>px;height:<?php echo (int) $size; ?>px;flex-shrink:0;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;">
    <img src="<?php echo esc_url( BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/animation/buho/idle-con-marco.png' ); ?>"
         alt="<?php echo esc_attr( $alt ); ?>"
         style="width:100%;height:100%;object-fit:contain;" />
</div>

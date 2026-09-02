<?php
/**
 * BaloaStructureAuditorSEO\Ajax\Handlers
 * Central AJAX hooks router for Baloa Structure Auditor for SEO.
 */

namespace BaloaStructureAuditorSEO\Ajax;

if ( ! defined( 'ABSPATH' ) ) exit;

class Handlers {

    /**
     * Registers all AJAX endpoints and hooks them to their specific delegate handler classes.
     *
     * @return void
     */
    public static function register_hooks(): void {
        // Single URL Analysis
        add_action( 'wp_ajax_baloa_structure_auditor_seo_analyze', [ AnalysisHandlers::class, 'analyze_url' ] );
        add_action( 'wp_ajax_baloa_structure_auditor_seo_fetch_sitemap', [ AnalysisHandlers::class, 'fetch_sitemap' ] );
        add_action( 'wp_ajax_baloa_structure_auditor_seo_discover_resources', [ AnalysisHandlers::class, 'discover_resources' ] );
    }
}

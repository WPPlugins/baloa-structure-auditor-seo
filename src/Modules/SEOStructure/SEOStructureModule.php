<?php
declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Modules\SEOStructure;

use BaloaStructureAuditorSEO\Modules\BaseModule;
use BaloaStructureAuditorSEO\Core\Contracts\AnalyzerInterface;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class SEOStructureModule
 *
 * Self-contained module for HTML structural audit and narrative index workflow.
 */
class SEOStructureModule extends BaseModule {

    public function get_id(): string {
        return 'seostructure';
    }

    public function get_label(): string {
        return esc_html__( 'SEO Estructural', 'baloa-structure-auditor-seo' );
    }

    public function get_description(): string {
        return esc_html__( 'Analizador DOM de jerarquía HTML, índice narrativo y Stepper Workflow.', 'baloa-structure-auditor-seo' );
    }

    public function get_order(): int {
        return 20;
    }

    public function get_analyzer(): AnalyzerInterface|string|null {
        if ( class_exists( '\\BaloaStructureAuditorSEO\\Pro\\Analyzers\\HTMLInspector' ) ) {
            return '\\BaloaStructureAuditorSEO\\Pro\\Analyzers\\HTMLInspector';
        }

        if ( class_exists( '\\BaloaStructureAuditorSEO\\Free\\Analyzers\\HTMLInspector' ) ) {
            return '\\BaloaStructureAuditorSEO\\Free\\Analyzers\\HTMLInspector';
        }

        return null;
    }

    public function boot(): void {
        // Module specific hooks and actions can be registered here
    }
}

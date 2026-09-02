<?php
declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Modules\Links;

use BaloaStructureAuditorSEO\Modules\BaseModule;
use BaloaStructureAuditorSEO\Core\Contracts\AnalyzerInterface;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class LinksModule
 *
 * Module 7: Internal/External Links & Anchor Text.
 */
class LinksModule extends BaseModule {

    public function get_id(): string {
        return 'links';
    }

    public function get_label(): string {
        return esc_html__( 'Enlaces', 'baloa-structure-auditor-seo' );
    }

    public function get_description(): string {
        return esc_html__( 'Inspección de enlaces internos, externos, atributos nofollow/dofollow y texto ancla.', 'baloa-structure-auditor-seo' );
    }

    public function get_order(): int {
        return 70;
    }

    public function get_analyzer(): AnalyzerInterface|string|null {
        if ( class_exists( '\\BaloaStructureAuditorSEO\\Pro\\Analyzers\\LinksAnalyzer' ) ) {
            return '\\BaloaStructureAuditorSEO\\Pro\\Analyzers\\LinksAnalyzer';
        }
        if ( class_exists( '\\BaloaStructureAuditorSEO\\Free\\Analyzers\\LinksAnalyzer' ) ) {
            return '\\BaloaStructureAuditorSEO\\Free\\Analyzers\\LinksAnalyzer';
        }
        return null;
    }
}

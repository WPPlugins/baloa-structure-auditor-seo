<?php
/**
 * BaloaStructureAuditorSEO\Free\Analyzers\HTMLInspector
 *
 * Analyzes the structural hierarchy of HTML tags:
 * body, header, footer, main, section, article, h1-h3, p
 *
 * Migrated to BaloaStructureAuditorSEO\Core\ScoringEngine in v0.3.0.
 *
 * @package SEO_Structure_Inspector
 * @since   0.1.0
 */

namespace BaloaStructureAuditorSEO\Free\Analyzers;

use BaloaStructureAuditorSEO\Core\ScoringEngine;
use BaloaStructureAuditorSEO\Core\CheckPresenter;
use BaloaStructureAuditorSEO\Core\BaseAnalyzer;

if ( ! defined( 'ABSPATH' ) ) exit;

class HTMLInspector extends BaseAnalyzer {

    /**
     * Main entry point.
     *
     * @param string $html Raw HTML string.
     * @param string $url  Optional URL.
     * @param array  $context Optional context.
     * @return array Standard module result via ScoringEngine::build_result().
     */
    public static function analyze( string $html, string $url = '', array $context = [] ): array|\BaloaStructureAuditorSEO\Core\DTO\ModuleResult {
        [ $dom, $xpath ] = self::get_dom_context( $html, $context );
        $details = self::build_details( $dom, $xpath );
        $checks  = CheckPresenter::apply_en( self::run_checks( $details ) );

        return ScoringEngine::build_result( $checks, $details );
    }

    // â”€â”€ Tag counters â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    private static function count_tag( \DOMDocument $dom, string $tag ): int {
        return $dom->getElementsByTagName( $tag )->length;
    }

    private static function get_texts( \DOMDocument $dom, string $tag ): array {
        $nodes = $dom->getElementsByTagName( $tag );
        $texts = [];
        foreach ( $nodes as $node ) {
            $texts[] = trim( $node->textContent );
        }
        return array_filter( $texts );
    }

    // â”€â”€ Build raw details â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    private static function build_details( \DOMDocument $dom, \DOMXPath $xpath ): array {
        $tags    = [ 'body', 'header', 'main', 'footer', 'section', 'article', 'h1', 'h2', 'h3', 'p', 'div', 'span' ];
        $details = [];

        foreach ( $tags as $tag ) {
            $count = self::count_tag( $dom, $tag );
            $details[ $tag ] = [
                'count' => $count,
                'texts' => in_array( $tag, [ 'h1', 'h2', 'h3' ], true )
                    ? array_values( self::get_texts( $dom, $tag ) )
                    : [],
            ];
        }

        $details['heading_order'] = self::get_heading_order( $xpath );

        // Calcular Densidad Semántica
        $div_count = $details['div']['count'];
        $span_count = $details['span']['count'];
        $semantic_count = 0;
        foreach ( [ 'header', 'main', 'footer', 'section', 'article' ] as $t ) {
            $semantic_count += $details[ $t ]['count'];
        }

        $total_containers = $semantic_count + $div_count + $span_count;
        $details['div_count'] = $div_count;
        $details['span_count'] = $span_count;
        $details['semantic_ratio'] = $total_containers > 0 ? ( $semantic_count / $total_containers ) * 100 : 100;

        return $details;
    }

    private static function get_heading_order( \DOMXPath $xpath ): array {
        $nodes    = $xpath->query( '//*[self::h1 or self::h2 or self::h3]' );
        $headings = [];
        foreach ( $nodes as $node ) {
            $headings[] = [
                'tag'  => $node->nodeName,
                'text' => trim( $node->textContent ),
            ];
        }
        return $headings;
    }

    // â”€â”€ Checks â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Returns array of standard checks.
     * All checks follow ScoringEngine format.
     *
     * @param array $d Details array from build_details().
     * @return array[]
     */
    private static function run_checks( array $d ): array {
        $checks = [];

        // â”€â”€ 1. Single <body> â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        if ( $d['body']['count'] === 1 ) {
            $checks[] = [
                'id'       => 'single_body',
                'severity' => 'pass',
                'category' => 'seo',
                'context'  => [ 'count' => 1 ],
            ];
        } else {
            $checks[] = [
                'id'             => 'single_body',
                'severity'       => 'error',
                'category'       => 'seo',
                'context'        => [ 'count' => $d['body']['count'] ],
            ];
        }

        // â”€â”€ 2. Single <h1> â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $h1 = $d['h1']['count'];
        if ( $h1 === 1 ) {
            $checks[] = [
                'id'       => 'single_h1',
                'severity' => 'pass',
                'category' => 'seo',
                'context'  => [ 'count' => 1, 'value' => ( $d['h1']['texts'][0] ?? '' ) ],
            ];
        } elseif ( $h1 === 0 ) {
            $checks[] = [
                'id'             => 'single_h1',
                'severity'       => 'error',
                'category'       => 'seo',
                'context'        => [ 'count' => 0 ],
            ];
        } else {
            $checks[] = [
                'id'             => 'single_h1',
                'severity'       => 'error',
                'category'       => 'seo',
                'context'        => [ 'count' => $h1, 'texts' => $d['h1']['texts'] ],
            ];
        }

        // â”€â”€ 3. h2 exists if h3 exists â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        if ( $d['h3']['count'] > 0 && $d['h2']['count'] === 0 ) {
            $checks[] = [
                'id'             => 'heading_hierarchy',
                'severity'       => 'error',
                'category'       => 'seo',
                'context'        => [ 'h2_count' => 0, 'h3_count' => $d['h3']['count'] ],
            ];
        } elseif ( $d['h2']['count'] > 0 ) {
            $checks[] = [
                'id'       => 'heading_hierarchy',
                'severity' => 'pass',
                'category' => 'seo',
                'context'  => [ 'h2_count' => $d['h2']['count'] ],
            ];
        }

        // â”€â”€ 4. Heading order (no skipping levels) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        if ( count( $d['heading_order'] ) === 0 ) {
            $checks[] = [
                'id'       => 'heading_order',
                'severity' => 'info',
                'category' => 'seo',
                'message'  => 'Informativo/No aplica: Esta página no utiliza encabezados',
                'supports_autofix' => false,
            ];
        } else {
            $order_issues = self::check_heading_order( $d['heading_order'] );
            if ( empty( $order_issues ) ) {
                $checks[] = [
                    'id'       => 'heading_order',
                    'severity' => 'pass',
                    'category' => 'seo',
                    'message'  => 'Heading hierarchy has no skipped levels (h1 -> h2 -> h3)',
                ];
            } else {
                foreach ( $order_issues as $i => $oi ) {
                    $checks[] = [
                        'id'             => 'heading_order_' . $i,
                        'severity'       => 'error',
                        'category'       => 'seo',
                        'message'        => $oi,
                        'recommendation' => 'Fix heading order so levels are not skipped. Structure: h1 -> h2 -> h3.',
                    ];
                }
            }
        }

        // â”€â”€ 5. <footer> present â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        if ( $d['footer']['count'] >= 1 ) {
            $checks[] = [
                'id'       => 'has_footer',
                'severity' => 'pass',
                'category' => 'seo',
                'context'  => [ 'count' => $d['footer']['count'] ],
            ];
        } else {
            $checks[] = [
                'id'             => 'has_footer',
                'severity'       => 'warning',
                'category'       => 'seo',
            ];
        }

        // â”€â”€ 6. <main> present â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        if ( $d['main']['count'] >= 1 ) {
            $checks[] = [
                'id'       => 'has_main',
                'severity' => 'pass',
                'category' => 'seo',
                'context'  => [ 'count' => $d['main']['count'] ],
            ];
        } else {
            $checks[] = [
                'id'             => 'has_main',
                'severity'       => 'warning',
                'category'       => 'geo',
            ];
        }

        // â”€â”€ 7. <section> or <article> used â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        $has_semantic = $d['section']['count'] > 0 || $d['article']['count'] > 0;
        if ( $has_semantic ) {
            $checks[] = [
                'id'       => 'semantic_tags',
                'severity' => 'pass',
                'category' => 'geo',
                'context'  => [ 'section_count' => $d['section']['count'], 'article_count' => $d['article']['count'] ],
            ];
        } else {
            $checks[] = [
                'id'             => 'semantic_tags',
                'severity'       => 'warning',
                'category'       => 'geo',
            ];
        }

        // â”€â”€ 8. <p> tags present â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
        if ( $d['p']['count'] > 0 ) {
            $checks[] = [
                'id'       => 'has_paragraphs',
                'severity' => 'pass',
                'category' => 'seo',
                'context'  => [ 'count' => $d['p']['count'] ],
            ];
        } else {
            $checks[] = [
                'id'             => 'has_paragraphs',
                'severity'       => 'error',
                'category'       => 'seo',
                'context'        => [ 'count' => 0 ],
            ];
        }

        // ── 10. Semantic tag ratio ──────────────────────────────────────────────────
        $divs = $d['div_count'] ?? 0;
        $spans = $d['span_count'] ?? 0;
        $semantic_ratio = $d['semantic_ratio'] ?? 100;

        if ( $semantic_ratio < 15 ) {
            $checks[] = [
                'id'             => 'semantic_tag_ratio',
                'severity'       => 'warning',
                'category'       => 'seo',
                'message'        => sprintf( __( 'Baja densidad semántica en el maquetado (%d%%)', 'baloa-structure-auditor-seo' ), round( $semantic_ratio ) ),
                'recommendation' => __( 'Tu sitio utiliza demasiados divs/spans en lugar de etiquetas estructurales semánticas. Envuelve tus bloques de contenido con <article>, <section> o <aside>.', 'baloa-structure-auditor-seo' ),
                'context'        => [ 'ratio' => $semantic_ratio, 'divs' => $divs, 'spans' => $spans ],
            ];
        } else {
            $checks[] = [
                'id'       => 'semantic_tag_ratio',
                'severity' => 'pass',
                'category' => 'seo',
                'message'  => sprintf( __( 'Densidad semántica correcta (%d%%)', 'baloa-structure-auditor-seo' ), round( $semantic_ratio ) ),
                'context'  => [ 'ratio' => $semantic_ratio, 'divs' => $divs, 'spans' => $spans ],
            ];
        }

        // ── 11. Empty headings ───────────────────────────────────────────────────────
        $empty_headings = 0;
        foreach ( $d['heading_order'] as $h ) {
            if ( empty( trim( $h['text'] ) ) ) {
                $empty_headings++;
            }
        }
        if ( $empty_headings > 0 ) {
            $checks[] = [
                'id'             => 'headings_empty',
                'severity'       => 'warning',
                'category'       => 'seo',
                'message'        => sprintf( _n( '%d encabezado vacío', '%d encabezados vacíos', $empty_headings, 'baloa-structure-auditor-seo' ), $empty_headings ),
                'recommendation' => __( 'Tienes encabezados vacíos en tu HTML (posiblemente insertados por constructores visuales). Elíminalos o agrégales texto descriptivo.', 'baloa-structure-auditor-seo' ),
                'context'        => [ 'count' => $empty_headings ],
            ];
        } else {
            $checks[] = [
                'id'       => 'headings_empty',
                'severity' => 'pass',
                'category' => 'seo',
                'message'  => __( 'No hay encabezados vacíos en la página', 'baloa-structure-auditor-seo' ),
                'context'  => [ 'count' => 0 ],
            ];
        }

        return $checks;
    }

    /**
     * Checks that headings don't skip levels (e.g. h1 -> h3 without h2).
     *
     * @param array $headings Flat list from get_heading_order().
     * @return string[] Error messages.
     */
    private static function check_heading_order( array $headings ): array {
        $level_map = [ 'h1' => 1, 'h2' => 2, 'h3' => 3 ];
        $errors    = [];
        $prev      = 0;

        foreach ( $headings as $h ) {
            $level = $level_map[ $h['tag'] ] ?? null;
            if ( $level === null ) continue;

            if ( $prev > 0 && $level > $prev + 1 ) {
                $errors[] = sprintf(
                    'Hierarchy skip: <%s> after <h%d> — "%s"',
                    $h['tag'], $prev, mb_substr( $h['text'], 0, 60 )
                );
            }
            $prev = $level;
        }

        return $errors;
    }
}

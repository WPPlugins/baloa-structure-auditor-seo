<?php
/**
 * BaloaStructureAuditorSEO\Core\BaseAnalyzer
 * 
 * Abstract base class for all analyzers.
 * Provides common methods for DOM loading and URL parsing.
 */

namespace BaloaStructureAuditorSEO\Core;

use BaloaStructureAuditorSEO\Core\Contracts\AnalyzerInterface;

if ( ! defined( 'ABSPATH' ) ) exit;

abstract class BaseAnalyzer implements AnalyzerInterface {

    /**
     * Load HTML into DOMDocument with error handling.
     *
     * @param string $html Raw HTML string.
     * @return \DOMDocument Loaded DOM document.
     */
    public static function load_dom( string $html ): \DOMDocument {
        $dom = new \DOMDocument();
        libxml_use_internal_errors( true );
        $dom->loadHTML( '<?xml encoding="utf-8" ?>' . $html, LIBXML_NOWARNING | LIBXML_NOERROR );
        libxml_clear_errors();
        return $dom;
    }

    /**
     * Get or create DOMDocument and DOMXPath from context or html.
     *
     * @param string $html    Raw HTML.
     * @param array  $context Execution context.
     * @return array{0: \DOMDocument, 1: \DOMXPath}
     */
    protected static function get_dom_context( string $html, array $context ): array {
        $dom   = $context['dom'] ?? null;
        $dom   = ( $dom instanceof \DOMDocument ) ? $dom : self::load_dom( $html );
        $xpath = $context['xpath'] ?? null;
        $xpath = ( $xpath instanceof \DOMXPath ) ? $xpath : new \DOMXPath( $dom );
        return [ $dom, $xpath ];
    }

    /**
     * Extract base URL (scheme + host) from a full URL.
     *
     * @param string $url Full URL.
     * @return string Base URL (scheme://host).
     */
    protected static function get_base_url( string $url ): string {
        $p = wp_parse_url( $url );
        return ( $p['scheme'] ?? 'https' ) . '://' . ( $p['host'] ?? '' );
    }
}

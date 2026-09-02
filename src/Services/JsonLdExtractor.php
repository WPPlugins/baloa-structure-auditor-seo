<?php
declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Services;

if ( ! defined( 'ABSPATH' ) ) exit;

class JsonLdExtractor {

    public static function extract_from_dom( \DOMDocument $dom ): array {
        $xpath   = new \DOMXPath( $dom );
        $scripts = $xpath->query( '//script[@type="application/ld+json"]' );
        $items   = [];
        foreach ( $scripts as $script ) {
            $decoded = json_decode( trim( $script->textContent ), true );
            if ( $decoded ) {
                $items[] = $decoded;
            }
        }
        return $items;
    }

    public static function normalize_type( mixed $type ): string {
        return is_array( $type ) ? ( $type[0] ?? '' ) : (string) $type;
    }
}

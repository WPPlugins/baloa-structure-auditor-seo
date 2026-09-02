<?php
/**
 * BaloaStructureAuditorSEO\Services\GrammarService
 * Connects to the free public LanguageTool API for spelling and grammar audits.
 */

namespace BaloaStructureAuditorSEO\Services;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class GrammarService {

    /**
     * Checks text for spelling, grammar, and style suggestions.
     *
     * @param string $text The text content to audit.
     * @param string $locale Optional locale (e.g. 'es', 'en').
     * @return array Suggestions list.
     */
    public static function check_text( string $text, string $locale = 'es' ): array {
        if ( empty( trim( $text ) ) ) {
            return [];
        }

        // Clean locale
        $lang = substr( $locale, 0, 2 );
        if ( ! in_array( $lang, [ 'es', 'en', 'fr', 'de', 'it', 'pt' ], true ) ) {
            $lang = 'es';
        }

        $url = 'https://api.languagetool.org/v2/check';
        $response = wp_remote_post( $url, [
            'timeout' => 10,
            'body'    => [
                'text'     => $text,
                'language' => $lang,
            ]
        ] );

        if ( is_wp_error( $response ) ) {
            return [];
        }

        $body = wp_remote_retrieve_body( $response );
        $data = json_decode( $body, true );

        if ( ! is_array( $data ) || empty( $data['matches'] ) ) {
            return [];
        }

        $suggestions = [];
        foreach ( $data['matches'] as $match ) {
            $replacements = [];
            if ( isset( $match['replacements'] ) && is_array( $match['replacements'] ) ) {
                foreach ( array_slice( $match['replacements'], 0, 3 ) as $rep ) {
                    $replacements[] = $rep['value'];
                }
            }

            $suggestions[] = [
                'message'      => $match['message'] ?? 'Sugerencia de gramática/ortografía',
                'shortMessage' => $match['shortMessage'] ?? '',
                'offset'       => $match['offset'] ?? 0,
                'length'       => $match['length'] ?? 0,
                'context'      => $match['context']['text'] ?? '',
                'contextOffset'=> $match['context']['offset'] ?? 0,
                'replacements' => $replacements,
                'ruleId'       => $match['rule']['id'] ?? '',
                'type'         => $match['rule']['category']['id'] ?? 'OTHER',
            ];
        }

        return $suggestions;
    }
}

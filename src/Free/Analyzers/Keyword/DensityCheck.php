<?php
/**
 * BaloaStructureAuditorSEO\Free\Analyzers\Keyword\DensityCheck
 *
 * Checks keyword density in the body text.
 *
 * @package SEO_Structure_Inspector
 * @since   2.2.0
 */

declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Free\Analyzers\Keyword;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DensityCheck {

	public static function calculate( string $text, string $keyword ): float {
		$word_count = str_word_count( $text );
		if ( $word_count === 0 ) {
			return 0.0;
		}
		$kw_words = str_word_count( $keyword );
		$occurrences = substr_count( $text, $keyword );
		return ( $occurrences * $kw_words / $word_count ) * 100;
	}

	public static function build_check( float $density ): array {
		$context = number_format( $density, 2 ) . '%';
		$check = [ 'id' => 'kw_density', 'category' => 'seo', 'context' => [ 'density' => $density ] ];

		if ( $density > 3.0 ) {
			return array_merge( $check, [ 'severity' => 'warning', 'message' => "Densidad de keyword alta: {$context} (máx. recomendado: 3%)", 'recommendation' => 'Reduce la frecuencia de la keyword. La over-optimización puede ser penalizada por Google (keyword stuffing). Usa variaciones semánticas.' ] );
		}
		if ( $density < 0.5 ) {
			return array_merge( $check, [ 'severity' => 'warning', 'message' => "Densidad de keyword baja: {$context} (mín. recomendado: 0.5%)", 'recommendation' => 'Menciona la keyword con más frecuencia en el cuerpo del texto. La densidad baja puede indicar que el contenido no está suficientemente enfocado.' ] );
		}
		return array_merge( $check, [ 'severity' => 'pass', 'message' => "Densidad de keyword correcta: {$context} (rango óptimo 0.5%-3%)" ] );
	}
}

<?php
/**
 * BaloaStructureAuditorSEO\Free\Analyzers\Links\InternalLinksCheck
 *
 * Checks internal links count and nofollow attributes.
 *
 * @package SEO_Structure_Inspector
 * @since   2.2.0
 */

declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Free\Analyzers\Links;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class InternalLinksCheck {

	public static function build_count_check( int $count ): array {
		$check = [ 'id' => 'links_internal_count', 'category' => 'seo' ];
		if ( $count === 0 ) {
			return array_merge( $check, [ 'severity' => 'error', 'message' => 'Sin enlaces internos', 'recommendation' => 'Agrega enlaces internos a otras paginas relevantes de tu sitio. Son esenciales para distribuir PageRank, ayudar a los crawlers a descubrir contenido y mejorar la navegacion del usuario.' ] );
		}
		if ( $count < 3 ) {
			return array_merge( $check, [ 'severity' => 'warning', 'message' => "Solo {$count} enlace(s) interno(s) — recomendado minimo 3", 'recommendation' => 'Agrega mas enlaces internos. Un minimo de 3-5 por pagina ayuda a distribuir autoridad y mejora la indexacion por parte de los crawlers.', 'context' => [ 'count' => $count ] ] );
		}
		return array_merge( $check, [ 'severity' => 'pass', 'message' => "{$count} enlaces internos detectados", 'context' => [ 'count' => $count ] ] );
	}

	public static function build_nofollow_check( int $count ): ?array {
		if ( $count <= 0 ) {
			return null;
		}

		return [
			'id'             => 'links_internal_nofollow',
			'severity'       => 'warning',
			'category'       => 'seo',
			'message'        => "{$count} enlace(s) interno(s) con rel=\"nofollow\"",
			'recommendation' => 'Los enlaces internos con nofollow bloquean la transferencia de PageRank entre tus propias paginas. Elimina nofollow de los enlaces internos salvo que tengas una razon tecnica especifica.',
			'context'        => [ 'count' => $count ],
		];
	}
}

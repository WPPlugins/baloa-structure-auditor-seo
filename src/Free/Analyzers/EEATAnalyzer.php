<?php
/**
 * BaloaStructureAuditorSEO\Free\Analyzers\EEATAnalyzer
 *
 * E-E-A-T Analyzer — audita Experience, Expertise, Authoritativeness y Trustworthiness.
 * Inspecciona el DOM HTML para detectar senales de calidad segun las directrices
 * de Google Search Quality Rater Guidelines.
 *
 * Siempre corre sin requerir keyword manual.
 *
 * @package SEO_Structure_Inspector
 * @since   2.3.0
 */

declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Free\Analyzers;

use BaloaStructureAuditorSEO\Core\ScoringEngine;
use BaloaStructureAuditorSEO\Core\BaseAnalyzer;
use BaloaStructureAuditorSEO\Core\DTO\ModuleResult;
use BaloaStructureAuditorSEO\Services\JsonLdExtractor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EEATAnalyzer extends BaseAnalyzer {

	public static function analyze( string $html, string $url = '', array $context = [] ): array|ModuleResult {
		return self::analyze_basic( $html, $url, $context );
	}

	public static function analyze_basic( string $html, string $url = '', array $context = [] ): ModuleResult {
		$dom   = self::load_dom( $html );
		$xpath = new \DOMXPath( $dom );
		$checks  = [];
		$details = [];

		// ── EXPERIENCE ──────────────────────────────────────────────────
		self::check_author_visible( $xpath, $checks, $details );
		self::check_author_bio( $xpath, $checks, $details );
		self::check_first_hand_experience( $dom, $checks, $details );
		self::check_review_signals( $dom, $checks, $details );

		// ── EXPERTISE ───────────────────────────────────────────────────
		self::check_credentials( $dom, $checks, $details );
		self::check_trusted_citations( $dom, $checks, $details );
		self::check_content_depth( $dom, $checks, $details );

		// ── AUTHORITATIVENESS ───────────────────────────────────────────
		self::check_about_linked( $dom, $checks, $details );
		self::check_author_schema( $dom, $checks, $details );
		self::check_sameas_links( $dom, $checks, $details );

		// ── TRUSTWORTHINESS ─────────────────────────────────────────────
		self::check_date_visible( $xpath, $checks, $details );
		self::check_content_decayed( $url, $checks );
		self::check_contact_linked( $dom, $checks, $details );
		self::check_privacy_linked( $dom, $checks, $details );
		self::check_https( $url, $checks, $details );

		return ScoringEngine::build_result( $checks, $details );
	}

	// ══════════════════════════════════════════════════════════════════
	// EXPERIENCE
	// ══════════════════════════════════════════════════════════════════

	private static function check_author_visible( \DOMXPath $xpath, array &$checks, array &$details ): void {
		$found = self::has_author_visible( $xpath );
		$details['author_visible'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_author_visible',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Autor identificado visiblemente en el contenido.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_author_visible',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detectó autor identificado en la pagina.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Identifica claramente al autor de la publicacion para respaldar la confiabilidad del contenido (Experience).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_author_visible( \DOMXPath $xpath ): bool {
		$auth_nodes = $xpath->query( '//a[@rel="author"]' );
		if ( $auth_nodes instanceof \DOMNodeList && $auth_nodes->length > 0 ) {
			return true;
		}
		foreach ( [ 'author', 'byline', 'vcard', 'author-name', 'post-author' ] as $cls ) {
			$expr  = '//*[contains(@class, "' . $cls . '") or contains(@itemprop, "' . $cls . '")]';
			$nodes = $xpath->query( $expr );
			if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
				return true;
			}
		}
		return false;
	}

	private static function check_author_bio( \DOMXPath $xpath, array &$checks, array &$details ): void {
		$found = self::has_author_profile( $xpath );
		$details['author_bio'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_author_bio',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Bloque de perfil de autor o metadatos de autoria detectados.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_author_bio',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se encontro una biografia de autor o datos de firma explicitos.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Agrega una seccion sobre el autor (caja de autor, biografia corta) con enlaces a perfiles sociales para reforzar el factor de Experiencia en E-E-A-T.', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_author_profile( \DOMXPath $xpath ): bool {
		$indicators = [
			'//*[@itemprop="author"]',
			'//*[contains(@class, "author-bio")]',
			'//*[contains(@class, "author-info")]',
			'//*[contains(@class, "author-profile")]',
			'//*[contains(@class, "about-author")]',
			'//*[contains(@id, "author-bio")]',
			'//*[contains(@id, "author-info")]',
			'//*[contains(@id, "author-profile")]',
			'//a[@rel="author"]',
		];
		foreach ( $indicators as $query ) {
			$nodes = $xpath->query( $query );
			if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
				return true;
			}
		}
		return false;
	}

	private static function check_first_hand_experience( \DOMDocument $dom, array &$checks, array &$details ): void {
		$found = self::has_first_hand_language( $dom );
		$details['first_hand_experience'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_first_hand',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Lenguaje de experiencia de primera mano detectado en el contenido.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_first_hand',
				'severity'       => 'info',
				'category'       => 'eeat',
				'message'        => __( 'No se detecto lenguaje de experiencia de primera mano.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Incluye frases que demuestren experiencia directa como "hemos probado", "en nuestra experiencia", "segun nuestras pruebas". Refuerza el pilar Experience de E-E-A-T.', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_first_hand_language( \DOMDocument $dom ): bool {
		$body = $dom->getElementsByTagName( 'body' )->item( 0 );
		if ( ! $body ) {
			return false;
		}
		$text = mb_strtolower( $body->textContent );
		$patterns = [
			'hemos probado', 'hemos comprobado', 'nuestra experiencia',
			'hemos testeado', 'hemos utilizado', 'hemos usado',
			'nosotros probamos', 'nosotros hemos', 'en mi experiencia',
			'yo he probado', 'yo he usado', 'personalmente he',
			'we tested', 'we tried', 'in our experience',
			'we have tested', 'we have used', 'we found that',
			'first-hand', 'first hand', 'hands-on experience',
			'our testing showed', 'our tests', 'we experimented',
			'i have tested', 'i personally', 'from my experience',
		];
		foreach ( $patterns as $pattern ) {
			if ( str_contains( $text, $pattern ) ) {
				return true;
			}
		}
		return false;
	}

	private static function check_review_signals( \DOMDocument $dom, array &$checks, array &$details ): void {
		$signals = self::find_review_signals( $dom );
		$details['review_signals'] = $signals;

		if ( $signals['has_review_schema'] || $signals['has_star_ratings'] || $signals['has_testimonials'] ) {
			$parts = [];
			if ( $signals['has_review_schema'] ) {
				$parts[] = 'Review Schema';
			}
			if ( $signals['has_star_ratings'] ) {
				$parts[] = 'valoraciones con estrellas';
			}
			if ( $signals['has_testimonials'] ) {
				$parts[] = 'testimonios';
			}
			$checks[] = [
				'id'       => 'eeat_review_signals',
				'severity' => 'pass',
				'category' => 'eeat',
				/* translators: %s: lista de señales de review detectadas */
				'message'  => sprintf( __( 'Senales de reviews/testimonios detectadas: %s.', 'baloa-structure-auditor-seo' ), implode( ', ', $parts ) ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_review_signals',
				'severity'       => 'info',
				'category'       => 'eeat',
				'message'        => __( 'No se detectaron senales de reviews, valoraciones o testimonios.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Agrega testimonios de clientes, valoraciones con estrellas o schema de Review para demostrar experiencia real con usuarios.', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function find_review_signals( \DOMDocument $dom ): array {
		$result = [
			'has_review_schema' => false,
			'has_star_ratings'  => false,
			'has_testimonials'  => false,
		];

		$items = JsonLdExtractor::extract_from_dom( $dom );
		foreach ( $items as $data ) {
			$entries = $data['@graph'] ?? [ $data ];
			foreach ( $entries as $entry ) {
				$type = JsonLdExtractor::normalize_type( $entry['@type'] ?? '' );
				if ( in_array( $type, [ 'Review', 'AggregateRating', 'Product' ], true ) ) {
					$result['has_review_schema'] = true;
					break 2;
				}
			}
		}

		$body = $dom->getElementsByTagName( 'body' )->item( 0 );
		if ( $body ) {
			$text = mb_strtolower( $body->textContent );
			$star_patterns = [ '★', '⭐', 'star-rating', 'star rating', 'estrellas', '/ 5', 'rating' ];
			foreach ( $star_patterns as $sp ) {
				if ( str_contains( $text, $sp ) ) {
					$result['has_star_ratings'] = true;
					break;
				}
			}
			$testimonial_patterns = [ 'testimonio', 'testimonial', 'cliente dice', 'lo que dicen', 'what our clients say', 'what people say', 'opiniones', 'resenas', 'reseñas' ];
			foreach ( $testimonial_patterns as $tp ) {
				if ( str_contains( $text, $tp ) ) {
					$result['has_testimonials'] = true;
					break;
				}
			}
		}

		foreach ( [ 'testimonial', 'testimonios', 'testimonials', 'review', 'reseña', 'resena' ] as $cls ) {
			$nodes = $dom->getElementsByTagName( '*' );
			foreach ( $nodes as $node ) {
				$class = strtolower( $node->getAttribute( 'class' ) );
				if ( str_contains( $class, $cls ) ) {
					$result['has_testimonials'] = true;
					break 2;
				}
			}
		}

		return $result;
	}

	// ══════════════════════════════════════════════════════════════════
	// EXPERTISE
	// ══════════════════════════════════════════════════════════════════

	private static function check_credentials( \DOMDocument $dom, array &$checks, array &$details ): void {
		$found = self::has_credentials_mentioned( $dom );
		$details['credentials_mentioned'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_credentials_mentioned',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Menciones de credenciales o certificaciones de confianza encontradas.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_credentials_mentioned',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se encontraron menciones explicitas de credenciales o certificaciones.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Menciona tus titulos, certificaciones o experiencia profesional para respaldar tu autoridad en la materia (Expertise).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_credentials_mentioned( \DOMDocument $dom ): bool {
		$body = $dom->getElementsByTagName( 'body' )->item( 0 );
		if ( ! $body ) {
			return false;
		}
		$text = mb_strtolower( $body->textContent );
		$patterns = [
			'phd', 'doctor', 'dr.', 'dra.', 'licenciado', 'lic.',
			'ingeniero', 'ing.', 'experto', 'certificado', 'certificacion',
			'especialista', 'master', 'master', 'colegiado', 'acreditado',
			'acreditacion', 'titulado', 'graduado', 'posgrado', 'catedratico',
			'profesor', 'investigador', 'autora de', 'autor de',
			'board certified', 'board-certified', 'registered', 'licensed',
		];
		foreach ( $patterns as $pattern ) {
			if ( str_contains( $text, $pattern ) ) {
				return true;
			}
		}
		return false;
	}

	private static function check_trusted_citations( \DOMDocument $dom, array &$checks, array &$details ): void {
		list( $outbound_count, $found_trusted ) = self::get_outbound_links_info( $dom );
		$count = count( $found_trusted );
		$details['trusted_citations'] = [
			'outbound_count'  => $outbound_count,
			'found_citations' => $found_trusted,
		];

		if ( $count > 0 ) {
			$checks[] = [
				'id'       => 'eeat_trusted_citations',
				'severity' => 'pass',
				'category' => 'eeat',
				/* translators: %d: número de citas externas a fuentes de confianza */
				'message'  => sprintf( __( 'Se encontraron %d citas externas a fuentes de confianza/autoridad (.edu, .gov, Wikipedia, etc.).', 'baloa-structure-auditor-seo' ), $count ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_trusted_citations',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detectaron enlaces salientes hacia fuentes de confianza o autoridad.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Anade referencias o citas salientes hacia sitios gubernamentales, educativos o de autoridad tematica para respaldar tus afirmaciones (Expertise).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function get_outbound_links_info( \DOMDocument $dom ): array {
		$links = $dom->getElementsByTagName( 'a' );
		$trusted_domains = [
			'.edu', '.gov', 'wikipedia.org', 'w3.org',
			'scholar.google.com', 'ncbi.nlm.nih.gov', 'nature.com',
			'science.org', 'arxiv.org', 'doi.org',
		];
		$found_trusted = [];
		$outbound_count = 0;
		foreach ( $links as $link ) {
			$host = self::get_outbound_host( trim( $link->getAttribute( 'href' ) ) );
			if ( empty( $host ) ) {
				continue;
			}
			$outbound_count++;
			foreach ( $trusted_domains as $td ) {
				if ( str_contains( $host, $td ) ) {
					$found_trusted[] = trim( $link->getAttribute( 'href' ) );
					break;
				}
			}
		}
		return [ $outbound_count, $found_trusted ];
	}

	private static function get_outbound_host( string $href ): string {
		if ( empty( $href ) || str_starts_with( $href, '#' ) || str_starts_with( $href, '/' ) ) {
			return '';
		}
		$host = strtolower( wp_parse_url( $href, PHP_URL_HOST ) ?? '' );
		if ( empty( $host ) ) {
			return '';
		}
		$home_host = strtolower( wp_parse_url( home_url(), PHP_URL_HOST ) ?? '' );
		if ( $host === $home_host || str_ends_with( $host, '.' . $home_host ) ) {
			return '';
		}
		return $host;
	}

	private static function check_content_depth( \DOMDocument $dom, array &$checks, array &$details ): void {
		$body = $dom->getElementsByTagName( 'body' )->item( 0 );
		$text = $body ? trim( $body->textContent ) : '';
		$word_count = count( preg_split( '/\s+/u', $text ) ?: [] );
		$headings_count = 0;
		foreach ( [ 'h2', 'h3', 'h4' ] as $h ) {
			$headings_count += $dom->getElementsByTagName( $h )->length;
		}
		$details['content_depth'] = [
			'word_count'     => $word_count,
			'headings_count' => $headings_count,
		];

		if ( $word_count >= 300 ) {
			$checks[] = [
				'id'       => 'eeat_content_depth',
				'severity' => 'pass',
				'category' => 'eeat',
				/* translators: 1: número de palabras, 2: número de subencabezados */
				'message'  => sprintf( __( 'Contenido con profundidad adecuada (%1$d palabras, %2$d subencabezados).', 'baloa-structure-auditor-seo' ), $word_count, $headings_count ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_content_depth',
				'severity'       => 'warning',
				'category'       => 'eeat',
				/* translators: %d: número de palabras */
				'message'        => sprintf( __( 'Contenido escaso (%d palabras), podria indicar falta de profundidad tematica.', 'baloa-structure-auditor-seo' ), $word_count ),
				'recommendation' => __( 'Desarrolla el contenido con al menos 300 palabras y varios subencabezados para demostrar expertise tematico (Expertise).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	// ══════════════════════════════════════════════════════════════════
	// AUTHORITATIVENESS
	// ══════════════════════════════════════════════════════════════════

	private static function check_about_linked( \DOMDocument $dom, array &$checks, array &$details ): void {
		$found = self::has_about_linked( $dom );
		$details['about_linked'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_about_linked',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Enlace a pagina de Quienes Somos / Sobre mi detectado.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_about_linked',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detecto enlace a una pagina de Quienes Somos o Sobre mi.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Anade un enlace visible a tu pagina "Sobre nosotros" o "Quienes somos" para potenciar la transparencia (Authoritativeness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_about_linked( \DOMDocument $dom ): bool {
		$patterns = [ 'about', 'nosotros', 'quienes-somos', 'sobre-mi', 'sobre-nosotros', 'about-us', 'about-me', 'biografia', 'biography', 'equipo', 'team' ];
		foreach ( $dom->getElementsByTagName( 'a' ) as $a ) {
			$href = strtolower( trim( $a->getAttribute( 'href' ) ) );
			foreach ( $patterns as $pattern ) {
				if ( str_contains( $href, $pattern ) ) {
					return true;
				}
			}
		}
		return false;
	}

	private static function check_author_schema( \DOMDocument $dom, array &$checks, array &$details ): void {
		$found = self::has_author_or_org_schema( $dom );
		$details['author_schema'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_author_schema',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Schema Person u Organization detectado en JSON-LD.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_author_schema',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detecto Schema Person ni Organization en el marcado JSON-LD.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Agrega Schema @type Person u Organization con los datos del autor o entidad para reforzar la autoridad ante buscadores y LLMs (Authoritativeness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_author_or_org_schema( \DOMDocument $dom ): bool {
		$items = JsonLdExtractor::extract_from_dom( $dom );
		foreach ( $items as $data ) {
			$entries = $data['@graph'] ?? [ $data ];
			foreach ( $entries as $entry ) {
				$type = JsonLdExtractor::normalize_type( $entry['@type'] ?? '' );
				if ( in_array( $type, [ 'Person', 'Organization' ], true ) ) {
					return true;
				}
			}
		}
		return false;
	}

	private static function check_sameas_links( \DOMDocument $dom, array &$checks, array &$details ): void {
		$sameas = self::find_sameas_links( $dom );
		$details['sameas_links'] = $sameas;
		$count = count( $sameas );

		if ( $count > 0 ) {
			$checks[] = [
				'id'       => 'eeat_sameas_links',
				'severity' => 'pass',
				'category' => 'eeat',
				/* translators: %d: número de enlaces sameAs detectados */
				'message'  => sprintf( __( '%d enlace(s) sameAs detectados en Schema (redes sociales/perfiles oficiales).', 'baloa-structure-auditor-seo' ), $count ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_sameas_links',
				'severity'       => 'info',
				'category'       => 'eeat',
				'message'        => __( 'No se detectaron enlaces sameAs en el marcado Schema.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Agrega sameAs en tu Schema Organization/Person apuntando a perfiles oficiales (LinkedIn, Twitter, Wikipedia, etc.) para consolidar tu identidad digital (Authoritativeness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function find_sameas_links( \DOMDocument $dom ): array {
		$items = JsonLdExtractor::extract_from_dom( $dom );
		$sameas = [];
		foreach ( $items as $data ) {
			$entries = $data['@graph'] ?? [ $data ];
			foreach ( $entries as $entry ) {
				if ( isset( $entry['sameAs'] ) ) {
					$links = is_array( $entry['sameAs'] ) ? $entry['sameAs'] : [ $entry['sameAs'] ];
					$sameas = array_merge( $sameas, $links );
				}
			}
		}
		return array_unique( $sameas );
	}

	// ══════════════════════════════════════════════════════════════════
	// TRUSTWORTHINESS
	// ══════════════════════════════════════════════════════════════════

	private static function check_date_visible( \DOMXPath $xpath, array &$checks, array &$details ): void {
		$found = self::has_date_visible( $xpath );
		$details['date_visible'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_date_visible',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Fecha de publicacion/actualizacion visible detectada.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_date_visible',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detecto fecha de publicacion/actualizacion visible.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Muestra la fecha de publicacion o actualizacion visiblemente en el articulo para aportar frescura (Trustworthiness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_date_visible( \DOMXPath $xpath ): bool {
		$time_nodes = $xpath->query( '//time' );
		if ( $time_nodes instanceof \DOMNodeList && $time_nodes->length > 0 ) {
			return true;
		}
		foreach ( [ 'date', 'time', 'published', 'modified', 'updated', 'post-date', 'entry-date' ] as $cls ) {
			$expr  = '//*[contains(@class, "' . $cls . '") or contains(@itemprop, "' . $cls . '")]';
			$nodes = $xpath->query( $expr );
			if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
				return true;
			}
		}
		return false;
	}

	private static function check_content_decayed( string $url, array &$checks ): void {
		if ( ! function_exists( 'url_to_postid' ) ) {
			return;
		}
		$post_id = url_to_postid( $url );
		if ( $post_id <= 0 ) {
			return;
		}
		$post = get_post( $post_id );
		$time_diff = $post ? ( time() - strtotime( $post->post_modified_gmt ) ) : 0;
		$is_decayed = ( get_post_meta( $post_id, '_baloa_content_decayed', true ) === '1' ) || ( $time_diff > 180 * DAY_IN_SECONDS );

		if ( $is_decayed ) {
			$checks[] = [
				'id'             => 'eeat_content_decayed',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'Obsolescencia de contenido detectada (mas de 180 dias sin actualizar).', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Revisa y actualiza el contenido de este articulo para mantener la frescura (Trustworthiness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function check_contact_linked( \DOMDocument $dom, array &$checks, array &$details ): void {
		$found = self::has_contact_linked( $dom );
		$details['contact_linked'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_contact_linked',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Enlace a pagina de contacto detectado.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_contact_linked',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detecto enlace a pagina de contacto.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Anade un enlace visible a tu pagina de contacto para que los usuarios y Google puedan verificar que hay una entidad real detras del sitio (Trustworthiness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_contact_linked( \DOMDocument $dom ): bool {
		$patterns = [ 'contact', 'contacto', 'contact-us', 'contactanos', 'contactame' ];
		foreach ( $dom->getElementsByTagName( 'a' ) as $a ) {
			$href = strtolower( trim( $a->getAttribute( 'href' ) ) );
			foreach ( $patterns as $pattern ) {
				if ( str_contains( $href, $pattern ) ) {
					return true;
				}
			}
		}
		return false;
	}

	private static function check_privacy_linked( \DOMDocument $dom, array &$checks, array &$details ): void {
		$found = self::has_privacy_linked( $dom );
		$details['privacy_linked'] = $found;

		if ( $found ) {
			$checks[] = [
				'id'       => 'eeat_privacy_linked',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'Enlace a pagina de privacidad / aviso legal detectado.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_privacy_linked',
				'severity'       => 'warning',
				'category'       => 'eeat',
				'message'        => __( 'No se detecto enlace a pagina de privacidad o aviso legal.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Anade un enlace a tu politica de privacidad y/o aviso legal. Es una senal basica de transparencia y confianza (Trustworthiness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function has_privacy_linked( \DOMDocument $dom ): bool {
		$patterns = [ 'privacy', 'privacidad', 'legal', 'aviso-legal', 'terminos', 'terms', 'politica-de-privacidad', 'data-protection', 'gdpr', 'cookies' ];
		foreach ( $dom->getElementsByTagName( 'a' ) as $a ) {
			$href = strtolower( trim( $a->getAttribute( 'href' ) ) );
			foreach ( $patterns as $pattern ) {
				if ( str_contains( $href, $pattern ) ) {
					return true;
				}
			}
		}
		return false;
	}

	private static function check_https( string $url, array &$checks, array &$details ): void {
		$is_https = str_starts_with( strtolower( $url ), 'https://' );
		$details['is_https'] = $is_https;

		if ( $is_https ) {
			$checks[] = [
				'id'       => 'eeat_https',
				'severity' => 'pass',
				'category' => 'eeat',
				'message'  => __( 'El sitio utiliza HTTPS.', 'baloa-structure-auditor-seo' ),
			];
		} else {
			$checks[] = [
				'id'             => 'eeat_https',
				'severity'       => 'error',
				'category'       => 'eeat',
				'message'        => __( 'El sitio no utiliza HTTPS.', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Migra tu sitio a HTTPS. Es un requisito fundamental de seguridad y confianza para usuarios y buscadores (Trustworthiness).', 'baloa-structure-auditor-seo' ),
			];
		}
	}
}

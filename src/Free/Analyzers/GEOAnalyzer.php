<?php
/**
 * BaloaStructureAuditorSEO\Free\Analyzers\GEOAnalyzer
 *
 * Local SEO and Geolocation Analyzer - Basic check.
 *
 * @package SEO_Structure_Inspector
 * @since   2.2.0
 */

declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Free\Analyzers;

use BaloaStructureAuditorSEO\Core\ScoringEngine;
use BaloaStructureAuditorSEO\Core\BaseAnalyzer;
use BaloaStructureAuditorSEO\Core\DTO\ModuleResult;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GEOAnalyzer extends BaseAnalyzer {

	public static function analyze( string $html, string $url = '', array $context = [] ): array|ModuleResult {
		return self::analyze_basic( $html, $url, $context );
	}

	public static function analyze_basic( string $html, string $url = '', array $context = [] ): ModuleResult {
		$dom   = self::load_dom( $html );
		$xpath = new \DOMXPath( $dom );
		$checks  = [];
		$details = [];

		self::check_geographic_meta( $xpath, $checks, $details );
		self::check_nap_consistency( $dom, $html, $checks, $details );
		self::check_eeat_signals( $dom, $xpath, $checks, $details );
		self::check_decay_by_url( $url, $checks );

		return ScoringEngine::build_result( $checks, $details );
	}

	private static function check_geographic_meta( \DOMXPath $xpath, array &$checks, array &$details ): void {
		$geo_pos = self::get_meta_content( $xpath, 'geo.position' );
		$geo_reg = self::get_meta_content( $xpath, 'geo.region' );
		$icbm    = self::get_meta_content( $xpath, 'ICBM' );

		$details['geo_position'] = $geo_pos;
		$details['geo_region']   = $geo_reg;
		$details['icbm']         = $icbm;

		if ( $geo_pos && preg_match( '/^-?\d+(\.\d+)?;\s*-?\d+(\.\d+)?$/', $geo_pos ) ) {
			$checks[] = [ 'id' => 'geo_meta_position', 'severity' => 'pass', 'category' => 'geo', 'message' => "Etiqueta geo.position detectada y valida: {$geo_pos}" ];
		} else {
			$checks[] = [ 'id' => 'geo_meta_position', 'severity' => 'warning', 'category' => 'geo', 'message' => 'Falta o es invalida la etiqueta meta geo.position', 'recommendation' => 'Agrega <meta name="geo.position" content="latitud;longitud"> para indexacion geografica explicita en mapas y buscadores.' ];
		}

		if ( $geo_reg ) {
			$checks[] = [ 'id' => 'geo_meta_region', 'severity' => 'pass', 'category' => 'geo', 'message' => "Etiqueta geo.region detectada: {$geo_reg}" ];
		} else {
			$checks[] = [ 'id' => 'geo_meta_region', 'severity' => 'warning', 'category' => 'geo', 'message' => 'Falta la etiqueta meta geo.region', 'recommendation' => 'Agrega <meta name="geo.region" content="codigo-pais-subdivision"> (ej. "ES-M" para Madrid, España).' ];
		}
	}

	private static function check_nap_consistency( \DOMDocument $dom, string $html, array &$checks, array &$details ): void {
		$nap = self::extract_schema_nap( $dom );
		$details['schema_nap'] = $nap;

		if ( ! $nap['found'] ) {
			$checks[] = [ 'id' => 'geo_local_schema', 'severity' => 'warning', 'category' => 'geo', 'message' => 'Falta marcado de LocalBusiness Schema o datos NAP', 'recommendation' => 'Implementa JSON-LD LocalBusiness con Name, Address y Telephone para impulsar el posicionamiento local y consistencia NAP.' ];
			return;
		}

		$checks[] = [ 'id' => 'geo_local_schema', 'severity' => 'pass', 'category' => 'geo', 'message' => "Marcado LocalBusiness Schema detectado: {$nap['name']}" ];
		$dom_check = self::verify_nap_in_dom( $html, $nap );
		$details['nap_consistency'] = $dom_check;

		if ( $dom_check['name_in_dom'] && $dom_check['phone_in_dom'] ) {
			$checks[] = [ 'id' => 'geo_nap_consistency', 'severity' => 'pass', 'category' => 'geo', 'message' => 'Datos NAP (Name, Phone) consistentes entre Schema y el cuerpo visible del sitio.' ];
		} else {
			$checks[] = [ 'id' => 'geo_nap_consistency', 'severity' => 'error', 'category' => 'geo', 'message' => 'Discrepancia en consistencia NAP (Nombre o Telefono no detectados en el cuerpo HTML)', 'recommendation' => 'Asegurate de que el Telefono (' . $nap['telephone'] . ') y Nombre del negocio (' . $nap['name'] . ') esten impresos visiblemente en el DOM del frontend.' ];
		}
	}

	private static function verify_nap_in_dom( string $html, array $nap ): array {
		$visible = preg_replace( '/<(script|style)\b[^>]*>(.*?)<\/\1>/is', '', $html );
		$lower   = mb_strtolower( $visible );
		$phone_clean  = preg_replace( '/\D/', '', $nap['telephone'] );
		return [
			'name_in_dom'  => ! empty( $nap['name'] ) && str_contains( $lower, mb_strtolower( $nap['name'] ) ),
			'phone_in_dom' => ! empty( $phone_clean ) && str_contains( preg_replace( '/\D/', '', $lower ), $phone_clean ),
		];
	}

	private static function check_eeat_signals( \DOMDocument $dom, \DOMXPath $xpath, array &$checks, array &$details ): void {
		$has_date = self::has_date_visible( $xpath );
		$has_author = self::has_author_visible( $xpath );
		$has_about = self::has_about_linked( $dom );
		$has_cred = self::has_credentials_mentioned( $dom );

		$details['eeat'] = [ 'has_date' => $has_date, 'has_author' => $has_author, 'has_about' => $has_about, 'has_credentials' => $has_cred ];

		$checks[] = $has_date
			? [ 'id' => 'eeat_date_visible', 'severity' => 'pass', 'category' => 'geo', 'message' => __( 'Fecha de publicación/actualización visible detectada.', 'baloa-structure-auditor-seo' ) ]
			: [ 'id' => 'eeat_date_visible', 'severity' => 'warning', 'category' => 'geo', 'message' => __( 'No se detectó fecha de publicación/actualización visible.', 'baloa-structure-auditor-seo' ), 'recommendation' => __( 'Muestra la fecha de publicación o actualización visiblemente en el artículo para aportar frescura.', 'baloa-structure-auditor-seo' ) ];

		$checks[] = $has_author
			? [ 'id' => 'eeat_author_visible', 'severity' => 'pass', 'category' => 'geo', 'message' => __( 'Autor identificado visiblemente en el contenido.', 'baloa-structure-auditor-seo' ) ]
			: [ 'id' => 'eeat_author_visible', 'severity' => 'warning', 'category' => 'geo', 'message' => __( 'No se detectó autor identificado en la página.', 'baloa-structure-auditor-seo' ), 'recommendation' => __( 'Identifica claramente al autor de la publicación para respaldar la confiabilidad del contenido.', 'baloa-structure-auditor-seo' ) ];

		$checks[] = $has_about
			? [ 'id' => 'eeat_about_linked', 'severity' => 'pass', 'category' => 'geo', 'message' => __( 'Enlace a página de Quiénes Somos / Sobre mí detectado.', 'baloa-structure-auditor-seo' ) ]
			: [ 'id' => 'eeat_about_linked', 'severity' => 'warning', 'category' => 'geo', 'message' => __( 'No se detectó enlace a una página de Quiénes Somos o Sobre mí.', 'baloa-structure-auditor-seo' ), 'recommendation' => __( 'Añade un enlace visible a tu página "Sobre nosotros" o "Quiénes somos" para potenciar la transparencia.', 'baloa-structure-auditor-seo' ) ];

		$checks[] = $has_cred
			? [ 'id' => 'eeat_credentials_mentioned', 'severity' => 'pass', 'category' => 'geo', 'message' => __( 'Menciones de credenciales o certificaciones de confianza encontradas.', 'baloa-structure-auditor-seo' ) ]
			: [ 'id' => 'eeat_credentials_mentioned', 'severity' => 'warning', 'category' => 'geo', 'message' => __( 'No se encontraron menciones explícitas de credenciales o certificaciones.', 'baloa-structure-auditor-seo' ), 'recommendation' => __( 'Menciona tus títulos, certificaciones o experiencia profesional para respaldar tu autoridad en la materia.', 'baloa-structure-auditor-seo' ) ];
	}

	private static function has_date_visible( \DOMXPath $xpath ): bool {
		$time_nodes = $xpath->query( '//time' );
		if ( $time_nodes instanceof \DOMNodeList && $time_nodes->length > 0 ) {
			return true;
		}
		foreach ( [ 'date', 'time', 'published', 'modified', 'updated' ] as $cls ) {
			$expr  = '//*[contains(@class, "' . $cls . '") or contains(@itemprop, "' . $cls . '")]';
			$nodes = $xpath->query( $expr );
			if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
				return true;
			}
		}
		return false;
	}

	private static function has_author_visible( \DOMXPath $xpath ): bool {
		$auth_nodes = $xpath->query( '//a[@rel="author"]' );
		if ( $auth_nodes instanceof \DOMNodeList && $auth_nodes->length > 0 ) {
			return true;
		}
		foreach ( [ 'author', 'byline' ] as $cls ) {
			$expr  = '//*[contains(@class, "' . $cls . '") or contains(@itemprop, "' . $cls . '")]';
			$nodes = $xpath->query( $expr );
			if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
				return true;
			}
		}
		return false;
	}

	private static function has_about_linked( \DOMDocument $dom ): bool {
		$patterns = [ 'about', 'nosotros', 'quienes-somos', 'sobre-mi', 'sobre-nosotros' ];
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

	private static function has_credentials_mentioned( \DOMDocument $dom ): bool {
		$body = $dom->getElementsByTagName( 'body' )->item(0);
		if ( ! $body ) {
			return false;
		}
		$text = mb_strtolower( $body->textContent );
		$patterns = [ 'phd', 'doctor', 'dr.', 'dra.', 'licenciado', 'lic.', 'ingeniero', 'ing.', 'experto', 'certificado', 'certificación', 'especialista', 'master', 'máster' ];
		foreach ( $patterns as $pattern ) {
			if ( str_contains( $text, $pattern ) ) {
				return true;
			}
		}
		return false;
	}

	private static function check_decay_by_url( string $url, array &$checks ): void {
		$post_id = function_exists( 'url_to_postid' ) ? url_to_postid( $url ) : 0;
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
				'category'       => 'geo',
				'message'        => __( 'Obsolescencia de contenido detectada (más de 180 días sin actualizar).', 'baloa-structure-auditor-seo' ),
				'recommendation' => __( 'Revisa y actualiza el contenido de este artículo para mantener la frescura.', 'baloa-structure-auditor-seo' ),
			];
		}
	}

	private static function get_meta_content( \DOMXPath $xpath, string $name ): ?string {
		$nodes = $xpath->query( '//meta[@name="' . esc_attr( $name ) . '"]' );
		if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
			return trim( $nodes->item( 0 )->getAttribute( 'content' ) );
		}
		return null;
	}

	private static function extract_schema_nap( \DOMDocument $dom ): array {
		$xpath = new \DOMXPath( $dom );
		$nodes = $xpath->query( '//script[@type="application/ld+json"]' );
		if ( ! $nodes instanceof \DOMNodeList ) {
			return [ 'found' => false, 'name' => '', 'telephone' => '', 'address' => '' ];
		}
		foreach ( $nodes as $script ) {
			$nap = self::parse_script_nap( $script->textContent );
			if ( isset( $nap['found'] ) && $nap['found'] ) {
				return $nap;
			}
		}
		return [ 'found' => false, 'name' => '', 'telephone' => '', 'address' => '' ];
	}

	private static function parse_script_nap( string $content ): array {
		$data = json_decode( $content, true );
		if ( ! is_array( $data ) ) {
			return [ 'found' => false ];
		}
		foreach ( $data['@graph'] ?? [ $data ] as $entry ) {
			$type = $entry['@type'] ?? '';
			$type = is_array( $type ) ? ( $type[0] ?? '' ) : $type;
			if ( $type === 'LocalBusiness' || ( is_string( $type ) && str_contains( $type, 'LocalBusiness' ) ) || self::is_local_business_subclass( $type ) ) {
				$addr = $entry['address'] ?? null;
				$street = is_array( $addr ) ? ( $addr['streetAddress'] ?? '' ) : ( $addr ?? '' );
				return [ 'found' => true, 'name' => $entry['name'] ?? '', 'telephone' => $entry['telephone'] ?? '', 'address' => $street ];
			}
		}
		return [ 'found' => false ];
	}

	private static function is_local_business_subclass( string $type ): bool {
		$subclasses = [ 'Restaurant', 'Dentist', 'AutomotiveBusiness', 'FinancialService', 'GeneralContractor', 'HealthAndBeautyBusiness', 'HomeAndConstructionBusiness', 'LegalService', 'MedicalBusiness', 'ProfessionalService' ];
		return in_array( $type, $subclasses, true );
	}
}

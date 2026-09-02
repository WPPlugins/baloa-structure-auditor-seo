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
use BaloaStructureAuditorSEO\Core\DTO\AnalyzerResult;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GEOAnalyzer extends BaseAnalyzer {

	public function analyze( \BaloaStructureAuditorSEO\Core\DTO\AnalysisContext $context ): \BaloaStructureAuditorSEO\Core\DTO\AnalyzerResult {
		$html = $context->html;
		$url = $context->url;
		$context_array = $context->extra;
		return self::analyze_basic( $html, $url, $context_array );
	}

	public static function analyze_basic( string $html, string $url = '', array $context = [] ): AnalyzerResult {
		$dom   = \BaloaStructureAuditorSEO\Core\Utils\DOMUtils::load_dom( $html );
		$xpath = new \DOMXPath( $dom );
		$checks  = [];
		$details = [];

		self::check_geographic_meta( $xpath, $checks, $details );
		self::check_nap_consistency( $dom, $html, $checks, $details );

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

	private static function get_meta_content( \DOMXPath $xpath, string $name ): ?string {
		$nodes = $xpath->query( '//meta[@name="' . esc_attr( $name ) . '"]' );
		if ( $nodes instanceof \DOMNodeList && $nodes->length > 0 ) {
			return trim( $nodes->item( 0 )->getAttribute( 'content' ) );
		}
		return null;
	}

	private static function extract_schema_nap( \DOMDocument $dom ): array {
		$items = \BaloaStructureAuditorSEO\Services\JsonLdExtractor::extract_from_dom( $dom );
		foreach ( $items as $data ) {
			$nap = self::parse_script_nap( $data );
			if ( isset( $nap['found'] ) && $nap['found'] ) {
				return $nap;
			}
		}
		return [ 'found' => false, 'name' => '', 'telephone' => '', 'address' => '' ];
	}

	private static function parse_script_nap( array $data ): array {
		if ( empty( $data ) ) {
			return [ 'found' => false ];
		}
		foreach ( $data['@graph'] ?? [ $data ] as $entry ) {
			$type = \BaloaStructureAuditorSEO\Services\JsonLdExtractor::normalize_type( $entry['@type'] ?? '' );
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

	public function id(): string {
		return 'geo';
	}
}

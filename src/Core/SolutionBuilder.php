<?php
declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Core;

if ( ! defined( 'ABSPATH' ) ) exit;

class SolutionBuilder {

	public static function build( string $check_id, string $module, string $fallback_desc = '', string $html = '' ): string {
		$check_id_original = $check_id;
		$check_id = self::normalize_check_id( $check_id );

		$user_snippet = null;
		if ( ! empty( $html ) ) {
			$user_snippet = SnippetExtractor::extract( $check_id_original, $html );
		}

		$how_steps = self::get_how_steps( $check_id_original );

		$term = Bookman::get_term( $check_id_original );
		if ( $term ) {
			return self::format_solution(
				$term['name'],
				! empty( $fallback_desc ) ? $fallback_desc : $term['short_definition'],
				$term['example_good'] ?? '',
				$user_snippet,
				$term['why_it_matters'] ?? '',
				! empty( $how_steps ) ? $how_steps : ( isset( $term['recommendation'] ) ? [ $term['recommendation'] ] : [] ),
				$term['source_name'] ?? '',
				$term['source_url'] ?? '',
			);
		}

		return self::format_solution(
			! empty( $fallback_desc ) ? 'Solución recomendada' : 'Solución para ' . esc_html( $check_id ),
			! empty( $fallback_desc ) ? esc_html( $fallback_desc ) : 'Revisa la documentación del glosario para más detalles sobre este elemento.',
			'',
			$user_snippet,
			null,
			$how_steps,
		);
	}

	public static function normalize_check_id( string $check_id ): string {
		$mappings = [
			'heading_order'          => 'heading_hierarchy',
			'images_empty_alt'       => 'images_missing_alt',
			'schema_json_ld_valid'   => 'schema_present',
			'llms_full_txt_present'  => 'llms_txt_present',
			'twitter_incomplete'     => 'twitter_card',
		];
		foreach ( $mappings as $prefix => $target ) {
			if ( str_starts_with( $check_id, $prefix ) || $check_id === $prefix ) {
				return $target;
			}
		}
		return $check_id;
	}

	public static function format_solution(
		string $title,
		string $desc,
		string $example,
		?string $user_snippet = null,
		?string $why = null,
		array $how_steps = [],
		string $source_name = '',
		string $source_url = ''
	): string {
		$html  = '<div class="baloa-solution">';
		$html .= '<h4 class="baloa-solution-title">' . esc_html( $title ) . '</h4>';
		$html .= '<p class="baloa-solution-desc">' . esc_html( $desc ) . '</p>';

		if ( $why !== null && $why !== '' ) {
			$html .= '<div class="baloa-solution-why">';
			$html .= '<strong class="baloa-solution-label">Por qué es importante</strong>';
			$html .= '<p class="baloa-solution-why-text">' . esc_html( $why ) . '</p>';
			$html .= '</div>';
		}

		if ( ! empty( $how_steps ) ) {
			$html .= '<div class="baloa-solution-how">';
			$html .= '<strong class="baloa-solution-label">Pasos para solucionarlo</strong>';
			$html .= '<ol class="baloa-solution-steps">';
			foreach ( $how_steps as $step ) {
				$html .= '<li>' . esc_html( $step ) . '</li>';
			}
			$html .= '</ol>';
			$html .= '</div>';
		}

		if ( $user_snippet !== null && $user_snippet !== '' ) {
			$html .= '<strong class="baloa-solution-label">Código detectado en tu página</strong>';
			$html .= '<pre class="baloa-solution-code"><code>' . esc_html( $user_snippet ) . '</code></pre>';
		}

		if ( $example !== '' ) {
			$html .= '<strong class="baloa-solution-label">Código sugerido</strong>';
			$html .= '<pre class="baloa-solution-code"><code>' . esc_html( $example ) . '</code></pre>';
		}

		if ( $source_url !== '' ) {
			$label = $source_name !== '' ? $source_name : 'Fuente oficial';
			$html .= '<div class="baloa-solution-source">';
			$html .= '<a href="' . esc_url( $source_url ) . '" target="_blank" rel="noopener noreferrer" class="baloa-solution-source-link">';
			$html .= esc_html( $label ) . ' ↗';
			$html .= '</a>';
			$html .= '</div>';
		}

		$html .= '</div>';
		return $html;
	}

	private static function get_how_steps( string $check_id ): array {
		$presented = CheckCatalog::present( [
			'id'       => $check_id,
			'severity' => 'warning',
		] );
		if ( ! is_array( $presented ) ) {
			return [];
		}
		return is_array( $presented['how'] ?? null ) ? $presented['how'] : [];
	}
}

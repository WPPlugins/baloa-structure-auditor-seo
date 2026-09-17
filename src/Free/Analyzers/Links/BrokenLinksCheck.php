<?php
/**
 * BaloaStructureAuditorSEO\Free\Analyzers\Links\BrokenLinksCheck
 *
 * Checks for broken links using HEAD requests.
 * Classifies links as ok, broken, redirect, or timeout.
 *
 * @package SEO_Structure_Inspector
 * @since   2.2.0
 */

declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Free\Analyzers\Links;

use BaloaStructureAuditorSEO\Core\Http;
use BaloaStructureAuditorSEO\Services\FetcherService;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BrokenLinksCheck {

	public static function check_links( array $urls, int $timeout = 5 ): array {
		$results = [];
		foreach ( $urls as $url ) {
			$results[] = self::check_single_link( $url, $timeout );
		}
		return $results;
	}

	private static function check_single_link( string $url, int $timeout ): array {
		if ( ! FetcherService::is_safe_remote_url( $url ) || ! FetcherService::is_dns_safe( $url ) ) {
			return [ 'url' => $url, 'status_code' => null, 'type' => 'broken', 'error' => 'URL no permitida (SSRF protection)' ];
		}

		$response = wp_remote_head( $url, Http::args( [ 'timeout' => $timeout ] ) );

		if ( is_wp_error( $response ) ) {
			$err = $response->get_error_message();
			$type = ( str_contains( $err, 'timed out' ) ) ? 'timeout' : 'broken';
			return [ 'url' => $url, 'status_code' => null, 'type' => $type, 'error' => $err ];
		}

		$status = wp_remote_retrieve_response_code( $response );
		$type = ( $status >= 200 && $status < 300 ) ? 'ok' : ( ( $status >= 300 && $status < 400 ) ? 'redirect' : 'broken' );
		return [ 'url' => $url, 'status_code' => $status, 'type' => $type ];
	}

	public static function generate_checks( array $results ): array {
		$total = count( $results );
		if ( $total === 0 ) {
			return [];
		}
		$stats = self::calculate_stats( $results );
		$checks = [];

		self::add_broken_checks( $stats, $total, $results, $checks );
		self::add_redirect_checks( $stats, $total, $results, $checks );
		self::add_timeout_checks( $stats, $total, $results, $checks );
		self::add_ok_checks( $stats, $total, $checks );

		return $checks;
	}

	private static function calculate_stats( array $results ): array {
		$stats = [ 'broken' => 0, 'redirect' => 0, 'timeout' => 0, 'ok' => 0 ];
		foreach ( $results as $r ) {
			$type = $r['type'] ?? 'broken';
			$stats[ $type ] = ( $stats[ $type ] ?? 0 ) + 1;
		}
		return $stats;
	}

	private static function add_broken_checks( array $stats, int $total, array $results, array &$checks ): void {
		if ( $stats['broken'] <= 0 ) {
			return;
		}
		$broken = array_values( array_filter( $results, fn( $r ) => ( $r['type'] ?? '' ) === 'broken' ) );
		$checks[] = [
			'id'             => 'links_broken_check',
			'severity'       => 'error',
			'category'       => 'links',
			'message'        => "Se encontraron {$stats['broken']} enlaces rotos ({$stats['broken']}/{$total})",
			'recommendation' => 'Los enlaces rotos perjudican la experiencia de usuario y el rastreo SEO. Revisa y corrige o elimina los enlaces que devuelven errores 404, 410 o 500.',
			'context'        => [
				'broken_count' => $stats['broken'],
				'total'        => $total,
				'broken_links' => $broken,
				'items'        => $broken,
				'samples'      => $broken,
			],
		];
	}

	private static function add_redirect_checks( array $stats, int $total, array $results, array &$checks ): void {
		if ( $stats['redirect'] <= 0 ) {
			return;
		}
		$redirects = array_values( array_filter( $results, fn( $r ) => ( $r['type'] ?? '' ) === 'redirect' ) );
		$checks[] = [
			'id'             => 'links_redirect_check',
			'severity'       => 'warning',
			'category'       => 'links',
			'message'        => "Se encontraron {$stats['redirect']} redirecciones ({$stats['redirect']}/{$total})",
			'recommendation' => 'Las redirecciones innecesarias ralentizan la carga y diluyen la autoridad. Actualiza los enlaces para que apunten a la URL definitiva.',
			'context'        => [
				'redirect_count' => $stats['redirect'],
				'total'          => $total,
				'items'          => $redirects,
				'samples'        => $redirects,
			],
		];
	}

	private static function add_timeout_checks( array $stats, int $total, array $results, array &$checks ): void {
		if ( $stats['timeout'] <= 0 ) {
			return;
		}
		$timeouts = array_values( array_filter( $results, fn( $r ) => ( $r['type'] ?? '' ) === 'timeout' ) );
		$checks[] = [
			'id'             => 'links_timeout_check',
			'severity'       => 'warning',
			'category'       => 'links',
			'message'        => "Se encontraron {$stats['timeout']} enlaces con timeout ({$stats['timeout']}/{$total})",
			'recommendation' => 'Los enlaces que no responden pueden indicar servidores lentos o caídos. Revisa estos enlaces periódicamente.',
			'context'        => [
				'timeout_count' => $stats['timeout'],
				'total'         => $total,
				'items'         => $timeouts,
				'samples'       => $timeouts,
			],
		];
	}

	private static function add_ok_checks( array $stats, int $total, array &$checks ): void {
		if ( $stats['broken'] === 0 && $stats['redirect'] === 0 && $stats['timeout'] === 0 && $stats['ok'] > 0 ) {
			$checks[] = [
				'id'       => 'links_broken_check',
				'severity' => 'pass',
				'category' => 'links',
				'message'  => "Todos los enlaces funcionan correctamente ({$stats['ok']}/{$total})",
				'context'  => [ 'ok_count' => $stats['ok'], 'total' => $total ],
			];
		}
	}
}

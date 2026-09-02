<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Services\HistoryService
 * 
 * Manages score history for posts.
 * Stores analysis snapshots in post meta for tracking SEO progress over time.
 *
 * @package SEO_Structure_Inspector
 * @since   2.5.0
 */

namespace BaloaStructureAuditorSEO\Services;

use BaloaStructureAuditorSEO\Core\DTO\AnalysisResult;

if ( ! defined( 'ABSPATH' ) ) exit;

class HistoryService {

	const META_KEY = '_baloa_history';
	const MAX_SNAPSHOTS = 30;

	/**
	 * Save a snapshot of analysis results to post history.
	 *
	 * @param int $post_id Post ID.
	 * @param AnalysisResult $result Analysis result.
	 * @param string $keyword Target keyword.
	 * @return void
	 */
	public static function save_snapshot( int $post_id, AnalysisResult $result, string $keyword = '' ): void {
		if ( $post_id <= 0 ) return;

		$history = self::get_history( $post_id );

		$snapshot = [
			'timestamp'    => time(),
			'global_score' => $result->globalScore,
			'scores'       => self::extract_scores( $result ),
			'strategy'     => $result->strategy,
			'keyword'      => $keyword,
		];

		// Add new snapshot to beginning
		array_unshift( $history, $snapshot );

		// Keep only MAX_SNAPSHOTS
		if ( count( $history ) > self::MAX_SNAPSHOTS ) {
			$history = array_slice( $history, 0, self::MAX_SNAPSHOTS );
		}

		update_post_meta( $post_id, self::META_KEY, $history );
	}

	/**
	 * Get all history snapshots for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array Array of snapshots ordered by timestamp DESC.
	 */
	public static function get_history( int $post_id ): array {
		$history = get_post_meta( $post_id, self::META_KEY, true );
		if ( ! is_array( $history ) ) {
			return [];
		}
		return $history;
	}

	/**
	 * Get the latest snapshot for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array|null Latest snapshot or null if no history.
	 */
	public static function get_latest( int $post_id ): ?array {
		$history = self::get_history( $post_id );
		if ( empty( $history ) ) {
			return null;
		}
		return $history[0];
	}

	/**
	 * Clear all history for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	public static function clear_history( int $post_id ): void {
		delete_post_meta( $post_id, self::META_KEY );
	}

	/**
	 * Extract scores from AnalysisResult.
	 *
	 * @param AnalysisResult $result Analysis result.
	 * @return array Scores array.
	 */
	private static function extract_scores( AnalysisResult $result ): array {
		$scores = [];
		$modules = [
			'html' => $result->html,
			'keyword' => $result->eeat,
			'schema' => $result->schema,
			'readability' => $result->readability,
			'metatags' => $result->metatags,
			'llms' => $result->llms,
			'aeo' => $result->aeo,
			'cwv' => $result->cwv,
			'links' => $result->links,
		];

		foreach ( $modules as $name => $module ) {
			if ( $module !== null && ! $module->skipped && $module->error === null ) {
				$scores[ $name ] = $module->score;
			} else {
				$scores[ $name ] = null;
			}
		}

		return $scores;
	}
}

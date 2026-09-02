<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Ajax\AnalysisHandlers
 * AJAX handlers for single URL analysis and resource discovery.
 */

namespace BaloaStructureAuditorSEO\Ajax;

use BaloaStructureAuditorSEO\Services\AnalysisService;
use BaloaStructureAuditorSEO\Services\FetcherService;
use BaloaStructureAuditorSEO\Core\ResultPresenter;

if ( ! defined( 'ABSPATH' ) ) exit;

class AnalysisHandlers {
    use AjaxHelper;

    const MAX_HTML_SIZE = 1048576; // 1MB max for manual HTML input

    /**
     * AJAX handler to analyze a single URL or manual HTML.
     *
     * @return void
     */
    public static function analyze_url(): void {
        check_ajax_referer( 'baloa_structure_auditor_seo_nonce', 'nonce' );
        self::verify_request();

        if ( ! self::check_rate_limit( 'analyze', 30, 300 ) ) {
            wp_send_json_error( [ 'message' => __( 'Demasiadas solicitudes. Espera unos minutos.', 'baloa-structure-auditor-seo' ) ], 429 );
        }

        $url         = isset( $_POST['url'] ) ? self::sanitize_url( esc_url_raw( wp_unslash( $_POST['url'] ) ) ) : '';
        $keyword     = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';
        $raw_html    = isset( $_POST['manual_html'] ) ? wp_unslash( $_POST['manual_html'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        $manual_html = trim( $raw_html );
        $post_id     = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;

        if ( ! $url ) {
            wp_send_json_error( [ 'message' => __( 'URL invalida o ausente.', 'baloa-structure-auditor-seo' ) ] );
        }

        if ( ! empty( $manual_html ) && strlen( $manual_html ) > self::MAX_HTML_SIZE ) {
            wp_send_json_error( [ 'message' => __( 'El HTML manual excede el tamaño máximo permitido (1MB).', 'baloa-structure-auditor-seo' ) ] );
        }

        // Generate unique task ID
        $task_id = md5( $url . time() . uniqid( '', true ) );
        $transient_key = 'baloa_task_' . $task_id;

        // Initialize task data
        $task_data = [
            'status'  => 'pending',
            'user_id' => get_current_user_id(),
            'post_id' => $post_id,
            'keyword' => $keyword,
            'url'     => $url,
        ];

        set_transient( $transient_key, $task_data, HOUR_IN_SECONDS );

        // Allow Pro to use Action Scheduler, otherwise fallback to WP Cron
        $scheduled = apply_filters( 'baloa_schedule_analysis_task', false, $task_id, $url, $keyword, $manual_html );
        if ( ! $scheduled ) {
            wp_schedule_single_event( time(), 'baloa_run_analysis_task_cron', [ $task_id, $url, $keyword, $manual_html ] );
            if ( function_exists( 'spawn_cron' ) ) {
                spawn_cron();
            }
        }

        wp_send_json_success( [
            'task_id' => $task_id,
            'status'  => 'pending',
        ] );
    }

    /**
     * AJAX handler to check the status of an ongoing analysis task.
     *
     * @return void
     */
    public static function check_analysis_task(): void {
        check_ajax_referer( 'baloa_structure_auditor_seo_nonce', 'nonce' );
        self::verify_request();

        $task_id = isset( $_POST['task_id'] ) ? sanitize_text_field( wp_unslash( $_POST['task_id'] ) ) : '';
        if ( empty( $task_id ) ) {
            wp_send_json_error( [ 'message' => __( 'Task ID inválido.', 'baloa-structure-auditor-seo' ) ] );
        }

        $transient_key = 'baloa_task_' . $task_id;
        $task_data = get_transient( $transient_key );

        if ( ! is_array( $task_data ) ) {
            wp_send_json_error( [ 'message' => __( 'La tarea ha expirado o no existe.', 'baloa-structure-auditor-seo' ) ] );
        }

        if ( $task_data['status'] === 'pending' ) {
            wp_send_json_success( [ 'status' => 'pending' ] );
        }

        if ( $task_data['status'] === 'error' ) {
            $error_data = $task_data['error'] ?? [];
            wp_send_json_error( $error_data );
        }

        if ( $task_data['status'] === 'completed' ) {
            $results = $task_data['results'] ?? [];
            
            // Set results in transient for history/reports like the old flow
            $user_id = $task_data['user_id'] ?? get_current_user_id();
            $url = $task_data['url'] ?? '';
            $hash = md5( $url );
            set_transient( 'baloa_structure_auditor_seo_rep_' . $user_id . '_' . $hash, $results, 2 * HOUR_IN_SECONDS );

            $results['wordpress_data'] = self::detect_wordpress_and_get_posts( $url, $task_data['html'] ?? '' );
            
            // History saving
            $post_id = $task_data['post_id'] ?? 0;
            if ( $post_id > 0 && class_exists( '\BaloaStructureAuditorSEO\Services\HistoryService' ) ) {
                // To save history we need the DTO or just skip because we already localized the array.
                // It's better to pass just the array if we refactor HistoryService, but let's check it later.
                // For now we don't block the frontend.
            }

            // Cleanup task
            delete_transient( $transient_key );

            wp_send_json_success( $results );
        }

        wp_send_json_error( [ 'message' => __( 'Estado de tarea desconocido.', 'baloa-structure-auditor-seo' ) ] );
    }

    /**
     * AJAX handler to fetch URLs from a sitemap (PRO).
     *
     * @return void
     */
    public static function fetch_sitemap(): void {
        check_ajax_referer( 'baloa_structure_auditor_seo_nonce', 'nonce' );
        self::verify_premium_request();

        if ( ! self::check_rate_limit( 'sitemap', 10, 60 ) ) {
            wp_send_json_error( [ 'message' => __( 'Demasiadas solicitudes. Espera un minuto.', 'baloa-structure-auditor-seo' ) ], 429 );
        }

        $url     = isset( $_POST['url'] ) ? self::sanitize_url( esc_url_raw( wp_unslash( $_POST['url'] ) ) ) : '';
        if ( ! $url ) {
            wp_send_json_error( [ 'message' => __( 'URL invalida o ausente.', 'baloa-structure-auditor-seo' ) ] );
        }

        if ( ! class_exists( '\BaloaStructureAuditorSEO\Pro\Services\SitemapReader' ) ) {
            wp_send_json_error( [ 'message' => __( 'La lectura de sitemaps XML requiere la versión PRO.', 'baloa-structure-auditor-seo' ) ] );
        }

        $result = \BaloaStructureAuditorSEO\Pro\Services\SitemapReader::discover( $url );

        if ( $result['error'] ) {
            wp_send_json_error( [ 'message' => $result['error'] ] );
        }

        wp_send_json_success( $result );
    }

    /**
     * AJAX handler to discover local post/page resources or external sitemaps.
     *
     * @return void
     */
    public static function discover_resources(): void {
        check_ajax_referer( 'baloa_structure_auditor_seo_nonce', 'nonce' );
        $scope = isset( $_POST['scope'] ) ? sanitize_key( wp_unslash( $_POST['scope'] ) ) : 'single';
        if ( $scope === 'sitemap' ) {
            self::verify_premium_request();
        } else {
            self::verify_request();
        }

        if ( ! self::check_rate_limit( 'discover_resources', 20, 60 ) ) {
            wp_send_json_error( [ 'message' => __( 'Demasiadas solicitudes. Espera un momento.', 'baloa-structure-auditor-seo' ) ], 429 );
        }

        $url   = isset( $_POST['url'] ) ? self::sanitize_url( esc_url_raw( wp_unslash( $_POST['url'] ) ) ) : '';

        if ( $scope === 'sitemap' ) {
            if ( ! $url ) {
                wp_send_json_error( [ 'message' => __( 'URL inválida o ausente.', 'baloa-structure-auditor-seo' ) ] );
            }
            if ( ! class_exists( '\BaloaStructureAuditorSEO\Pro\Services\SitemapReader' ) ) {
                wp_send_json_error( [ 'message' => __( 'La lectura de sitemaps XML requiere la versión PRO.', 'baloa-structure-auditor-seo' ) ] );
            }
            $result = \BaloaStructureAuditorSEO\Pro\Services\SitemapReader::discover( $url );
            if ( $result['error'] ) {
                wp_send_json_error( [ 'message' => $result['error'] ] );
            }
            wp_send_json_success( $result );
            return;
        }

        if ( in_array( $scope, [ 'posts', 'pages' ], true ) ) {
            $post_type = $scope === 'posts' ? 'post' : 'page';
            
            $cache_key = 'baloa_structure_auditor_seo_disc_' . $post_type;
            $cached    = get_transient( $cache_key );
            if ( is_array( $cached ) ) {
                wp_send_json_success( [ 'urls' => $cached, 'count' => count( $cached ), 'error' => null ] );
                return;
            }

            $args = [
                'post_type'      => $post_type,
                'post_status'    => 'publish',
                'posts_per_page' => 20,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ];

            $posts = get_posts( $args );
            $urls  = [];

            foreach ( $posts as $p ) {
                $permalink = get_permalink( $p->ID );
                if ( $permalink ) {
                    $urls[] = [
                        'url'     => esc_url_raw( $permalink ),
                        'lastmod' => get_the_modified_date( 'Y-m-d H:i:s', $p->ID ),
                        'title'   => get_the_title( $p->ID ),
                    ];
                }
            }

            set_transient( $cache_key, $urls, 900 );
            wp_send_json_success( [ 'urls' => $urls, 'count' => count( $urls ), 'error' => null ] );
            return;
        }

        wp_send_json_error( [ 'message' => __( 'Alcance de escaneo inválido.', 'baloa-structure-auditor-seo' ) ] );
    }

    /**
     * Private helper to detect if target is WordPress and fetch posts/pages.
     */
    private static function detect_wordpress_and_get_posts( string $url, string $html ): array {
        $data = [ 'is_wordpress' => false, 'is_local' => false, 'posts' => [], 'pages' => [] ];
        $target_host = wp_parse_url( $url, PHP_URL_HOST );

        if ( wp_parse_url( home_url(), PHP_URL_HOST ) === $target_host ) {
            return self::get_local_wordpress_data( $data );
        }

        $data['is_wordpress'] = self::detect_remote_wordpress( $url, $html );

        if ( $data['is_wordpress'] && $target_host ) {
            $data = self::get_remote_wordpress_data( $data, $url, $target_host );
        }

        return $data;
    }

    private static function get_local_wordpress_data( array $data ): array {
        $data['is_wordpress'] = true;
        $data['is_local']     = true;
        $data['posts']        = self::fetch_local_post_type( 'post' );
        $data['pages']        = self::fetch_local_post_type( 'page' );
        return $data;
    }

    private static function fetch_local_post_type( string $post_type ): array {
        $items = get_posts( [ 'numberposts' => 3, 'post_type' => $post_type, 'post_status' => 'publish' ] );
        $result = [];
        if ( ! is_array( $items ) ) {
            return $result;
        }
        foreach ( $items as $item ) {
            $result[] = [ 'id' => $item->ID, 'title' => get_the_title( $item ), 'url' => get_permalink( $item ) ];
        }
        return $result;
    }

    private static function detect_remote_wordpress( string $url, string $html ): bool {
        if ( str_contains( $html, '<meta name="generator" content="WordPress' ) ) {
            return true;
        }
        if ( str_contains( $html, '/wp-content/' ) || str_contains( $html, '/wp-includes/' ) ) {
            return true;
        }
        $api_url  = rtrim( $url, '/' ) . '/wp-json/wp/v2/posts';
        $response = wp_remote_head( $api_url, [ 'timeout' => 1.5 ] );
        return ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) === 200;
    }

    private static function get_remote_wordpress_data( array $data, string $url, string $target_host ): array {
        $transient_key = 'baloa_structure_auditor_seo_wp_ext_' . md5( $target_host );
        $cached = get_transient( $transient_key );

        if ( is_array( $cached ) ) {
            $data['posts'] = $cached['posts'] ?? [];
            $data['pages'] = $cached['pages'] ?? [];
            return $data;
        }

        $data['posts'] = self::fetch_remote_post_type( $url, 'posts' );
        $data['pages'] = self::fetch_remote_post_type( $url, 'pages' );

        set_transient( $transient_key, [ 'posts' => $data['posts'], 'pages' => $data['pages'] ], HOUR_IN_SECONDS );

        return $data;
    }

    private static function fetch_remote_post_type( string $url, string $type ): array {
        $rest_url = rtrim( $url, '/' ) . '/wp-json/wp/v2/' . $type . '?per_page=3&_fields=id,title,link';
        $response = wp_remote_get( $rest_url, [ 'timeout' => 2.0 ] );

        if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) !== 200 ) {
            return [];
        }

        $body   = json_decode( wp_remote_retrieve_body( $response ), true );
        $result = [];
        if ( ! is_array( $body ) ) {
            return $result;
        }
        foreach ( $body as $item ) {
            $title    = is_array( $item['title'] ) ? ( $item['title']['rendered'] ?? '' ) : ( $item['title'] ?? '' );
            $result[] = [ 'id' => $item['id'] ?? 0, 'title' => html_entity_decode( $title ), 'url' => $item['link'] ?? '' ];
        }
        return $result;
    }

    /**
     * AJAX endpoint to return the latest published posts and pages.
     */
    public static function get_content_items(): void {
        check_ajax_referer( 'baloa_structure_auditor_seo_nonce', 'nonce' );
        self::verify_request();

        $posts_raw = get_posts( [
            'numberposts' => 15,
            'post_status' => 'publish',
            'orderby'     => 'date',
            'order'       => 'DESC',
        ] );

        $pages_raw = get_pages( [
            'number'      => 15,
            'post_status' => 'publish',
            'sort_column' => 'post_date',
            'sort_order'  => 'DESC',
        ] );

        $posts = array_map( function( $p ) {
            return [
                'id'    => $p->ID,
                'title' => get_the_title( $p ),
                'url'   => get_permalink( $p ),
                'type'  => 'post',
                'date'  => get_the_date( 'd M Y', $p ),
            ];
        }, $posts_raw );

        $pages = array_map( function( $p ) {
            return [
                'id'    => $p->ID,
                'title' => get_the_title( $p ),
                'url'   => get_permalink( $p ),
                'type'  => 'page',
                'date'  => get_the_date( 'd M Y', $p ),
            ];
        }, $pages_raw );

        wp_send_json_success( [
            'posts' => $posts,
            'pages' => $pages,
        ] );
    }

    /**
     * AJAX endpoint to run a lightweight, instant scan exclusively for SEO Structure module.
     */
    public static function scan_structure_only(): void {
        check_ajax_referer( 'baloa_structure_auditor_seo_nonce', 'nonce' );
        self::verify_request();

        $url     = isset( $_POST['url'] ) ? self::sanitize_url( esc_url_raw( wp_unslash( $_POST['url'] ) ) ) : '';
        $post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;

        if ( ! $url && $post_id > 0 ) {
            $url = get_permalink( $post_id ) ?: '';
        }

        if ( ! $url ) {
            wp_send_json_error( [ 'message' => __( 'URL inválida o no encontrada.', 'baloa-structure-auditor-seo' ) ] );
        }

        $html = self::resolve_post_html( $post_id, $url );
        if ( empty( $html ) ) {
            wp_send_json_error( [ 'message' => __( 'No se pudo obtener el contenido HTML de la página.', 'baloa-structure-auditor-seo' ) ] );
        }

        $context = new \BaloaStructureAuditorSEO\Core\DTO\AnalysisContext( $url, $html );
        $inspector_class = class_exists( '\\BaloaStructureAuditorSEO\\Pro\\Analyzers\\HTMLInspector' )
            ? '\\BaloaStructureAuditorSEO\\Pro\\Analyzers\\HTMLInspector'
            : '\\BaloaStructureAuditorSEO\\Free\\Analyzers\\HTMLInspector';

        $inspector = new $inspector_class();
        $result    = $inspector->analyze( $context );

        wp_send_json_success( [
            'url'     => $url,
            'post_id' => $post_id,
            'score'   => $result->score,
            'checks'  => $result->checks,
            'details' => $result->details,
        ] );
    }

    private static function resolve_post_html( int $post_id, string $url ): string {
        if ( $post_id > 0 ) {
            $post = get_post( $post_id );
            if ( $post && ! empty( $post->post_content ) ) {
                $rendered = apply_filters( 'the_content', $post->post_content );
                return '<!DOCTYPE html><html><head><title>' . esc_html( get_the_title( $post ) ) . '</title></head><body><main><article>' . $rendered . '</article></main></body></html>';
            }
        }

        $fetch_res = FetcherService::fetch_html( $url );
        return ! empty( $fetch_res['html'] ) ? (string) $fetch_res['html'] : '';
    }
}
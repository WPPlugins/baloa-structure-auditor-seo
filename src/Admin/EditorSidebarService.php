<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Admin\EditorSidebarService
 *
 * Enqueues block editor (Gutenberg) sidebar assets and localizes runtime data.
 *
 * @package BaloaStructureAuditorSEO\Admin
 * @since   4.0.0
 */

namespace BaloaStructureAuditorSEO\Admin;

use BaloaStructureAuditorSEO\Core\Capabilities;
use BaloaStructureAuditorSEO\Core\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EditorSidebarService {

	/**
	 * Registers action hooks for block editor assets.
	 */
	public static function register_hooks(): void {
		add_action( 'enqueue_block_editor_assets', [ __CLASS__, 'enqueue_editor_assets' ] );
	}

	/**
	 * Enqueues scripts and styles for the Gutenberg sidebar plugin.
	 */
	public static function enqueue_editor_assets(): void {
		if ( ! Capabilities::user_can_analyze() ) {
			return;
		}

		$post = get_post();
		if ( ! $post || ! in_array( $post->post_type, [ 'post', 'page' ], true ) ) {
			return;
		}

		$css_file = BALOA_STRUCTURE_AUDITOR_SEO_DIR . 'assets/admin-editor-sidebar.css';
		$js_file  = BALOA_STRUCTURE_AUDITOR_SEO_DIR . 'assets/admin-editor-sidebar.js';

		$css_ver = file_exists( $css_file ) ? (string) filemtime( $css_file ) : BALOA_STRUCTURE_AUDITOR_SEO_VERSION;
		$js_ver  = file_exists( $js_file ) ? (string) filemtime( $js_file ) : BALOA_STRUCTURE_AUDITOR_SEO_VERSION;

		wp_enqueue_style(
			'baloa-editor-sidebar-css',
			BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/admin-editor-sidebar.css',
			[ 'wp-components' ],
			$css_ver
		);

		$deps = [
			'wp-plugins',
			'wp-edit-post',
			'wp-element',
			'wp-components',
			'wp-data',
			'wp-block-editor',
			'wp-blocks',
			'wp-i18n',
		];

		wp_enqueue_script(
			'baloa-editor-sidebar-js',
			BALOA_STRUCTURE_AUDITOR_SEO_URL . 'assets/admin-editor-sidebar.js',
			$deps,
			$js_ver,
			true
		);

		$is_premium = Plugin::get_instance()->get_license()->is_premium();
		$ai_active  = false;

		if ( class_exists( '\BaloaStructureAuditorSEO\Pro\Services\AI\AIManager' ) ) {
			$provider  = \BaloaStructureAuditorSEO\Pro\Services\AI\AIManager::get_active_provider();
			$ai_active = $provider && $provider->is_configured();
		}

		$localized = self::get_localized_data( $post, $is_premium, $ai_active );
		wp_localize_script( 'baloa-editor-sidebar-js', 'BALOA_EDITOR', $localized );
	}

	/**
	 * Builds localized configuration and strings for the block editor.
	 */
	private static function get_localized_data( \WP_Post $post, bool $is_premium, bool $ai_active ): array {
		return [
			'ajax_url'   => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'baloa_structure_auditor_seo_nonce' ),
			'post_id'    => $post->ID,
			'post_url'   => get_permalink( $post->ID ) ?: '',
			'post_title' => $post->post_title,
			'is_premium' => $is_premium,
			'ai_active'  => $ai_active,
			'i18n'       => self::get_i18n_strings(),
		];
	}

	/**
	 * Returns translated strings for the editor sidebar modules.
	 */
	private static function get_i18n_strings(): array {
		return [
			// General & Tabs
			'assistant_title'     => __( 'Baloa Editor Assistant', 'baloa-structure-auditor-seo' ),
			'assistant_subtitle'  => __( 'Copiloto de estructura, medios, AEO y citas en tiempo real.', 'baloa-structure-auditor-seo' ),
			'tab_outline'         => __( 'Estructura', 'baloa-structure-auditor-seo' ),
			'tab_media'           => __( 'Imágenes', 'baloa-structure-auditor-seo' ),
			'tab_aeo'             => __( 'AEO & Snippets', 'baloa-structure-auditor-seo' ),
			'tab_citations'       => __( 'Citas & Fuentes', 'baloa-structure-auditor-seo' ),

			// Pestaña Estructura / Jerarquía
			'outline_title'       => __( 'Árbol de Encabezados en Vivo', 'baloa-structure-auditor-seo' ),
			'outline_desc'        => __( 'Inspección jerárquica H1-H6 con navegación directa y detección de saltos.', 'baloa-structure-auditor-seo' ),
			'no_headings'         => __( 'Aún no se han insertado encabezados en este documento.', 'baloa-structure-auditor-seo' ),
			'missing_h1'          => __( 'Falta un encabezado H1 en el contenido.', 'baloa-structure-auditor-seo' ),
			'multiple_h1'         => __( 'Se detectaron múltiples H1. Lo ideal es tener exactamente un H1.', 'baloa-structure-auditor-seo' ),
			'jump_detected'       => __( 'Salto de nivel detectado', 'baloa-structure-auditor-seo' ),
			'empty_heading'       => __( 'Encabezado sin texto', 'baloa-structure-auditor-seo' ),
			'long_heading'        => __( 'Encabezado extenso (>70 car.)', 'baloa-structure-auditor-seo' ),
			'normalize_hierarchy' => __( 'Normalizar niveles de encabezado', 'baloa-structure-auditor-seo' ),
			'hierarchy_ok'        => __( '✓ Jerarquía de encabezados coherente (sin saltos).', 'baloa-structure-auditor-seo' ),
			'locate_heading'      => __( 'Localizar en editor', 'baloa-structure-auditor-seo' ),

			// Pestaña Imágenes & Alt Text
			'media_title'         => __( 'Auditor de Imágenes y Accesibilidad', 'baloa-structure-auditor-seo' ),
			'media_desc'          => __( 'Verificación de textos alternativos (ALT) para optimización SEO y WCAG.', 'baloa-structure-auditor-seo' ),
			'no_images'           => __( 'No se han insertado bloques de imagen en este post.', 'baloa-structure-auditor-seo' ),
			'total_images'        => __( 'Total imágenes', 'baloa-structure-auditor-seo' ),
			'missing_alt_count'   => __( 'Sin texto ALT', 'baloa-structure-auditor-seo' ),
			'alt_placeholder'     => __( 'Escribe el texto alternativo descriptivo...', 'baloa-structure-auditor-seo' ),
			'has_alt'             => __( 'Con ALT', 'baloa-structure-auditor-seo' ),
			'missing_alt'         => __( 'Falta ALT', 'baloa-structure-auditor-seo' ),
			'locate_image'        => __( 'Localizar imagen', 'baloa-structure-auditor-seo' ),

			// Pestaña AEO & Snippets
			'aeo_title'           => __( 'Optimización para Motores de Respuesta (AEO)', 'baloa-structure-auditor-seo' ),
			'aeo_desc'            => __( 'Optimiza respuestas directas para Perplexity, Gemini y AI Overviews.', 'baloa-structure-auditor-seo' ),
			'no_questions'        => __( 'No se encontraron encabezados en formato de pregunta (¿Qué...?, ¿Cómo...?).', 'baloa-structure-auditor-seo' ),
			'question_found'      => __( 'Pregunta detectada', 'baloa-structure-auditor-seo' ),
			'answer_target'       => __( 'Objetivo respuesta: 40-60 palabras.', 'baloa-structure-auditor-seo' ),
			'words_label'         => __( 'palabras', 'baloa-structure-auditor-seo' ),
			'answer_optimal'      => __( '✓ Longitud óptima para fragmento directo (AI Overview).', 'baloa-structure-auditor-seo' ),
			'answer_short'        => __( '⚠️ Respuesta breve (<35 palabras). Añade más contexto conciso.', 'baloa-structure-auditor-seo' ),
			'answer_long'         => __( '⚠️ Respuesta extensa (>70 palabras). Puede no ser elegida como respuesta directa.', 'baloa-structure-auditor-seo' ),
			'no_answer_block'     => __( '⚠️ No hay un bloque de párrafo inmediatamente después de esta pregunta.', 'baloa-structure-auditor-seo' ),
			'insert_faq_section'  => __( 'Insertar Sección FAQ Estructurada', 'baloa-structure-auditor-seo' ),

			// Pestaña Citas & Fuentes
			'sidebar_title'       => __( 'Baloa Citas & Bibliografía', 'baloa-structure-auditor-seo' ),
			'sidebar_desc'        => __( 'Auditoría semántica de afirmaciones y sugerencias de fuentes oficiales primarias.', 'baloa-structure-auditor-seo' ),
			'analyze_btn'         => __( 'Analizar respaldo con IA', 'baloa-structure-auditor-seo' ),
			'analyzing'           => __( 'Analizando afirmaciones...', 'baloa-structure-auditor-seo' ),
			'reanalyze_btn'       => __( 'Reanalizar texto en vivo', 'baloa-structure-auditor-seo' ),
			'no_claims'           => __( 'No se encontraron afirmaciones que requieran respaldo o aún no has analizado el contenido.', 'baloa-structure-auditor-seo' ),
			'backed_badge'        => __( 'Respaldada', 'baloa-structure-auditor-seo' ),
			'unbacked_badge'      => __( 'Sin Fuente Primaria', 'baloa-structure-auditor-seo' ),
			'partial_badge'       => __( 'Fuente Sugerida', 'baloa-structure-auditor-seo' ),
			'source_suggested'    => __( 'Fuente de autoridad sugerida:', 'baloa-structure-auditor-seo' ),
			'suggested_anchor'    => __( 'Texto ancla sugerido:', 'baloa-structure-auditor-seo' ),
			'locate_block'        => __( 'Localizar bloque', 'baloa-structure-auditor-seo' ),
			'copy_citation'       => __( 'Copiar cita con referencia', 'baloa-structure-auditor-seo' ),
			'insert_biblio'       => __( 'Insertar Bibliografía al final', 'baloa-structure-auditor-seo' ),
			'biblio_heading'      => __( 'Referencias y Fuentes Consultadas', 'baloa-structure-auditor-seo' ),
			'biblio_success'      => __( '✓ Bloque de referencias insertado al pie del post.', 'baloa-structure-auditor-seo' ),
			'citation_copied'     => __( '✓ Cita copiada al portapapeles.', 'baloa-structure-auditor-seo' ),
		];
	}
}

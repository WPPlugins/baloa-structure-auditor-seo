<?php
declare(strict_types=1);

namespace BaloaStructureAuditorSEO\Core;

if ( ! defined( 'ABSPATH' ) ) exit;

class SolutionBuilder {

	/**
	 * Build complete HTML solution card for a given check.
	 */
	public static function build( string $check_id, string $module, string $fallback_desc = '', string $html = '' ): string {
		$check_id_original = $check_id;
		$check_id = self::normalize_check_id( $check_id );

		$user_snippet = null;
		if ( ! empty( $html ) && class_exists( '\BaloaStructureAuditorSEO\Core\SnippetExtractor' ) ) {
			$user_snippet = SnippetExtractor::extract( $check_id_original, $html );
		}

		$term = Bookman::get_term( $check_id_original );
		$how_steps = self::get_structured_action_steps( $check_id_original, $module, $term, $fallback_desc );

		if ( $term ) {
			return self::format_solution(
				$term['name'],
				! empty( $fallback_desc ) ? $fallback_desc : $term['short_definition'],
				$term['example_good'] ?? '',
				$user_snippet,
				$term['why_it_matters'] ?? '',
				$how_steps,
				$term['source_name'] ?? '',
				$term['source_url'] ?? '',
				[ 'term_id' => $check_id_original, 'module' => $module ]
			);
		}

		$title = ! empty( $fallback_desc ) ? 'Acción recomendada para ' . self::humanize_check_id( $check_id_original ) : 'Solución para ' . esc_html( $check_id_original );
		$why_default = __( 'Resolver este aspecto técnico optimiza la comprensión semántica del contenido, mejora la experiencia del usuario y refuerza la citabilidad en buscadores e Inteligencia Artificial.', 'baloa-structure-auditor-seo' );

		return self::format_solution(
			$title,
			! empty( $fallback_desc ) ? esc_html( $fallback_desc ) : 'Se requiere atención técnica en este elemento para cumplir con los estándares de indexabilidad.',
			'',
			$user_snippet,
			$why_default,
			$how_steps,
			'Guía de Estándares Web',
			'https://developers.google.com/search/docs',
			[ 'term_id' => $check_id_original, 'module' => $module ]
		);
	}

	/**
	 * Normalizes check ID aliases.
	 */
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

	/**
	 * Converts snake_case check ID to human friendly readable name.
	 */
	public static function humanize_check_id( string $check_id ): string {
		$clean = str_replace( [ '_', '-' ], ' ', $check_id );
		return ucwords( $clean );
	}

	/**
	 * Generates structured 3-phase action steps (Localize -> Implement -> Validate).
	 */
	public static function get_structured_action_steps( string $check_id, string $module, ?array $term = null, string $fallback_desc = '' ): array {
		$id = self::normalize_check_id( $check_id );

		// 1. Check if dedicated steps exist for common checks
		$steps_map = self::get_action_steps_catalog();
		if ( isset( $steps_map[ $id ] ) ) {
			return $steps_map[ $id ];
		}
		if ( isset( $steps_map[ $check_id ] ) ) {
			return $steps_map[ $check_id ];
		}

		// 2. Check if CheckCatalog provides custom steps
		if ( class_exists( '\BaloaStructureAuditorSEO\Core\CheckCatalog' ) ) {
			$presented = CheckCatalog::present( [ 'id' => $check_id, 'severity' => 'warning' ] );
			if ( is_array( $presented ) && ! empty( $presented['how'] ) && count( $presented['how'] ) > 1 ) {
				return $presented['how'];
			}
		}

		// 3. Fallback: Build structured 3-step guidance tailored by module
		$rec = ( $term && ! empty( $term['recommendation'] ) ) ? $term['recommendation'] : $fallback_desc;
		return self::build_module_fallback_steps( $module, $id, $rec );
	}

	/**
	 * Catalog of hand-crafted 3-phase action steps for audit checks.
	 */
	private static function get_action_steps_catalog(): array {
		return [
			'single_h1' => [
				__( 'Paso 1 (Localizar): Abre la entrada o página en el editor de bloques (Gutenberg) o inspecciona la plantilla de tu tema (header.php / single.php).', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Asegura que el título del documento sea el único encabezado <h1>. Convierte cualquier otro H1 dentro del contenido en <h2> o <h3>.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Guarda los cambios y re-escanea la página con Baloa Structure Auditor para comprobar que el conteo de H1 es exactamente 1.', 'baloa-structure-auditor-seo' ),
			],
			'heading_hierarchy' => [
				__( 'Paso 1 (Localizar): Abre el esquema de estructura de bloques en el editor de WordPress (icono de lista en la barra superior).', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Organiza los encabezados de forma secuencial (H1 -> H2 -> H3). No saltes niveles como pasar de H1 a H3 sin un H2 previo.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Revisa el árbol de encabezados en el módulo SEO Estructural y confirma la jerarquía continua.', 'baloa-structure-auditor-seo' ),
			],
			'has_main' => [
				__( 'Paso 1 (Localizar): Abre el archivo de plantilla de tu tema activo (ej. page.php, single.php o index.php).', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Envuelve el bloque central del contenido en una etiqueta <main role="main">...</main>, excluyendo cabecera y pie.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Inspecciona el DOM con Ctrl+U y re-escanea la URL para verificar la presencia de la etiqueta <main>.', 'baloa-structure-auditor-seo' ),
			],
			'has_footer' => [
				__( 'Paso 1 (Localizar): Abre el archivo footer.php de tu tema o el bloque de pie de página de tu constructor de plantillas.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Coloca los enlaces secundarios, avisos legales y copyright dentro de una etiqueta semántica <footer>...</footer>.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea la URL para confirmar que el footer semántico es detectado correctamente.', 'baloa-structure-auditor-seo' ),
			],
			'semantic_tags' => [
				__( 'Paso 1 (Localizar): Identifica divs genéricos con clases estructurales (.sidebar, .post-body, .nav) en tu maquetador o plantilla.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Sustituye los divs contenedores por etiquetas semánticas HTML5: <article> para la publicación, <nav> para menús, <aside> para la barra lateral y <section> para secciones temáticas.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea la URL para verificar que el árbol semántico enriquecido supera la auditoría.', 'baloa-structure-auditor-seo' ),
			],
			'has_paragraphs' => [
				__( 'Paso 1 (Localizar): Revisa el texto de la entrada en el editor para detectar el uso excesivo de saltos de línea (<br><br>) en lugar de párrafos.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Separa cada idea o bloque textual en su propia etiqueta de párrafo <p>...</p>.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Comprueba la legibilidad y estructura tipográfica en el módulo de Contenido.', 'baloa-structure-auditor-seo' ),
			],
			'meta_title' => [
				__( 'Paso 1 (Localizar): Dirígete al panel de configuración SEO de la entrada (Metabox de Baloa SEO o plugin de SEO instalado).', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Escribe un título atractivo de entre 50 y 60 caracteres que inicie con la palabra clave principal e invite al clic.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Observa la barra de caracteres en el editor y re-escanea para comprobar que la longitud está en rango óptimo.', 'baloa-structure-auditor-seo' ),
			],
			'meta_description' => [
				__( 'Paso 1 (Localizar): Abre el metabox de SEO de la página en la barra lateral o al pie del editor de WordPress.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Redacta una descripción comercial de 120 a 160 caracteres que sintetice el valor del contenido con un llamado a la acción persuasivo.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Actualiza la página y re-escanea para confirmar que el medidor de meta descripción pasa a estado correcto (verde).', 'baloa-structure-auditor-seo' ),
			],
			'meta_canonical' => [
				__( 'Paso 1 (Localizar): Revisa la sección Avanzada de SEO de la página o el archivo header.php.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Inserta una etiqueta <link rel="canonical" href="https://tudominio.com/url-limpia/" /> con la URL preferida definitiva.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Inspecciona el código fuente con Ctrl+U y verifica que solo exista una etiqueta canonical apuntando a la URL correcta.', 'baloa-structure-auditor-seo' ),
			],
			'meta_robots' => [
				__( 'Paso 1 (Localizar): Ve a Ajustes -> Lectura en WordPress y comprueba que la casilla "Disuadir a los motores de búsqueda" esté desactivada.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Añade <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1"> en el <head> de tus páginas públicas.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea la URL y comprueba que no existen cabeceras noindex accidentales.', 'baloa-structure-auditor-seo' ),
			],
			'meta_viewport' => [
				__( 'Paso 1 (Localizar): Abre el archivo header.php de tu tema hijo o la sección de cabecera personalizada.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Inserta <meta name="viewport" content="width=device-width, initial-scale=1.0"> dentro del elemento <head>.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea la URL para comprobar que la adaptabilidad móvil está verificada.', 'baloa-structure-auditor-seo' ),
			],
			'images_missing_alt' => [
				__( 'Paso 1 (Localizar): Revisa la lista de imágenes señaladas en el módulo de Imágenes o abre la Biblioteca de Medios de WordPress.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Asigna un "Texto alternativo" (atributo alt) descriptivo y conciso a cada imagen representativa del contenido.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea la URL para comprobar que el 100% de las imágenes cuentan con atributo alt válido.', 'baloa-structure-auditor-seo' ),
			],
			'images_empty_alt' => [
				__( 'Paso 1 (Localizar): Revisa las imágenes con alt="" detectadas en la página.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Si la imagen aporta información, añade su descripción en el campo ALT. Si es puramente decorativa, mantén el atributo vacío.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea para comprobar el estado de accesibilidad y SEO gráfico.', 'baloa-structure-auditor-seo' ),
			],
			'images_missing_lazy_loading' => [
				__( 'Paso 1 (Localizar): Localiza las imágenes del cuerpo inferior en el editor de la entrada.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Asegúrate de que las imágenes tengan loading="lazy" (nativo en WordPress) y no precargues imágenes fuera de pantalla.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Inspecciona el rendimiento de carga y velocidad LCP.', 'baloa-structure-auditor-seo' ),
			],
			'schema_present' => [
				__( 'Paso 1 (Localizar): Abre el Generador de Schema en el Centro de Optimización o tu plugin de datos estructurados.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Inyecta un bloque JSON-LD válido (Article, WebPage, Organization o FAQPage) en la cabecera o pie del documento.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Valida el código con la herramienta oficial Google Rich Results Test (search.google.com/test/rich-results) y re-escanea la URL.', 'baloa-structure-auditor-seo' ),
			],
			'llms_txt_present' => [
				__( 'Paso 1 (Localizar): Crea un archivo de texto plano llamado llms.txt en el directorio raíz de tu servidor web (public_html o raíz del dominio).', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Redacta un mapa en formato Markdown con el nombre de tu proyecto, descripción concisa y enlaces a las páginas y recursos principales.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Visita https://tudominio.com/llms.txt en tu navegador y comprueba que responde con código 200 OK.', 'baloa-structure-auditor-seo' ),
			],
			'twitter_card' => [
				__( 'Paso 1 (Localizar): Accede a los ajustes de Redes Sociales en el editor de la página o en los ajustes globales de Baloa SEO.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Configura las metaetiquetas twitter:card (summary_large_image), twitter:title, twitter:description y sube una imagen recomendada de 1200x630px.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea el módulo Metatags y comprueba la previsualización social interactiva.', 'baloa-structure-auditor-seo' ),
			],
			'og_incomplete' => [
				__( 'Paso 1 (Localizar): Revisa la configuración de Open Graph en la barra lateral de optimización social.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Completa todas las propiedades clave: og:title, og:description, og:image, og:url y og:type (article o website).', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Valida la tarjeta en Facebook Sharing Debugger o re-analiza el módulo de Metatags en el plugin.', 'baloa-structure-auditor-seo' ),
			],
			'cwv_lcp' => [
				__( 'Paso 1 (Localizar): Identifica el elemento LCP (imagen de cabecera Hero o título H1) en el informe de Core Web Vitals.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Añade una directiva de precarga en <head>: <link rel="preload" href="/imagen-hero.webp" as="image" fetchpriority="high"> y reduce el peso de la imagen.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Vuelve a medir la puntuación LCP con la API de PageSpeed (meta: menos de 2.5 segundos).', 'baloa-structure-auditor-seo' ),
			],
			'aeo_snippet_length' => [
				__( 'Paso 1 (Localizar): Ubica el primer párrafo o sección introductoria tras el encabezado principal H1 en tu entrada.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 2 (Implementar): Inserta una respuesta directa (bloque TL;DR) de entre 40 y 60 palabras que responda con precisión matemática la pregunta clave del usuario.', 'baloa-structure-auditor-seo' ),
				__( 'Paso 3 (Validar): Re-escanea el módulo Citabilidad & AEO para confirmar que el fragmento optimizado califica para respuestas destacadas de IA.', 'baloa-structure-auditor-seo' ),
			],
		];
	}

	/**
	 * Build dynamic fallback steps based on module.
	 */
	private static function build_module_fallback_steps( string $module, string $check_id, string $recommendation = '' ): array {
		$clean_rec = $recommendation ?: __( 'Aplica las directrices técnicas recomendadas para este elemento.', 'baloa-structure-auditor-seo' );

		switch ( $module ) {
			case 'html':
				return [
					__( 'Paso 1 (Localizar): Abre la plantilla de tu tema de WordPress o el editor de bloques Gutenberg de la página.', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Inspecciona el árbol DOM resultante y re-escanea la URL con Baloa Structure Auditor.', 'baloa-structure-auditor-seo' ),
				];
			case 'metatags':
				return [
					__( 'Paso 1 (Localizar): Abre el metabox de SEO o configuración de cabecera de la entrada en WordPress.', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Comprueba la previsualización en la vista previa del snippet y re-escanea la página.', 'baloa-structure-auditor-seo' ),
				];
			case 'schema':
				return [
					__( 'Paso 1 (Localizar): Accede al Generador de Schema en el Centro de Optimización o a tu archivo header.php.', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Valida el bloque JSON-LD con Google Rich Results Test y re-escanea.', 'baloa-structure-auditor-seo' ),
				];
			case 'images':
				return [
					__( 'Paso 1 (Localizar): Abre la Biblioteca de Medios o selecciona las imágenes de la entrada en el editor.', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Re-escanea el módulo de Imágenes para confirmar que todas superan la auditoría.', 'baloa-structure-auditor-seo' ),
				];
			case 'links':
				return [
					__( 'Paso 1 (Localizar): Revisa los enlaces de la página en el editor visual de WordPress.', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Verifica la respuesta HTTP de los enlaces y re-escanea la URL.', 'baloa-structure-auditor-seo' ),
				];
			case 'aeo':
			case 'llms':
				return [
					__( 'Paso 1 (Localizar): Revisa la estructura de respuesta rápida y archivos de visibilidad IA (/llms.txt o cabeceras).', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Re-escanea el módulo de Visibilidad IA y comprueba la claridad semántica para LLMs.', 'baloa-structure-auditor-seo' ),
				];
			default:
				return [
					__( 'Paso 1 (Localizar): Accede al panel de administración de WordPress o archivo de plantilla correspondiente.', 'baloa-structure-auditor-seo' ),
					/* translators: %s: recommendation text */
					sprintf( __( 'Paso 2 (Implementar): %s', 'baloa-structure-auditor-seo' ), $clean_rec ),
					__( 'Paso 3 (Validar): Guarda los cambios y ejecuta un nuevo análisis para confirmar la resolución.', 'baloa-structure-auditor-seo' ),
				];
		}
	}

	/**
	 * Formats a solution block into structured HTML.
	 */
	public static function format_solution(
		string $title,
		string $desc,
		string $example,
		?string $user_snippet = null,
		?string $why = null,
		array $how_steps = [],
		string $source_name = '',
		string $source_url = '',
		array $extra_meta = []
	): string {
		$html  = '<div class="baloa-solution-card">';
		
		// Header title and description
		$html .= '<div class="baloa-solution-header">';
		$html .= '<h4 class="baloa-solution-title">' . esc_html( $title ) . '</h4>';
		$html .= '<p class="baloa-solution-desc">' . esc_html( $desc ) . '</p>';
		$html .= '</div>';

		// Strategic Impact / Why it matters
		if ( $why !== null && $why !== '' ) {
			$html .= '<div class="baloa-solution-section baloa-solution-why">';
			$html .= '<div class="baloa-solution-section-title">';
			$html .= '<span class="baloa-sol-icon">💡</span> <strong>' . esc_html__( 'Por qué es importante (Impacto)', 'baloa-structure-auditor-seo' ) . '</strong>';
			$html .= '</div>';
			$html .= '<p class="baloa-solution-why-text">' . esc_html( $why ) . '</p>';
			$html .= '</div>';
		}

		// Step-by-Step Action Roadmap
		if ( ! empty( $how_steps ) ) {
			$html .= '<div class="baloa-solution-section baloa-solution-how">';
			$html .= '<div class="baloa-solution-section-title">';
			$html .= '<span class="baloa-sol-icon">🛠️</span> <strong>' . esc_html__( 'Plan de Acción y Pasos de Solución', 'baloa-structure-auditor-seo' ) . '</strong>';
			$html .= '</div>';
			$html .= '<div class="baloa-solution-steps-list">';
			
			$step_idx = 1;
			foreach ( $how_steps as $step ) {
				$html .= '<div class="baloa-action-step-item">';
				$html .= '<span class="baloa-step-badge">' . $step_idx . '</span>';
				$html .= '<div class="baloa-step-content">' . esc_html( $step ) . '</div>';
				$html .= '</div>';
				$step_idx++;
			}
			$html .= '</div>';
			$html .= '</div>';
		}

		// Detected snippet in current page
		if ( $user_snippet !== null && $user_snippet !== '' ) {
			$html .= '<div class="baloa-solution-section baloa-solution-detected">';
			$html .= '<div class="baloa-solution-section-title">';
			$html .= '<span class="baloa-sol-icon">⚠️</span> <strong>' . esc_html__( 'Código o contenido detectado en tu página', 'baloa-structure-auditor-seo' ) . '</strong>';
			$html .= '</div>';
			$html .= '<div class="baloa-code-block-wrap">';
			$html .= '<pre class="baloa-solution-code"><code>' . esc_html( $user_snippet ) . '</code></pre>';
			$html .= '</div>';
			$html .= '</div>';
		}

		// Suggested Code Implementation
		if ( $example !== '' ) {
			$html .= '<div class="baloa-solution-section baloa-solution-example">';
			$html .= '<div class="baloa-solution-section-title">';
			$html .= '<span class="baloa-sol-icon">✨</span> <strong>' . esc_html__( 'Código o Configuración Sugerida', 'baloa-structure-auditor-seo' ) . '</strong>';
			$html .= '</div>';
			$html .= '<div class="baloa-code-block-wrap">';
			$html .= '<pre class="baloa-solution-code"><code>' . esc_html( $example ) . '</code></pre>';
			$html .= '</div>';
			$html .= '</div>';
		}

		// Official Source / Reference
		if ( $source_url !== '' ) {
			$label = $source_name !== '' ? $source_name : __( 'Documentación oficial', 'baloa-structure-auditor-seo' );
			$html .= '<div class="baloa-solution-footer">';
			$html .= '<span class="baloa-footer-lbl">' . esc_html__( 'Referencia técnica:', 'baloa-structure-auditor-seo' ) . '</span> ';
			$html .= '<a href="' . esc_url( $source_url ) . '" target="_blank" rel="noopener noreferrer" class="baloa-solution-source-link">';
			$html .= esc_html( $label ) . ' ↗';
			$html .= '</a>';
			$html .= '</div>';
		}

		$html .= '</div>';
		return $html;
	}
}


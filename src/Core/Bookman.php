<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Core\Bookman
 *
 * Centralized Glossary and Encyclopedic Dictionary for SEO/GEO/AEO parameters.
 * Provides easy-to-understand definitions, official references, and Good vs Bad examples.
 * Exposes hooks for dynamic extensibility.
 *
 * @package SEO_Structure_Inspector
 * @since   1.0.0
 */

namespace BaloaStructureAuditorSEO\Core;

if ( ! defined( 'ABSPATH' ) ) exit;

class Bookman {

    /**
     * Master array of all terms tested by the plugin.
     */
    private static ?array $terms = null;

    /**
     * Get the list of all categories with their icons and display names.
     */
    public static function get_categories(): array {
        return [
            'html'        => [ 'name' => __( 'Estructura HTML', 'baloa-structure-auditor-seo' ), 'icon' => 'wrench', 'desc' => __( 'Jerarquía de encabezados, semántica y DOM.', 'baloa-structure-auditor-seo' ) ],
            'metatags'    => [ 'name' => __( 'Meta Tags & Social', 'baloa-structure-auditor-seo' ), 'icon' => 'tag', 'desc' => __( 'Titles, descripciones y tarjetas de redes sociales.', 'baloa-structure-auditor-seo' ) ],
            'links'       => [ 'name' => __( 'Enlaces', 'baloa-structure-auditor-seo' ), 'icon' => 'anchor', 'desc' => __( 'Conectividad interna, enlaces salientes y rotos.', 'baloa-structure-auditor-seo' ) ],
            'images'      => [ 'name' => __( 'Imágenes', 'baloa-structure-auditor-seo' ), 'icon' => 'image', 'desc' => __( 'Accesibilidad ALT, formatos modernos y estabilidad.', 'baloa-structure-auditor-seo' ) ],
            'schema'      => [ 'name' => __( 'Schema & Entidades', 'baloa-structure-auditor-seo' ), 'icon' => 'link', 'desc' => __( 'Marcado JSON-LD, tipos y grafo semántico.', 'baloa-structure-auditor-seo' ) ],
            'readability' => [ 'name' => __( 'Legibilidad & UX', 'baloa-structure-auditor-seo' ), 'icon' => 'book-open', 'desc' => __( 'Claridad textual, longitud de frases y comprensión.', 'baloa-structure-auditor-seo' ) ],
            'aeo'         => [ 'name' => __( 'Citabilidad & AEO', 'baloa-structure-auditor-seo' ), 'icon' => 'file-text', 'desc' => __( 'Capacidad de respuesta para motores de IA y voz.', 'baloa-structure-auditor-seo' ) ],
            'llms'        => [ 'name' => __( 'Visibilidad IA', 'baloa-structure-auditor-seo' ), 'icon' => 'globe', 'desc' => __( 'Protocolos llms.txt, robots de IA y presencia GEO.', 'baloa-structure-auditor-seo' ) ],
            'eeat'        => [ 'name' => __( 'Confianza & E-E-A-T', 'baloa-structure-auditor-seo' ), 'icon' => 'shield-check', 'desc' => __( 'Autoría, transparencia y credibilidad editorial.', 'baloa-structure-auditor-seo' ) ],
            'cwv'         => [ 'name' => __( 'Rendimiento & CWV', 'baloa-structure-auditor-seo' ), 'icon' => 'zap', 'desc' => __( 'Core Web Vitals (LCP, CLS, INP) y velocidad de carga.', 'baloa-structure-auditor-seo' ) ],
            'keyword'     => [ 'name' => __( 'Palabra Clave', 'baloa-structure-auditor-seo' ), 'icon' => 'key', 'desc' => __( 'Presencia, densidad y prominencia de la palabra clave objetivo en el contenido.', 'baloa-structure-auditor-seo' ) ],
        ];
    }

    /**
     * Alias for get_terms() to retrieve all terms.
     *
     * @return array
     */
    public static function all(): array {
        return self::get_terms();
    }

    /**
     * Initialize and return all glossary terms.
     * Integrates standard WordPress filter 'baloa_structure_auditor_seo_bookman_terms' for full extensibility.
     */
    public static function get_terms(): array {
        if ( self::$terms !== null ) {
            return self::$terms;
        }

        $raw_terms = [
            // ==========================================
            // 1. SEO ESTRUCTURAL (html)
            // ==========================================
            'single_body' => [
                'name' => __( 'Cuerpo único de HTML (<body>)', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Verifica que el documento contenga exactamente una etiqueta <body>.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La etiqueta <body> contiene todo el contenido visible de un sitio web. La especificación HTML dictamina que debe haber un solo elemento <body> en todo el documento para que los navegadores y rastreadores web interpreten correctamente el DOM (Document Object Model).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C HTML Specification',
                'source_url' => 'https://www.w3.org/TR/html52/sections.html#the-body-element',
                'why_it_matters' => __( 'Tener múltiples cuerpos o etiquetas <body> rotas confunde a los motores de búsqueda (como Googlebot) y a los bots de IA (como GPTBot), lo cual puede romper el renderizado móvil, diluir el SEO técnico y causar fallos imprevistos en la velocidad de indexación.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<!DOCTYPE html>\n<html>\n  <head><title>Título</title></head>\n  <body>\n    <main>Contenido principal</main>\n  </body>\n</html>",
                'example_bad' => "<body>\n  <header>Cabecera</header>\n</body>\n<body>\n  <main>Contenido duplicado</main>\n</body>",
                'recommendation' => __( 'Asegúrate de que tus plantillas PHP del tema (header.php y footer.php) solo abran y cierren un elemento <body> global.', 'baloa-structure-auditor-seo' )
            ],
            'single_h1' => [
                'name' => __( 'Encabezado principal único (<h1>)', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Garantiza la presencia de un único H1 representativo en la página.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El H1 es el título semántico supremo de una página web. Sirve para declarar de forma explícita a humanos y rastreadores de qué trata la página. Debe haber exactamente uno por página para evitar la dilución del foco temático.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central',
                'source_url' => 'https://developers.google.com/search/docs/appearance/structured-data/article#technical-guidelines',
                'why_it_matters' => __( 'Carecer de H1 deja al sitio sin un título claro para las búsquedas. Por el contrario, usar múltiples H1 diluye las señales semánticas principales y confunde a los resumidores automáticos de inteligencia artificial, reduciendo las posibilidades de ser citado.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h1>Guía Definitiva de SEO para Principiantes</h1>",
                'example_bad' => "<h1>Inicio</h1>\n<h1>¡Oferta especial!</h1>\n<h1>Nuestra Empresa</h1>",
                'recommendation' => __( 'Usa el H1 exclusivamente para el título del artículo o página. Convierte cualquier otro H1 secundario en etiquetas H2 o H3.', 'baloa-structure-auditor-seo' )
            ],
            'heading_hierarchy' => [
                'name' => __( 'Jerarquía de encabezados', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Verifica la correcta presencia y profundidad lógica de los encabezados (H2 antes de H3).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El marcado semántico de encabezados (H1 -> H2 -> H3 -> H4) forma un esquema o índice jerárquico. La regla principal es no romper la jerarquía colocando niveles secundarios antes de que existan niveles principales (por ejemplo, tener un H3 sin un H2 precedente).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Web Accessibility Initiative (WAI)',
                'source_url' => 'https://www.w3.org/WAI/tutorials/page-structure/headings/',
                'why_it_matters' => __( 'Una jerarquía impecable facilita enormemente la lectura a usuarios que usan lectores de pantalla. Del mismo modo, ayuda a los algoritmos y LLMs a indexar secciones lógicas del texto, potenciando las respuestas generativas destacadas (GEO).', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h1>Recetas Saludables</h1>\n  <h2>Recetas de Ensaladas</h2>\n    <h3>Ensalada César</h3>\n  <h2>Recetas de Sopas</h2>",
                'example_bad' => "<h1>Recetas Saludables</h1>\n    <h3>Ensalada César</h3>\n  <h2>Recetas de Ensaladas</h2>",
                'recommendation' => __( 'Organiza los encabezados como el índice de un libro. No saltes de H1 directamente a H3 sin pasar por H2.', 'baloa-structure-auditor-seo' )
            ],
            'heading_order' => [
                'name' => __( 'Orden jerárquico consecutivo', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Asegura que no se salten niveles de encabezados (ej. H2 directamente a H4).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Complementario a la jerarquía de encabezados, el orden semántico prohíbe saltar niveles. Pasar de un H2 a un H4 sin pasar por un H3 crea una laguna estructural que rompe la navegación lógica del lector.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Accessibility Guidelines (WCAG)',
                'source_url' => 'https://www.w3.org/TR/WCAG21/#section-headings',
                'why_it_matters' => __( 'Los motores de búsqueda y las IAs de lectura rápida usan estos niveles para fragmentar el texto en "Knowledge Graphs". Si se saltan niveles, el algoritmo podría asociar erróneamente un subtítulo de menor nivel a un contexto equivocado.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h2>Sección de Finanzas</h2>\n<h3>Consejos de Ahorro</h3>\n<h4>Ahorrar en el Hogar</h4>",
                'example_bad' => "<h2>Sección de Finanzas</h2>\n<h4>Ahorrar en el Hogar</h4>",
                'recommendation' => __( 'Revisa la estructura de encabezados en el editor visual de WordPress y asegúrate de que todos sigan una secuencia numérica estricta.', 'baloa-structure-auditor-seo' )
            ],
            'has_footer' => [
                'name' => __( 'Pie de página semántico (<footer>)', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Comprueba la existencia de la etiqueta <footer> para delimitar la sección baja.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El elemento semántico HTML5 <footer> define el pie de página de un documento o sección. Tradicionalmente incluye información de autoría, derechos de autor, enlaces de contacto y navegación accesoria.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C HTML Sectioning Elements',
                'source_url' => 'https://www.w3.org/TR/html52/sections.html#the-footer-element',
                'why_it_matters' => __( 'El uso de etiquetas semánticas universales ayuda a que los bots sepan exactamente dónde termina el contenido de valor (main) y dónde empieza la información corporativa repetitiva (footer), evitando penalizaciones por texto duplicado.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<footer class=\"site-footer\">\n  <p>&copy; 2026 Mi Sitio Web. Todos los derechos reservados.</p>\n</footer>",
                'example_bad' => "<div class=\"footer-container-box\">\n  <p>&copy; 2026 Mi Sitio Web.</p>\n</div>",
                'recommendation' => __( 'Si tu tema web usa divs genéricos en el footer, edita el archivo footer.php de tu tema para envolver este contenido con la etiqueta semántica <footer>.', 'baloa-structure-auditor-seo' )
            ],
            'has_main' => [
                'name' => __( 'Área de contenido principal (<main>)', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Busca que exista una etiqueta <main> para delimitar el núcleo del post.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La etiqueta <main> encierra el contenido de valor único de la página. Excluye barras laterales, menús globales y pies de página. Debe ser único dentro del documento.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C HTML5 Specification',
                'source_url' => 'https://www.w3.org/TR/html52/grouping-content.html#the-main-element',
                'why_it_matters' => __( 'Los crawlers de inteligencia artificial (LLMs) y los lectores de pantalla leen con prioridad lo que hay dentro de la etiqueta <main>. Si no existe, tienen que adivinar dónde empieza el contenido real, lo cual puede diluir el score del post.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<main id=\"main-content\">\n  <h1>Mi Post del Blog</h1>\n  <p>Contenido valioso...</p>\n</main>",
                'example_bad' => "<div class=\"wrapper\">\n  <div class=\"content-area\">\n    <p>Texto sin envoltorio semántico principal...</p>\n  </div>\n</div>",
                'recommendation' => __( 'Envuelve el contenedor central de tu plantilla de artículos (single.php) o páginas (page.php) con la etiqueta semántica <main>.', 'baloa-structure-auditor-seo' )
            ],
            'semantic_tags' => [
                'name' => __( 'Etiquetado semántico secundario', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Detecta el uso de secciones semánticas adicionales como <section> y <article>.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las etiquetas <article> (contenido independiente) y <section> (agrupación temática) de HTML5 organizan el texto en componentes autónomos de información estructurada.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'MDN Web Docs HTML Semantics',
                'source_url' => 'https://developer.mozilla.org/es/docs/Glossary/Semantics',
                'why_it_matters' => __( 'El uso sistemático de <section> e <article> rompe la "sopa de divs" e indica explícitamente a los buscadores y modelos RAG cómo dividir el documento para extraer fragmentos informativos óptimos.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<article class=\"post-entry\">\n  <section class=\"intro\">Introducción...</section>\n  <section class=\"body\">Desarrollo...</section>\n</article>",
                'example_bad' => "<div class=\"post-entry\">\n  <div class=\"intro\">Introducción...</div>\n  <div class=\"body\">Desarrollo...</div>\n</div>",
                'recommendation' => __( 'Estructura las partes lógicas de tus entradas utilizando bloques semánticos y de contenido, evitando maquetar tu tema exclusivamente con divs.', 'baloa-structure-auditor-seo' )
            ],
            'has_paragraphs' => [
                'name' => __( 'Párrafos estructurados (<p>)', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Asegura que el texto plano esté correctamente etiquetado en bloques <p>.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El elemento <p> representa un párrafo de texto. El contenido de texto nunca debe servirse suelto en el DOM ni separado por múltiples etiquetas <br> consecutivas sin un contenedor lógico de párrafo.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C HTML Paragraphs',
                'source_url' => 'https://www.w3.org/TR/html52/grouping-content.html#the-p-element',
                'why_it_matters' => __( 'Los algoritmos de accesibilidad y los parseadores de lenguaje natural (NLP/LLM) dividen el texto por elementos de párrafo (<p>). Los saltos de línea sueltos impiden la correcta segmentación de la lectura.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<p>Este es el primer párrafo de contenido.</p>\n<p>Este es un segundo bloque de texto separado.</p>",
                'example_bad' => "Este es el primer párrafo.<br><br>Este es el segundo bloque en el mismo div.",
                'recommendation' => __( 'Evita pulsar Shift+Enter repetidamente para simular párrafos en tu editor; usa bloques de párrafo reales que generen etiquetas <p> limpias.', 'baloa-structure-auditor-seo' )
            ],
            'article_in_section' => [
                'name' => __( 'Agrupación semántica anidada', 'baloa-structure-auditor-seo' ),
                'category' => 'html',
                'short_definition' => __( 'Busca que los artículos posean divisiones internas o relaciones <article>/<section>.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Establece una relación semántica lógica anidada donde las subsecciones internas del post o listados anidados se estructuran de forma complementaria utilizando tags específicos.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'HTML5 Sectioning Specification',
                'source_url' => 'https://www.w3.org/TR/html52/sections.html#the-section-element',
                'why_it_matters' => __( 'Aporta legibilidad de jerarquía estructural fina a las IAs cuando procesan páginas muy densas de datos.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<section class=\"blog-list\">\n  <article class=\"card\">Post 1</article>\n  <article class=\"card\">Post 2</article>\n</section>",
                'example_bad' => "<div class=\"blog-list\">\n  <div class=\"card\">Post 1</div>\n  <div class=\"card\">Post 2</div>\n</div>",
                'recommendation' => __( 'En tus listados de blog, usa <section> para englobar el feed de entradas y <article> para la tarjeta individual de cada post.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 2. GEO / LLMS (llms)
            // ==========================================
            'llms_txt_present' => [
                'name' => __( 'Presencia de archivo llms.txt', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Detecta si existe el archivo estándar llms.txt en el directorio raíz.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El archivo llms.txt es una especificación emergente diseñada para proveer información estructurada y concisa en formato Markdown a los modelos de lenguaje (LLM). Ayuda a que las IAs entiendan rápidamente el propósito general de un sitio sin rastrear gigabytes de HTML.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'Los buscadores de respuestas de inteligencia artificial (GEO) priorizan los sitios que les facilitan la información limpia. Disponer de un archivo llms.txt de calidad garantiza que las IAs te citen de forma precisa en sus chats conversacionales.', 'baloa-structure-auditor-seo' ),
                'example_good' => "# Título del Sitio\n\n> Breve descripción útil para prompts...\n\n## Secciones clave\n- [Inicio](https://example.com/)",
                'example_bad' => "[Archivo vacío o redirigido a una página 404 de WordPress]",
                'recommendation' => __( 'Usa el auto-fix de este plugin para generar una plantilla estructurada y guardarla para que se sirva en tu-dominio.com/llms.txt.', 'baloa-structure-auditor-seo' )
            ],
            'llms_full_txt_present' => [
                'name' => __( 'Presencia de archivo llms-full.txt', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Busca que exista el archivo de contenido extendido llms-full.txt.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Complementario al llms.txt, el llms-full.txt ofrece una recopilación completa en texto limpio de todo el contenido de valor del sitio web. Sirve para procesos de entrenamiento de agentes de IA o para búsquedas contextuales en profundidad.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org Standard',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'Alimentar a los agentes de IA con el texto plano completo previene alucinaciones cuando responden sobre tu marca o servicios especializados.', 'baloa-structure-auditor-seo' ),
                'example_good' => "# Contenido Completo del Sitio\n\nEste archivo recopila toda la documentación...",
                'example_bad' => "[Sin archivo configurado o con error de redirección]",
                'recommendation' => __( 'Define y redacta la información complementaria de tu sitio en el cuadro de auto-fix para generar tu archivo llms-full.txt.', 'baloa-structure-auditor-seo' )
            ],
            'robots_txt_present' => [
                'name' => __( 'Presencia del archivo robots.txt', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Comprueba que exista un archivo robots.txt accesible.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El robots.txt es un protocolo de exclusión voluntario que le dice a los motores de búsqueda y bots qué páginas del sitio tienen permitido rastrear y cuáles no.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Robots.txt',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/robots/intro',
                'why_it_matters' => __( 'Sin un robots.txt adecuado, los motores de búsqueda pueden indexar carpetas del sistema (como wp-admin) o sobrecargar el servidor web con solicitudes de rastreo inútiles.', 'baloa-structure-auditor-seo' ),
                'example_good' => "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nSitemap: https://example.com/sitemap_index.xml",
                'example_bad' => "User-agent: *\nDisallow: /",
                'recommendation' => __( 'Asegúrate de que robots.txt exista en la raíz de tu dominio y contenga la ruta correcta al Sitemap de tu sitio.', 'baloa-structure-auditor-seo' )
            ],
            'crawler_allowed_gptbot' => [
                'name' => __( 'Acceso permitido a GPTBot', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Comprueba si la directiva robots.txt permite o bloquea al rastreador de OpenAI (ChatGPT).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'GPTBot es el rastreador oficial de OpenAI para recabar información de la web para entrenar y mejorar modelos como ChatGPT y responder consultas en tiempo real.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'OpenAI Developer Documentation',
                'source_url' => 'https://platform.openai.com/docs/gptbot',
                'why_it_matters' => __( 'Si bloqueas a GPTBot en robots.txt, ChatGPT no conocerá tu negocio, marca o artículos y nunca aparecerás en sus respuestas o recomendaciones recomendadas.', 'baloa-structure-auditor-seo' ),
                'example_good' => "User-agent: GPTBot\nAllow: /",
                'example_bad' => "User-agent: GPTBot\nDisallow: /",
                'recommendation' => __( 'Revisa tu robots.txt y asegúrate de no tener una directiva Disallow para GPTBot.', 'baloa-structure-auditor-seo' )
            ],
            'crawler_allowed_claudebot' => [
                'name' => __( 'Acceso permitido a ClaudeBot', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Comprueba el acceso permitido al rastreador de Anthropic (Claude).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'ClaudeBot es el rastreador de Anthropic diseñado para recopilar información de la web para alimentar a la inteligencia artificial Claude y responder consultas de usuarios.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Anthropic Support Guidelines',
                'source_url' => 'https://support.anthropic.com/en/articles/888888-claudebot',
                'why_it_matters' => __( 'Permitir a ClaudeBot rastrear tu sitio web te posiciona como fuente de autoridad en la plataforma de IA de Claude, la cual posee una enorme masa crítica corporativa.', 'baloa-structure-auditor-seo' ),
                'example_good' => "User-agent: ClaudeBot\nAllow: /",
                'example_bad' => "User-agent: ClaudeBot\nDisallow: /",
                'recommendation' => __( 'Evita la directiva Disallow en robots.txt para ClaudeBot si deseas que los usuarios de Claude descubran tu contenido.', 'baloa-structure-auditor-seo' )
            ],
            'crawler_allowed_google_extended' => [
                'name' => __( 'Acceso permitido a Google-Extended', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Comprueba si se permite a Google usar tu contenido para alimentar Gemini.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Google-Extended es el token que utilizan los creadores web para controlar si Google puede usar el contenido de sus sitios para entrenar modelos Gemini y APIs de IA generativa relacionadas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Google-Extended',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/google-extended',
                'why_it_matters' => __( 'Si se bloquea Google-Extended, impides que Gemini use tus datos para sus resúmenes rápidos interactivos (AI Overviews), lo que reduce drásticamente el tráfico informacional moderno.', 'baloa-structure-auditor-seo' ),
                'example_good' => "User-agent: Google-Extended\nAllow: /",
                'example_bad' => "User-agent: Google-Extended\nDisallow: /",
                'recommendation' => __( 'Permite el acceso a Google-Extended para que tu web siga participando en los resúmenes inteligentes de Google.', 'baloa-structure-auditor-seo' )
            ],
            'geo_meta_position' => [
                'name' => __( 'Posición geográfica (geo.position)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica la existencia y validez de la etiqueta meta geo.position.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La etiqueta meta geo.position define las coordenadas geográficas precisas (latitud y longitud) del sitio web o del negocio físico que representa. Esto ayuda a los indexadores y mapas a geolocalizar la entidad.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Geotagging Guidelines',
                'source_url' => 'https://www.w3.org/2003/01/geo/',
                'why_it_matters' => __( 'Permite a los motores de búsqueda locales y de respuestas con IA situar con total exactitud las coordenadas físicas del negocio, potenciando su visibilidad en búsquedas locales (búsquedas del tipo "cerca de mí") y mapas.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<meta name="geo.position" content="40.416775;-3.70379">',
                'example_bad' => '<meta name="geo.position" content="latitud, longitud">',
                'recommendation' => __( 'Agrega una etiqueta meta geo.position válida en la cabecera de tu página con formato de punto decimal separado por punto y coma (latitud;longitud).', 'baloa-structure-auditor-seo' )
            ],
            'geo_meta_region' => [
                'name' => __( 'Región geográfica (geo.region)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica la presencia de la etiqueta meta geo.region en el documento.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La etiqueta meta geo.region especifica la subdivisión política o territorial (código de país y región o provincia) en la que se encuentra el negocio o sitio web (por ejemplo, "ES-M" para Madrid, España).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'ISO 3166-2 standard',
                'source_url' => 'https://www.iso.org/obp/ui/#search',
                'why_it_matters' => __( 'Informa explícitamente el alcance regional del negocio, permitiendo a los algoritmos de respuestas contextuales de IA y buscadores limitar o potenciar los resultados en áreas específicas.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<meta name="geo.region" content="ES-M">',
                'example_bad' => __( '[Sin la etiqueta meta geo.region en el HTML]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade la etiqueta <meta name="geo.region" content="código-país-región"> en el <head> de tu web para consolidar la geolocalización regional.', 'baloa-structure-auditor-seo' )
            ],
            'geo_local_schema' => [
                'name' => __( 'Schema de Negocio Local (LocalBusiness)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Comprueba la existencia de datos estructurados LocalBusiness o similares en el sitio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El marcado estructurado Schema.org de tipo LocalBusiness (u organizaciones específicas) proporciona metadatos clave sobre un negocio físico, como su dirección, teléfono, horario y coordenadas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Schema.org LocalBusiness Type',
                'source_url' => 'https://schema.org/LocalBusiness',
                'why_it_matters' => __( 'Es el factor definitivo de SEO local y GEO. Las IAs conversacionales (como ChatGPT, Gemini o Claude) extraen los datos estructurados LocalBusiness para dar respuestas de contacto instantáneas e inequívocas.', 'baloa-structure-auditor-seo' ),
                'example_good' => "{\n  \"@context\": \"https://schema.org\",\n  \"@type\": \"LocalBusiness\",\n  \"name\": \"Mi Negocio\",\n  \"telephone\": \"+34 912 345 678\",\n  \"address\": {\n    \"@type\": \"PostalAddress\",\n    \"streetAddress\": \"Gran Via 12\"\n  }\n}",
                'example_bad' => __( '[No se detecta ningún bloque JSON-LD con marcado de tipo LocalBusiness]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Genera e inserta datos estructurados LocalBusiness incluyendo de manera precisa Nombre, Dirección y Teléfono.', 'baloa-structure-auditor-seo' )
            ],
            'geo_nap_consistency' => [
                'name' => __( 'Consistencia de datos NAP (Name, Address, Phone)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica la consistencia entre los datos del Schema y la información visible en el sitio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El principio NAP (Nombre, Dirección, Teléfono) requiere que estos tres identificadores comerciales fundamentales coincidan exactamente entre el Schema (JSON-LD) y el contenido web visible impreso en el cuerpo HTML de la página.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Local SEO Guide',
                'source_url' => 'https://developers.google.com/search/docs/appearance/structured-data/local-business',
                'why_it_matters' => __( 'Las discrepancias entre los datos JSON y el texto visible (por ejemplo, tener un teléfono diferente o desactualizado) confunden a los rastreadores y dañan la confianza algorítmica, pudiendo penalizar la clasificación local.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[El teléfono y el nombre coinciden en el Schema y en el HTML visible]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[El Schema declara un teléfono pero en la página visible no aparece o tiene un formato o número diferente]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Asegúrate de que la información NAP del Schema de Negocio Local aparezca idéntica y visible en el cuerpo HTML del sitio.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 3. AEO / CONTENIDO (aeo)
            // ==========================================
            'aeo_question_headings' => [
                'name' => __( 'Headings en formato pregunta', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Detecta encabezados redactados como preguntas directas para resolver dudas de búsqueda.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los encabezados que inician o terminan en signo de interrogación estructuran el texto para responder consultas exactas. Reflejan fielmente el lenguaje natural con el que buscan las personas en Google y asistentes de voz.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central',
                'source_url' => 'https://developers.google.com/search/docs/appearance/featured-snippets',
                'why_it_matters' => __( 'Esta técnica es el método más rápido y efectivo para capturar Featured Snippets (fragmentos destacados) de Google y aparecer en los resúmenes conversacionales de las IAs, las cuales buscan emparejar preguntas del usuario con respuestas explícitas.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h2>¿Qué es el SEO técnico y cómo optimizarlo?</h2>",
                'example_bad' => "<h2>Definición y Optimización del SEO de un sitio web en 2026</h2>",
                'recommendation' => __( 'Añade preguntas claras e interesantes al inicio de tus principales secciones (H2 y H3).', 'baloa-structure-auditor-seo' )
            ],
            'aeo_faq_schema' => [
                'name' => __( 'Schema FAQPage o QAPage', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Detecta si hay datos estructurados JSON-LD que definan preguntas frecuentes.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El Schema `FAQPage` indica formalmente a nivel de código que una página contiene una lista de preguntas frecuentes con sus respectivas respuestas concisas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Schema.org FAQPage Type',
                'source_url' => 'https://schema.org/FAQPage',
                'why_it_matters' => __( 'Las páginas con Schema FAQPage son elegibles para mostrar resultados enriquecidos con acordeones directamente en las SERPs de Google, lo que incrementa sustancialmente el porcentaje de clics (CTR). También ayuda a los LLMs a descargar pares de datos perfectos.', 'baloa-structure-auditor-seo' ),
                'example_good' => "{\n  \"@context\": \"https://schema.org\",\n  \"@type\": \"FAQPage\",\n  \"mainEntity\": [{\n    \"@type\": \"Question\",\n    \"name\": \"¿...\",\n    \"acceptedAnswer\": {\n      \"@type\": \"Answer\",\n      \"text\": \"...\"\n    }\n  }]\n}",
                'example_bad' => "[Sin Schema estructurado FAQPage en el código de la página]",
                'recommendation' => __( 'Si tienes secciones de preguntas en tu contenido, implementa el marcado FAQPage manualmente o configura la página de FAQs desde los Ajustes del plugin.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_qa_pairs' => [
                'name' => __( 'Pares de Pregunta y Respuesta en DOM', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Verifica que a una pregunta (heading) le siga inmediatamente su respuesta (párrafo).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Audita que el DOM tenga una estructura directa: un encabezado de pregunta (H2 o H3) seguido de manera contigua por un párrafo descriptivo corto (<p>) que funcione como respuesta concisa y resolutiva.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Search Engine Journal AEO Studies',
                'source_url' => 'https://www.searchenginejournal.com/answer-engine-optimization/',
                'why_it_matters' => __( 'Los algoritmos de extracción rápida analizan el DOM buscando este patrón exacto para recortar párrafos e insertarlos como respuestas rápidas (featured snippets) sin necesidad de leer todo el post.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h2>¿Cuánto dura la batería?</h2>\n<p>La batería del dispositivo dura aproximadamente 12 horas con uso moderado.</p>",
                'example_bad' => "<h2>¿Cuánto dura la batería?</h2>\n<div class=\"publicidad\">...</div>\n<p>Bueno, es una pregunta compleja...</p>",
                'recommendation' => __( 'Coloca la respuesta al grano en el primer párrafo directamente debajo de la pregunta jerárquica.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_definitions' => [
                'name' => __( 'Oraciones definitorias directas', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Busca patrones lingüísticos explícitos que definan conceptos ("es un", "se refiere a").', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Analiza si el texto utiliza estructuras semánticas de definición inequívocas, tales como "X es...", "X se define como..." o "X consiste en...".', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Knowledge Graph Search API',
                'source_url' => 'https://developers.google.com/knowledge-graph',
                'why_it_matters' => __( 'Los Knowledge Panels de Google y los resumidores de IA se basan en estas frases directas para definir términos a los usuarios de manera concisa.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<p>La <strong>energía solar</strong> es un recurso renovable obtenido a partir de la radiación electromagnética procedente del Sol.</p>",
                'example_bad' => "<p>Cuando pensamos en el sol y cómo nos da luz, a veces también pensamos en formas de generar electricidad para nuestras casas.</p>",
                'recommendation' => __( 'Al introducir un tema clave, utiliza una frase corta que comience definiéndolo de forma explícita en su formato de diccionario.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_answer_lists' => [
                'name' => __( 'Listas de respuesta estructuradas', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Busca listas ordenadas u ordenadas (ol/ul) justo después de un encabezado.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Detecta si hay listas de viñetas (<ul>) o listas numeradas (<ol>) colocadas directamente debajo de un encabezado temático.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Featured Snippets - List Types',
                'source_url' => 'https://developers.google.com/search/docs/appearance/featured-snippets#snippet-types',
                'why_it_matters' => __( 'Para búsquedas de tipo tutorial o listas de elementos, Google extrae estas viñetas para construir fragmentos destacados de lista ordenada. Son ideales para capturar tráfico informacional altamente cualificado.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h2>Pasos para purgar un radiador</h2>\n<ol>\n  <li>Apaga la calefacción.</li>\n  <li>Usa la llave en la válvula.</li>\n</ol>",
                'example_bad' => "<h2>Cómo purgar un radiador</h2>\nPrimero debes asegurarte de apagar el sistema. Luego tienes que buscar la llave de purgado e insertarla...",
                'recommendation' => __( 'Usa listas y viñetas para enumerar pasos, ingredientes, ventajas o herramientas en lugar de escribir párrafos largos y apelmazados.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_snippet_length' => [
                'name' => __( 'Longitud ideal del fragmento (TL;DR)', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Busca párrafos resumen con una longitud óptima de entre 40 y 60 palabras.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Mide si el documento posee al menos un párrafo conciso con una longitud perfecta de entre 40 y 60 palabras totales, que condense la respuesta principal a una pregunta.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'SEMrush Featured Snippets Research',
                'source_url' => 'https://www.semrush.com/blog/featured-snippets/',
                'why_it_matters' => __( 'El rango de 40-60 palabras es estadísticamente el tamaño preferido por los algoritmos de Google para recortar y mostrar como fragmentos destacados en su buscador de escritorio e internacional.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<p>El SEO es la práctica de optimizar un sitio web para mejorar su visibilidad y posicionamiento en los motores de búsqueda. Esto se logra mediante optimizaciones técnicas, contenido de calidad, análisis de palabras clave y la obtención de enlaces externos autoritarios.</p>",
                'example_bad' => "<p>El SEO es vital y te ayuda mucho. Debes hacerlo hoy mismo para ganar dinero.</p>",
                'recommendation' => __( 'Incluye un resumen ejecutivo "TL;DR" de unas 50 palabras al principio de tu artículo y enmárcalo de forma destacada.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_how_patterns' => [
                'name' => __( 'Patrones instructivos en headings', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Detecta palabras clave instructivas en encabezados ("Cómo", "Guía", "Pasos").', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Audita que el post posea encabezados orientados a la instrucción práctica, utilizando palabras clave disparadoras como "Cómo hacer X", "Guía para X" o "Pasos para solucionar Y".', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - How-to Structured Data',
                'source_url' => 'https://developers.google.com/search/docs/appearance/structured-data/how-to',
                'why_it_matters' => __( 'Las intenciones de búsqueda informacionales son las más buscadas. Estos patrones aumentan la tasa de aparición en sistemas de respuesta de IA y búsquedas directas de tutoriales.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h2>Guía paso a paso para cambiar un neumático</h2>",
                'example_bad' => "<h2>Consideraciones sobre neumáticos en el coche</h2>",
                'recommendation' => __( 'Usa títulos atractivos e instructivos que inviten al usuario a aprender a resolver una tarea paso a paso.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_chunkability_score' => [
                'name' => __( 'Estructura RAG y Pirámide Invertida', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Evalúa si los subencabezados H2/H3 abren con respuestas concisas y autónomas de 40 a 80 palabras.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Audita que las secciones del artículo apliquen el formato de pirámide invertida: proporcionar la respuesta directa en el primer párrafo tras el encabezado, permitiendo que los sistemas de recuperación de IA (RAG) extraigan fragmentos semánticamente completos.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Nielsen Norman Group - Inverted Pyramid Writing',
                'source_url' => 'https://www.nngroup.com/articles/inverted-pyramids-in-cyberspace/',
                'why_it_matters' => __( 'Los motores de IA como Google AI Overviews y Perplexity premian los textos que ofrecen respuestas inmediatas sin rodeos en la apertura de cada sección temática.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<h2>¿Qué cubre una póliza de seguro de vida?</h2>\n<p>Una póliza de seguro de vida cubre el pago de una indemnización económica a los beneficiarios designados en caso de fallecimiento o incapacidad total y permanente del titular asegurado.</p>",
                'example_bad' => "<h2>¿Qué cubre una póliza de seguro de vida?</h2>\n<p>Desde tiempos antiguos las personas han buscado proteger a sus seres queridos frente a la incertidumbre del futuro...</p>",
                'recommendation' => __( 'Coloca la respuesta concisa y directa en las primeras dos líneas bajo cada H2/H3 antes de desarrollar los detalles.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_unbacked_claims' => [
                'name' => __( 'Afirmaciones Factuales y Estadísticas sin Fuente', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Detecta porcentajes, cifras o afirmaciones regulatorias que carecen de enlace a fuentes primarias.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Analiza el texto buscando citas numéricas, menciones de decretos, leyes o estadísticas que no cuentan con un enlace saliente de atribución a una entidad oficial.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Quality Rater Guidelines (E-E-A-T Sourcing)',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'Los motores generativos aplican filtros de confianza estricta. El contenido que respalda sus datos con enlaces a fuentes gubernamentales, gacetas o estudios adquiere máxima citabilidad.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<p>Según la <a href=\"https://www.sudeaseg.gob.ve\">Ley de la Actividad Aseguradora (Gaceta Oficial N° 6.220)</a>, las empresas deben mantener un margen de solvencia...</p>",
                'example_bad' => "<p>Las leyes establecen que el 85% de las empresas aseguradoras deben tener fondos de reserva obligatorios...</p>",
                'recommendation' => __( 'Utiliza el Curador Semántico de Fuentes para asociar enlaces oficiales a tus datos cuantitativos y afirmaciones legales.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_speakable_schema' => [
                'name' => __( 'Schema Speakable (Asistentes de Voz)', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Verifica marcado SpeakableSpecification para lectura en voz alta por asistentes inteligentes.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El marcado `SpeakableSpecification` en JSON-LD indica a los motores de búsqueda qué secciones del documento son idóneas para ser leídas por asistentes como Google Assistant o Alexa.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Schema.org SpeakableSpecification',
                'source_url' => 'https://schema.org/SpeakableSpecification',
                'why_it_matters' => __( 'Posiciona el contenido para búsquedas por voz y respuestas auditivas directas en dispositivos móviles y altavoces inteligentes.', 'baloa-structure-auditor-seo' ),
                'example_good' => "{\n  \"@type\": \"SpeakableSpecification\",\n  \"cssSelector\": [\".tldr-summary\", \"h1\"]\n}",
                'example_bad' => "[Sin marcado SpeakableSpecification]",
                'recommendation' => __( 'Añade la especificación Speakable en tu Schema Article apuntando al resumen o párrafos clave.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_fact_tables' => [
                'name' => __( 'Tablas de Datos Factuales y Comparativas', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Evalúa si el contenido comparativo incluye tablas estructuradas <table> con encabezados <th>.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Audita la presencia de tablas de datos tabulares legibles por máquinas con encabezados de columna descriptivos para presentar comparaciones, tarifas o especificaciones.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C HTML Table Specification',
                'source_url' => 'https://www.w3.org/TR/html52/tabular-data.html',
                'why_it_matters' => __( 'Las tablas estructuradas son el formato con mayor tasa de extracción para respuestas tabulares en AI Overviews y fragmentos destacados de Google.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<table>\n  <thead><tr><th>Tipo de Cobertura</th><th>Deducible</th></tr></thead>\n  <tbody><tr><td>Total</td><td>10%</td></tr></tbody>\n</table>",
                'example_bad' => "<p>La cobertura total tiene un deducible del 10%, mientras que la parcial es del 20%...</p>",
                'recommendation' => __( 'Organiza datos comparativos y listas de especificaciones en tablas HTML limpias con encabezados <th>.', 'baloa-structure-auditor-seo' )
            ],
            'aeo_smart_sourcing' => [
                'name' => __( 'Curaduría Semántica de Fuentes y Glosario', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Recomendaciones de enlaces a leyes, entes oficiales y términos de glosario interno.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Motor de inferencia asistido por IA que mapea el contenido con el marco normativo del país y cruza términos con el glosario del sitio para sugerir dónde insertar citas y enlaces estratégicos.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Knowledge Graph & Internal Entity Linking',
                'source_url' => 'https://developers.google.com/search/docs/appearance/structured-data',
                'why_it_matters' => __( 'Enlazar a fuentes de máxima jerarquía gubernamental y educativa junto con el glosario interno crea una red de autoridad inexpugnable para buscadores e IAs.', 'baloa-structure-auditor-seo' ),
                'example_good' => "Cita a la Gaceta Oficial o ente regulador con enlace saliente + término técnico enlazado al glosario interno.",
                'example_bad' => "Artículo sin enlaces externos de respaldo ni enlaces a conceptos definidos del sitio.",
                'recommendation' => __( 'Revisa las recomendaciones del panel del Curador Semántico y aplica los enlaces sugeridos.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 4. CORE WEB VITALS (cwv)
            // ==========================================
            'cwv_lcp' => [
                'name' => __( 'Largest Contentful Paint (LCP)', 'baloa-structure-auditor-seo' ),
                'category' => 'cwv',
                'short_definition' => __( 'Mide la velocidad de carga percibida del elemento principal (ideal: <2.5s).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El LCP mide el tiempo que tarda en renderizarse el elemento de texto o imagen más grande visible en la pantalla del usuario. Marca el punto donde el contenido principal de la página ya se ha cargado en gran parte.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev LCP',
                'source_url' => 'https://web.dev/lcp/',
                'why_it_matters' => __( 'Un LCP lento frustra al usuario y aumenta la tasa de rebote instantáneo. Google lo considera un factor de ranking crítico dentro de la Experiencia de Página.', 'baloa-structure-auditor-seo' ),
                'example_good' => "[El banner de la cabecera carga de forma optimizada en 1.8 segundos]",
                'example_bad' => "[Imagen principal gigante sin comprimir que tarda 4.5 segundos en aparecer]",
                'recommendation' => __( 'Comprime tus imágenes principales, implementa WebP/Avif y precarga la imagen LCP mediante la inyección del auto-fix.', 'baloa-structure-auditor-seo' )
            ],
            'cwv_cls' => [
                'name' => __( 'Cumulative Layout Shift (CLS)', 'baloa-structure-auditor-seo' ),
                'category' => 'cwv',
                'short_definition' => __( 'Mide la estabilidad visual de la página durante la carga (ideal: <0.1).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El CLS mide la cantidad de cambios inesperados de diseño que ocurren en la página mientras se está cargando. Ocurre cuando los elementos visibles cambian de posición debido a imágenes sin dimensiones o fuentes lentas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev CLS',
                'source_url' => 'https://web.dev/cls/',
                'why_it_matters' => __( 'Un CLS alto hace que el usuario pulse botones equivocados por accidente o pierda el hilo de la lectura, degradando de forma severa la usabilidad móvil.', 'baloa-structure-auditor-seo' ),
                'example_good' => "[La página carga sin que el texto o los botones se desplacen ni un píxel]",
                'example_bad' => "[Una publicidad sin dimensiones explícitas carga tarde y desplaza todo el texto hacia abajo]",
                'recommendation' => __( 'Asigna dimensiones de alto y ancho (width y height) explícitas a tus imágenes y reserva espacios con CSS para banners publicitarios.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 5. SCHEMA MARKUP (schema)
            // ==========================================
            'schema_present' => [
                'name' => __( 'Presencia de Schema.org', 'baloa-structure-auditor-seo' ),
                'category' => 'schema',
                'short_definition' => __( 'Verifica la existencia de algún bloque de datos estructurados en la página.', 'baloa-structure-auditor-seo' ),
                'full_definition' => 'El marcado de Schema.org provee un vocabulario estructurado para codificar el contenido de tus páginas web en un formato que las máquinas entiendan perfectamente. Se suele inyectar usando código JSON-LD dentro de etiquetas `' . '`&lt;script&gt;`' . '.',
                'source_name' => 'Schema.org',
                'source_url' => 'https://schema.org',
                'why_it_matters' => __( 'Sin datos estructurados, los buscadores tienen que inferir el tipo de contenido. Schema ayuda a clasificar de forma inequívoca si la página es una Receta, un Producto en venta, una Organización, o un Artículo de prensa.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<' . 'script type="application/ld+json">' . "\n" . '{' . "\n" . '  "@context": "https://schema.org",' . "\n" . '  "@type": "Article",' . "\n" . '  "headline": "Título"' . "\n" . '}' . "\n" . '<' . '/script>',
                'example_bad' => "[No existe ningún bloque de marcado JSON-LD ni microdatos en la página]",
                'recommendation' => __( 'Usa el auto-fix para generar e inyectar el bloque Schema estructurado correspondiente al contenido del post.', 'baloa-structure-auditor-seo' )
            ],
            'schema_json_ld_valid' => [
                'name' => __( 'Validez sintáctica del JSON-LD', 'baloa-structure-auditor-seo' ),
                'category' => 'schema',
                'short_definition' => __( 'Garantiza que el código JSON-LD sea sintácticamente correcto y libre de errores.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Valida que el contenido del script de datos estructurados sea un objeto JSON bien formado, respetando comillas dobles, comas de separación correctas y llaves perfectamente cerradas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Rich Results Test',
                'source_url' => 'https://search.google.com/test/rich-results',
                'why_it_matters' => __( 'Un código JSON con un solo error de sintaxis (como una coma sobrante al final o una comilla rota) queda totalmente inutilizado, lo cual invalida todo el Schema e impide calificar para rich results.', 'baloa-structure-auditor-seo' ),
                'example_good' => "{\n  \"@type\": \"WebPage\",\n  \"name\": \"Inicio\"\n}",
                'example_bad' => "{\n  \"@type\": \"WebPage\",\n  \"name\": \"Inicio\",  <-- Coma ilegal al final\n}",
                'recommendation' => __( 'Comprueba la sintaxis de tus datos estructurados y corrige cualquier fallo tipográfico utilizando el inyector del plugin.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 6. METATAGS (metatags)
            // ==========================================
            'meta_title' => [
                'name' => __( 'Etiqueta Title del documento', 'baloa-structure-auditor-seo' ),
                'category' => 'metatags',
                'short_definition' => __( 'Mide la longitud y presencia del título del navegador (ideal: 30-60 caracteres).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La etiqueta `<title>` define el texto que se muestra en la pestaña del navegador y es el título principal sobre el cual los usuarios hacen clic en los resultados de búsqueda de Google.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Title Link',
                'source_url' => 'https://developers.google.com/search/docs/appearance/title-link',
                'why_it_matters' => __( 'Es el factor SEO On-Page más importante para incitar al clic. Si es muy corto, pierdes espacio informativo; si supera los 60 caracteres, Google lo recortará con puntos suspensivos ("...").', 'baloa-structure-auditor-seo' ),
                'example_good' => "<title>Cómo optimizar el SEO de tu web en 5 pasos sencillos</title>",
                'example_bad' => "<title>Inicio</title>  (Muy corto)\n<title>Esta es la página de inicio donde vendemos muchísimos servicios de marketing digital para tu empresa y tus amigos...</title> (Muy largo)",
                'recommendation' => __( 'Escribe títulos atractivos, descriptivos y de entre 45 y 55 caracteres, situando la palabra clave al principio.', 'baloa-structure-auditor-seo' )
            ],
            'meta_description' => [
                'name' => __( 'Meta Descripción (<meta name="description">)', 'baloa-structure-auditor-seo' ),
                'category' => 'metatags',
                'short_definition' => __( 'Asegura que el fragmento descriptivo tenga la longitud correcta (70-155 caracteres).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La meta descripción es una etiqueta HTML en la cabecera que resume el contenido de la página. Google la muestra habitualmente debajo del enlace de título en la página de resultados.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Snippets Control',
                'source_url' => 'https://developers.google.com/search/docs/appearance/snippet',
                'why_it_matters' => __( 'Aunque no influye de forma directa en el ranking de posicionamiento, una meta descripción persuasiva dispara el porcentaje de clics (CTR). También ayuda a que los resúmenes automáticos de IA entiendan rápido el tema.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<meta name=\"description\" content=\"Descubre cómo auditar el SEO técnico de tu sitio web fácilmente con nuestra guía detallada de 5 pasos prácticos.\">",
                'example_bad' => "<meta name=\"description\" content=\"Hacemos webs.\">",
                'recommendation' => __( 'Redacta un resumen muy vendedor de unas 130 palabras, incluyendo un llamado a la acción persuasivo al final.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 7. ENLACES E IMÁGENES (links)
            // ==========================================
            'links_broken_check' => [
                'name' => __( 'Salud de enlaces externos (sin roturas 404)', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Busca enlaces caídos o rotos que apunten a páginas inexistentes.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Analiza todos los enlaces salientes para verificar que respondan con un código HTTP de estado exitoso (200 OK) y no con un error de página no encontrada (404 Not Found).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Link Checker Guidelines',
                'source_url' => 'https://validator.w3.org/docs/checklink.html',
                'why_it_matters' => __( 'Los enlaces rotos arruinan la experiencia del usuario y envían una señal de dejadez técnica a los motores de búsqueda, reduciendo la autoridad de enlace transferida (Link Juice).', 'baloa-structure-auditor-seo' ),
                'example_good' => "<a href=\"https://google.com\">Ir a Google</a>",
                'example_bad' => "<a href=\"https://example.com/pagina-borrada-hace-años\">Leer más</a>",
                'recommendation' => __( 'Edita el contenido del artículo para eliminar el enlace roto o redirigirlo a una fuente de información activa y verídica.', 'baloa-structure-auditor-seo' )
            ],
            'images_missing_alt' => [
                'name' => __( 'Atributo alternativo faltante en imágenes (alt)', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Identifica imágenes que carecen por completo de la propiedad alt descriptiva.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El atributo `alt` proporciona una descripción en formato texto del contenido de una imagen. Es interpretado por los lectores de pantalla de personas con discapacidad visual y por los bots indexadores.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Web Accessibility (alt property)',
                'source_url' => 'https://www.w3.org/WAI/tutorials/images/decision-tree/',
                'why_it_matters' => __( 'Una imagen sin alt es invisible para Google Images y degrada severamente la accesibilidad del sitio (fallo WCAG). Las IAs multimediales usan esta descripción para indexar tu contenido gráfico.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<img src=\"perro.jpg\" alt=\"Un perro Golden Retriever corriendo en el parque por el césped\">",
                'example_bad' => "<img src=\"perro.jpg\">",
                'recommendation' => __( 'Usa el auto-fix para rellenar dinámicamente los campos alt de tus imágenes utilizando el título del artículo como fallback automático.', 'baloa-structure-auditor-seo' )
            ],
            'images_empty_alt' => [
                'name' => __( 'Atributo alt vacío en imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Detecta imágenes con el atributo alt vacío (alt="").', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El atributo alt="" vacío es correcto únicamente para imágenes puramente decorativas (fondos, iconos decorativos). Si la imagen aporta información, debe incluir una descripción.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Web Accessibility Tutorials',
                'source_url' => 'https://www.w3.org/WAI/tutorials/images/decorative/',
                'why_it_matters' => __( 'Si una imagen que aporta contenido tiene un alt vacío, se ignora en la accesibilidad y en las búsquedas visuales de Google, perdiendo visibilidad e indexabilidad.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<img src=\"esquema.png\" alt=\"Esquema de la arquitectura limpia del plugin\">",
                'example_bad' => "<img src=\"esquema.png\" alt=\"\">",
                'recommendation' => __( 'Añade una descripción precisa y descriptiva si la imagen aporta valor al artículo, o mantén el alt vacío si es meramente decorativo.', 'baloa-structure-auditor-seo' )
            ],
            'images_generic_filename' => [
                'name' => __( 'Nombres de archivo de imágenes genéricos', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Detecta nombres de archivo poco descriptivos (como image001.jpg).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los nombres de archivo de imagen deben ser semánticos, descriptivos y usar palabras clave separadas por guiones en lugar de nombres generados automáticamente por cámaras, editores de captura o subidas por defecto.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Images SEO Best Practices',
                'source_url' => 'https://developers.google.com/search/docs/appearance/google-images',
                'why_it_matters' => __( 'Google y los rastreadores semánticos utilizan el nombre de archivo como la primera pista del tema de la imagen. Un nombre genérico como `dsc_123.jpg` pierde toda la relevancia en las búsquedas visuales.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<img src=\"seo-tecnico-wordpress.jpg\" alt=\"Guía de SEO técnico para WordPress\">",
                'example_bad' => "<img src=\"dsc_028392.jpg\" alt=\"Guía de SEO técnico para WordPress\">",
                'recommendation' => __( 'Renombra tus archivos localmente a un formato descriptivo antes de subirlos a tu biblioteca de medios de WordPress.', 'baloa-structure-auditor-seo' )
            ],
            'images_missing_lazy_loading' => [
                'name' => __( 'Carga diferida faltante (lazy loading)', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Busca imágenes sin la directiva loading="lazy" implementada.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La carga diferida (`loading="lazy"`) retrasa la descarga de las imágenes que no aparecen en el primer pliegue de la pantalla hasta que el usuario hace scroll hacia ellas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'MDN Web Docs - Lazy Loading',
                'source_url' => 'https://developer.mozilla.org/es/docs/Web/Performance/Lazy_loading',
                'why_it_matters' => __( 'Faltar de carga diferida obliga a descargar todas las imágenes al cargar la página, ralentizando el Largest Contentful Paint (LCP) y gastando datos en dispositivos móviles.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<img src=\"banner.webp\" loading=\"lazy\" alt=\"...\">",
                'example_bad' => "<img src=\"banner.webp\" alt=\"...\">",
                'recommendation' => __( 'Añade el atributo loading="lazy" a las imágenes del cuerpo del post. WordPress 5.5+ lo hace por defecto, pero asegúrate de que tu constructor o tema no lo deshabilite.', 'baloa-structure-auditor-seo' )
            ],
            'images_webp_format' => [
                'name' => __( 'Uso de formatos de imagen modernos (WebP/AVIF)', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Comprueba si las imágenes están en formatos tradicionales optimizados (JPG/PNG).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los formatos modernos como WebP y AVIF proporcionan una compresión muy superior a PNG y JPG, reduciendo drásticamente el peso del archivo sin merma perceptible de calidad.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev - Use modern image formats',
                'source_url' => 'https://web.dev/uses-webp-images/',
                'why_it_matters' => __( 'Las imágenes tradicionales pesadas son la causa principal de una velocidad de carga lenta en móviles. Google penaliza los tiempos de respuesta lentos en su puntuación de Core Web Vitals.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<img src=\"captura.webp\" alt=\"...\">",
                'example_bad' => "<img src=\"captura.png\" alt=\"...\">",
                'recommendation' => __( 'Convierte tus imágenes a WebP o AVIF antes de subirlas, o usa un plugin de optimización automática en WordPress para convertirlas al vuelo.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 8. LEGIBILIDAD (readability)
            // ==========================================
            'readability_flesch' => [
                'name' => __( 'Índice de Legibilidad Flesch-Szigriszt / Flesch', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Evalúa la facilidad de lectura y complejidad sintáctica del texto.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El índice de Flesch mide la complejidad lingüística en base a la longitud media de las oraciones y el número de sílabas por palabra. Un puntaje alto (>60) indica un texto fluido y fácil de comprender para una gran audiencia.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Flesch Reading Ease Standard',
                'source_url' => 'https://www.plainlanguage.gov/guidelines/words/use-simple-words/',
                'why_it_matters' => __( 'Un texto excesivamente denso y académico cansa al lector moderno, aumentando el abandono inmediato de la página. Asimismo, las IAs conversacionales prefieren citar respuestas redactadas con claridad cristalina.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<p>Optimizar el SEO de tu web es sencillo si sigues una lista de pasos ordenados. Primero, comprime tus imágenes para mejorar la carga.</p> (Fluido y directo)",
                'example_bad' => "<p>La optimización metodológica de la indexabilidad algorítmica presupone la previa sustanciación de la compresión volumétrica de los archivos de píxeles.</p> (Innecesariamente complejo)",
                'recommendation' => __( 'Simplifica tu lenguaje. Escribe oraciones cortas, evita los tecnicismos innecesarios y usa palabras directas del día a día.', 'baloa-structure-auditor-seo' )
            ],
            'readability_long_paragraphs' => [
                'name' => __( 'Párrafos excesivamente largos ("Muros de texto")', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Detecta bloques de texto enormes sin saltos de línea lógicos.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Identifica párrafos que contienen demasiadas palabras u oraciones complejas seguidas sin un punto y aparte que permita un respiro visual al lector.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Plain Language Guidelines - Paragraphs',
                'source_url' => 'https://www.plainlanguage.gov/guidelines/design/keep-paragraphs-short/',
                'why_it_matters' => __( 'En pantallas móviles de teléfonos móviles, un párrafo de más de 6 líneas se convierte en un "muro de texto" impenetrable que provoca fatiga visual y rebote inmediato del usuario.', 'baloa-structure-auditor-seo' ),
                'example_good' => "<p>Escribir párrafos cortos atrae la atención. Ayuda al usuario a escanear tu web de un vistazo.</p>\n<p>Divide tus ideas en bloques separados de máximo 3 oraciones.</p>",
                'example_bad' => "<p>Escribir en la web requiere saber cómo se comportan las personas porque hoy en día casi nadie lee palabra por palabra sino que escanean de forma rápida y buscan lo importante por lo cual si pones párrafos eternos llenos de comas y sin puntos de descanso la persona simplemente se irá a otra página que le dé la respuesta de forma inmediata y masticada...</p>",
                'recommendation' => __( 'Limita tus párrafos a un máximo de 3 o 4 líneas de longitud antes de introducir un salto de párrafo lógico.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 9. PALABRA CLAVE (keyword)
            // ==========================================
            'kw_density' => [
                'name' => __( 'Densidad ideal de Palabra Clave', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Mide el porcentaje de aparición de la palabra clave en el contenido (ideal: 0.5% - 2.5%).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Calcula cuántas veces aparece la frase de palabra clave objetivo en relación al total de palabras del post.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Keyword Stuffing avoidance',
                'source_url' => 'https://developers.google.com/search/docs/essentials/spam-policies#keyword-stuffing',
                'why_it_matters' => __( 'Si la palabra clave aparece muy poco, Google no sabrá que el post se especializa en ella. Si aparece demasiado (>3%), se incurre en "Keyword Stuffing", una práctica penalizada por los algoritmos antispam.', 'baloa-structure-auditor-seo' ),
                'example_good' => "[Uso natural del término \"SEO para WordPress\" unas 8 veces en un artículo de 1000 palabras (0.8%)]",
                'example_bad' => "\"Somos el mejor SEO para WordPress porque nuestro SEO para WordPress optimiza tu SEO para WordPress y hace que tu SEO para WordPress sea el mejor de la red.\"",
                'recommendation' => __( 'Escribe de forma natural para humanos. Usa sinónimos y variaciones semánticas de tu palabra clave en lugar de repetirla idéntica hasta el cansancio.', 'baloa-structure-auditor-seo' )
            ],
            'kw_in_title' => [
                'name' => __( 'Palabra clave en el Title Tag', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Verifica que la palabra clave objetivo aparezca dentro de la etiqueta `<title>`.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El title tag es uno de los factores de relevancia on-page más importantes. La presencia de la keyword exacta refuerza la señal temática para indexación y ranking.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Title Tags',
                'source_url' => 'https://developers.google.com/search/docs/appearance/title-links',
                'why_it_matters' => __( 'Sin la palabra clave en el title, Google tiene menos señales para asociar tu página con la intención de búsqueda del usuario.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<title>SEO para WordPress: Guía Completa</title>',
                'example_bad' => '<title>Consejos para tu Blog</title> (sin keyword)',
                'recommendation' => __( 'Incluye tu palabra clave objetivo de forma natural en el title tag, preferiblemente al inicio.', 'baloa-structure-auditor-seo' )
            ],
            'kw_in_h1' => [
                'name' => __( 'Palabra clave en el H1', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Comprueba que la palabra clave objetivo aparezca en el encabezado H1 de la página.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El H1 es el título semántico supremo. La presencia de la keyword en el H1 refuerza la relevancia temática principal de la página para esa consulta.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Moz - H1 Tag Best Practices',
                'source_url' => 'https://moz.com/learn/seo/h1-tag',
                'why_it_matters' => __( 'El H1 es la señal temática más fuerte después del title. Sin la keyword, la relevancia se diluye para la intención de búsqueda objetivo.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<h1>SEO para WordPress: la guía definitiva</h1>',
                'example_bad' => '<h1>Bienvenido a mi blog</h1> (sin keyword)',
                'recommendation' => __( 'Incluye tu palabra clave en el H1 de forma natural para reforzar la relevancia temática.', 'baloa-structure-auditor-seo' )
            ],
            'kw_in_meta_description' => [
                'name' => __( 'Palabra clave en la Meta Description', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Verifica que la palabra clave aparezca en la meta description de la página.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Aunque la meta description no es un factor de ranking directo, la presencia de la keyword coincide con el término de búsqueda del usuario y Google la resalta en negrita, mejorando el CTR.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Meta Description',
                'source_url' => 'https://developers.google.com/search/docs/appearance/snippet',
                'why_it_matters' => __( 'La keyword en la meta description mejora el CTR al coincidir visualmente con la consulta del usuario en los resultados de búsqueda.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<meta name="description" content="Guía completa de SEO para WordPress con técnicas probadas.">',
                'example_bad' => '<meta name="description" content="Consejos generales para tu web.">',
                'recommendation' => __( 'Incluye tu palabra clave en la meta description para mejorar la relevancia y el CTR.', 'baloa-structure-auditor-seo' )
            ],
            'kw_in_first_paragraph' => [
                'name' => __( 'Palabra clave en el primer párrafo', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Comprueba que la palabra clave aparezca en el primer párrafo del contenido (primeras 100 palabras).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La presencia temprana de la keyword establece la relevancia temática desde el inicio, ayudando a buscadores y LLMs a contextualizar el contenido rápidamente.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Backlinko - On-Page SEO',
                'source_url' => 'https://backlinko.com/on-page-seo',
                'why_it_matters' => __( 'La mención temprana de la keyword refuerza la relevancia temática y mejora el contexto para extracción por IA.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<p>El SEO para WordPress es fundamental para que tu sitio aparezca en los primeros resultados.</p>',
                'example_bad' => '<p>El marketing digital es un campo amplio con muchas ramas.</p> (keyword ausente al inicio)',
                'recommendation' => __( 'Menciona tu palabra clave en las primeras 100 palabras del contenido para reforzar la relevancia temática temprana.', 'baloa-structure-auditor-seo' )
            ],
            'kw_in_url' => [
                'name' => __( 'Palabra clave en la URL', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Verifica que la palabra clave aparezca en el slug de la URL de la página.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las URLs con la keyword son una señal de relevancia leve pero consistente. Además, mejoran el CTR cuando se muestran en resultados de búsqueda.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - URL Structure',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/url-structure',
                'why_it_matters' => __( 'La keyword en el slug refuerza la relevancia temática y mejora la legibilidad de la URL para humanos y buscadores.', 'baloa-structure-auditor-seo' ),
                'example_good' => 'https://example.com/seo-para-wordpress-guia',
                'example_bad' => 'https://example.com/?p=123',
                'recommendation' => __( 'Incluye tu palabra clave en el slug de la URL (separada por guiones) para reforzar la relevancia.', 'baloa-structure-auditor-seo' )
            ],
            'kw_in_alt' => [
                'name' => __( 'Palabra clave en el alt de imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Comprueba que la palabra clave aparezca en el atributo alt de al menos una imagen.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El alt de las imágenes es indexable por Google Images y refuerza la relevancia temática de la página. La keyword en un alt descriptivo mejora la indexación visual.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Image SEO',
                'source_url' => 'https://developers.google.com/search/docs/appearance/google-images',
                'why_it_matters' => __( 'La keyword en el alt mejora la relevancia para búsqueda de imágenes y refuerza el contexto temático de la página.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="seo-wordpress.jpg" alt="SEO para WordPress ilustrado">',
                'example_bad' => '<img src="img123.jpg" alt="imagen">',
                'recommendation' => __( 'Incluye tu palabra clave en el alt de una imagen relevante para reforzar la relevancia temática en búsqueda de imágenes.', 'baloa-structure-auditor-seo' )
            ],
            'kw_prominence' => [
                'name' => __( 'Prominencia de la palabra clave en el Title', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Mide si la palabra clave aparece en las primeras 3 palabras del title tag.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La prominencia de la keyword al inicio del title es una señal de relevancia más fuerte que al final. Google da más peso a las palabras al inicio del title.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Moz - Title Tag SEO',
                'source_url' => 'https://moz.com/learn/seo/title-tag',
                'why_it_matters' => __( 'La keyword al inicio del title maximiza la relevancia para la consulta objetivo y mejora el CTR en resultados de búsqueda.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<title>SEO para WordPress: Guía Completa</title>',
                'example_bad' => '<title>Guía Completa de Optimización para tu Blog - SEO para WordPress</title> (keyword al final)',
                'recommendation' => __( 'Mueve tu palabra clave lo más a la izquierda posible dentro del title tag para maximizar la relevancia.', 'baloa-structure-auditor-seo' )
            ],
            'kw_lsi_coverage' => [
                'name' => __( 'Cobertura LSI de sinónimos', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Mide el porcentaje de sinónimos y variaciones semánticas (LSI) de la keyword presentes en el contenido.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'LSI (Latent Semantic Indexing) se refiere al uso de términos semánticamente relacionados con la keyword principal. Una cobertura alta indica profundidad temática.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Search Engine Journal - LSI Keywords',
                'source_url' => 'https://www.searchenginejournal.com/what-are-lsi-keywords/',
                'why_it_matters' => __( 'El uso de sinónimos y variaciones semánticas refuerza la relevancia temática sin caer en keyword stuffing y mejora la cobertura de consultas long-tail.', 'baloa-structure-auditor-seo' ),
                'example_good' => 'Para "SEO": optimización, posicionamiento, indexación, rastreo, buscador.',
                'example_bad' => 'Solo repetir "SEO" sin sinónimos ni variaciones semánticas.',
                'recommendation' => __( 'Incluye variaciones semánticas y sinónimos de tu palabra clave para reforzar la relevancia temática (LSI).', 'baloa-structure-auditor-seo' )
            ],
            'kw_cannibalization' => [
                'name' => __( 'Canibalización de palabra clave', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Detecta si otras páginas de tu sitio usan la misma palabra clave objetivo (competencia interna).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La canibalización ocurre cuando múltiples URLs del mismo dominio compiten por la misma keyword. Google no sabe cuál priorizar y ambas pueden perder posicionamiento.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Ahrefs - Keyword Cannibalization',
                'source_url' => 'https://ahrefs.com/blog/keyword-cannibalization/',
                'why_it_matters' => __( 'La canibalización divide la autoridad entre varias URLs y puede causar que ninguna posicione bien para la keyword objetivo.', 'baloa-structure-auditor-seo' ),
                'example_good' => 'Cada página tiene una keyword única y diferenciada.',
                'example_bad' => '3 páginas del mismo blog optimizadas para "SEO para WordPress".',
                'recommendation' => __( 'Posible canibalización: varias URLs compiten por la misma palabra clave. Considera fusionar, redirigir o diferenciar la intención de búsqueda.', 'baloa-structure-auditor-seo' )
            ],
            'kw_entity_link' => [
                'name' => __( 'Vínculo de palabra clave con entidades', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Verifica si la palabra clave está vinculada con una entidad del mapa temático detectado.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El topical map construye autoridad temática vinculando keywords con entidades del nicho. Si la keyword no coincide con ninguna entidad, la cobertura temática es débil.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Koray Tuuberker - Topical Authority',
                'source_url' => 'https://www.searchenginenews.com/topical-authority/',
                'why_it_matters' => __( 'Vincular la keyword con entidades del nicho construye autoridad temática (topical map) y mejora la relevancia semántica global.', 'baloa-structure-auditor-seo' ),
                'example_good' => 'Keyword "SEO" vinculada a entidades: optimización, indexación, rastreo.',
                'example_bad' => 'Keyword "SEO" sin vínculo con entidades del nicho detectado.',
                'recommendation' => __( 'Vincula tu palabra clave con entidades del nicho para construir autoridad temática (topical map).', 'baloa-structure-auditor-seo' )
            ],
            'kw_ai_prompt' => [
                'name' => __( 'Prompt de IA para reescritura de palabra clave', 'baloa-structure-auditor-seo' ),
                'category' => 'keyword',
                'short_definition' => __( 'Genera un prompt de IA listo para copiar que optimiza el contenido para la palabra clave objetivo.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El prompt de IA estructurado permite al usuario usar su proveedor de IA (Gemini, OpenAI, Claude) para obtener recomendaciones de reescritura centradas en la keyword.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Baloa - AI Prompt Engineering',
                'source_url' => 'https://tecnicoelho.com',
                'why_it_matters' => __( 'El prompt pre-estructurado ahorra tiempo y maximiza la calidad de las sugerencias de IA para optimización de keyword.', 'baloa-structure-auditor-seo' ),
                'example_good' => 'Prompt listo con URL, keyword, intención de búsqueda, LSI y estructura sugerida.',
                'example_bad' => 'Pedir a la IA "optimiza mi SEO" sin contexto ni keyword.',
                'recommendation' => __( 'Copia el prompt generado y úsalo con tu proveedor de IA (Gemini, OpenAI o Claude) para obtener recomendaciones de reescritura.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 10. IMÁGENES (images)
            // ==========================================
            'images_present' => [
                'name' => __( 'Presencia de imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Comprueba si la página contiene imágenes para enriquecer el contenido.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las imágenes complementan el texto, mejorando el engagement de los usuarios y permitiendo que los rastreadores web indexen el contenido en búsquedas visuales.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Image SEO',
                'source_url' => 'https://developers.google.com/search/docs/appearance/google-images',
                'why_it_matters' => __( 'Un artículo sin imágenes puede ser menos atractivo visualmente y tiene menos posibilidades de aparecer en Google Images o Discover.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="mi-articulo-ejemplo.webp" alt="Ejemplo de optimización de imágenes">',
                'example_bad' => __( '[No se detectó ninguna etiqueta img en el cuerpo de la página]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade imágenes relevantes y descriptivas a tu contenido para mejorar la experiencia de usuario y capturar tráfico orgánico.', 'baloa-structure-auditor-seo' )
            ],
            'images_missing_alt' => [
                'name' => __( 'Atributo alt ausente en imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Detecta imágenes que no tienen configurado el atributo alt.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El atributo alt (texto alternativo) es fundamental para describir el contenido de una imagen a los motores de búsqueda y a las herramientas de accesibilidad (lectores de pantalla).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Web Accessibility Initiative (WAI)',
                'source_url' => 'https://www.w3.org/WAI/tutorials/images/',
                'why_it_matters' => __( 'La ausencia del atributo alt impide que las personas con discapacidad visual entiendan la imagen y diluye la relevancia semántica de la página para los buscadores.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="computadora-portatil.jpg" alt="Laptop plateada sobre un escritorio de madera">',
                'example_bad' => '<img src="computadora-portatil.jpg">',
                'recommendation' => __( 'Agrega un atributo alt descriptivo a todas las imágenes importantes de la página.', 'baloa-structure-auditor-seo' )
            ],
            'images_empty_alt' => [
                'name' => __( 'Atributo alt vacío en imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Comprueba si hay imágenes con el atributo alt vacío (alt="").', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Un atributo alt vacío es válido de acuerdo con el estándar W3C únicamente si la imagen es puramente decorativa y no aporta valor informativo al contenido.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Web Accessibility Tutorials',
                'source_url' => 'https://www.w3.org/WAI/tutorials/images/decorative/',
                'why_it_matters' => __( 'Si una imagen aporta contexto o información relevante y tiene el alt vacío, los motores de búsqueda y los lectores de pantalla la ignorarán, perdiendo relevancia temática.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="icono-adorno.png" alt=""> (solo si es decorativa)',
                'example_bad' => '<img src="grafico-ventas-2026.png" alt=""> (incorrecto si muestra datos)',
                'recommendation' => __( 'Asegúrate de que las imágenes informativas tengan un texto descriptivo en su atributo alt. Deja el alt vacío únicamente para adornos o divisores visuales.', 'baloa-structure-auditor-seo' )
            ],
            'images_generic_filename' => [
                'name' => __( 'Nombres de archivo genéricos en imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Detecta nombres de archivo sin valor semántico (ej. image01.jpg, dsc_9012.png).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El nombre del archivo de la imagen es otra señal de relevancia para Google. Utilizar nombres descriptivos ayuda a posicionar la imagen y el artículo para términos de búsqueda relevantes.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Images SEO Best Practices',
                'source_url' => 'https://developers.google.com/search/docs/appearance/google-images#use-descriptive-filenames',
                'why_it_matters' => __( 'Nombres como dsc_0283.jpg o image.png no proporcionan información contextual sobre el elemento, perdiendo una oportunidad clave para el posicionamiento orgánico.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="seo-auditoria-paso-a-paso.jpg" alt="Auditoría de SEO paso a paso">',
                'example_bad' => '<img src="IMG_48123.jpg" alt="Auditoría de SEO paso a paso">',
                'recommendation' => __( 'Renombra los archivos de tus imágenes para que incluyan palabras clave separadas por guiones antes de subirlas a WordPress.', 'baloa-structure-auditor-seo' )
            ],
            'images_missing_lazy_loading' => [
                'name' => __( 'Carga diferida ausente (Lazy Loading)', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Comprueba si se utiliza loading="lazy" en las imágenes del sitio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La carga diferida pospone la descarga de imágenes que no están visibles en el pliegue inicial (viewport) hasta que el usuario se desplaza cerca de ellas, mejorando el rendimiento de carga.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'MDN Web Docs - Browser-level lazy loading',
                'source_url' => 'https://developer.mozilla.org/en-US/docs/Web/Performance/Lazy_loading',
                'why_it_matters' => __( 'Cargar todas las imágenes al mismo tiempo ralentiza la velocidad percibida de la página, afectando negativamente métricas Core Web Vitals como LCP (Largest Contentful Paint).', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="imagen-larga.jpg" loading="lazy" alt="Ejemplo de lazy loading">',
                'example_bad' => '<img src="imagen-larga.jpg" alt="Sin loading lazy">',
                'recommendation' => __( 'Añade el atributo loading="lazy" a todas las imágenes secundarias o que se encuentren por debajo del pliegue de inicio.', 'baloa-structure-auditor-seo' )
            ],
            'images_webp_format' => [
                'name' => __( 'Formatos modernos de imágenes', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Verifica si se utilizan formatos de imagen optimizados (WebP o AVIF).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los formatos modernos como WebP y AVIF ofrecen una compresión superior a la de JPEG y PNG, logrando archivos notablemente más pequeños sin sacrificar calidad de imagen.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev - Use WebP images',
                'source_url' => 'https://web.dev/serve-images-webp/',
                'why_it_matters' => __( 'Servir imágenes pesadas en formatos antiguos (PNG/JPG) aumenta el tiempo de descarga, consume más ancho de banda y perjudica el score global de rendimiento del sitio.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<img src="grafico-ventas.webp" alt="Gráfico de ventas en WebP">',
                'example_bad' => '<img src="grafico-ventas.png" alt="Gráfico de ventas en PNG pesado">',
                'recommendation' => __( 'Convierte y sube tus imágenes en formato WebP o AVIF para optimizar significativamente los tiempos de carga.', 'baloa-structure-auditor-seo' )
            ],
            'images_with_alt' => [
                'name' => __( 'Imágenes con alt correcto', 'baloa-structure-auditor-seo' ),
                'category' => 'images',
                'short_definition' => __( 'Confirma el porcentaje de imágenes que tienen su texto alternativo configurado.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Muestra la relación de imágenes que cumplen satisfactoriamente con la regla de poseer un texto alternativo alt descriptivo.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Images SEO Guide',
                'source_url' => 'https://developers.google.com/search/docs/appearance/google-images',
                'why_it_matters' => __( 'Mantener una tasa del 100% de imágenes con alt descriptivo asegura el máximo potencial de accesibilidad y SEO en el sitio.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Todas las imágenes de la página tienen configurado su alt descriptivo.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Parte de las imágenes de la página no contienen el atributo alt.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Continúa manteniendo todas tus imágenes con textos alt descriptivos y enfocados.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 11. E-E-A-T (llms / keyword)
            // ==========================================
            'eeat_date_visible' => [
                'name' => __( 'Fecha de publicación o actualización visible', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Detecta la visibilidad de fechas para confirmar la frescura del contenido.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Google y los usuarios valoran que el contenido esté actualizado. Mostrar la fecha de publicación o de última actualización de forma visible en el documento demuestra transparencia y frescura temática.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Quality Rater Guidelines - E-E-A-T',
                'source_url' => 'https://developers.google.com/search/docs/appearance/page-experience',
                'why_it_matters' => __( 'El contenido obsoleto o sin fecha visible pierde credibilidad ante los usuarios y puede ser ignorado por algoritmos que prefieren información fresca y actualizada.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<span>Actualizado el 5 de Junio de 2026</span>',
                'example_bad' => __( '[El artículo no muestra ninguna fecha de publicación ni de modificación visible]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Muestra claramente la fecha de publicación o de última actualización al principio o al final de tus artículos.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_author_visible' => [
                'name' => __( 'Autor identificado', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Busca la presencia del nombre o enlace del autor en la página.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Identificar de forma inequívoca quién ha escrito el contenido es un pilar fundamental de la confianza (Trust) en E-E-A-T. Aporta transparencia sobre la procedencia y responsabilidad de la información.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google E-E-A-T Guidelines - Author Authority',
                'source_url' => 'https://static.googleusercontent.com/media/guidelines.raterhub.com/en//searchqualityevaluatorguidelines.pdf',
                'why_it_matters' => __( 'Las publicaciones anónimas generan desconfianza tanto en los usuarios como en los algoritmos evaluadores de calidad de los buscadores.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="/autor/pedro-perez" rel="author">Escrito por Pedro Pérez</a>',
                'example_bad' => __( '[Falta mención al autor del contenido en la página]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Agrega el nombre del autor en un lugar destacado del artículo, preferiblemente con un enlace a su biografía o perfil profesional.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_about_linked' => [
                'name' => __( 'Enlace a página de Quiénes Somos', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Detecta la existencia de un enlace a la sección Sobre nosotros o Quiénes somos.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La página "Sobre nosotros" o "Quiénes somos" proporciona la historia, misión y legitimación detrás del sitio web o marca. Enlazar a ella demuestra transparencia y respalda la autoría general del sitio.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Quality Rater Guidelines - About Us Presence',
                'source_url' => 'https://developers.google.com/search/docs/appearance/page-experience',
                'why_it_matters' => __( 'Un sitio web sin información corporativa clara o sin una página sobre los creadores es considerado de menor confianza por los evaluadores de calidad.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="https://ejemplo.com/sobre-nosotros">Sobre nosotros</a>',
                'example_bad' => __( '[No hay ningún enlace en el menú o cuerpo que dirija a una página corporativa o biográfica]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Asegúrate de tener un enlace visible (por ejemplo, en el menú de navegación o en el footer) que dirija a tu página de "Quiénes somos" o "Sobre mí".', 'baloa-structure-auditor-seo' )
            ],
            'eeat_credentials_mentioned' => [
                'name' => __( 'Menciones de credenciales o certificaciones', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Comprueba si se mencionan títulos o certificaciones que validen la experiencia (Expertise).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Mencionar explícitamente los títulos, grados académicos, certificaciones o trayectoria del autor o de la empresa valida la experiencia (Expertise) y la autoridad (Authoritativeness) necesarias para tratar el tema, especialmente en temáticas YMYL (Your Money or Your Life).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Quality Rater Guidelines - YMYL & E-E-A-T',
                'source_url' => 'https://developers.google.com/search/docs/appearance/page-experience',
                'why_it_matters' => __( 'Para temas sensibles como salud, finanzas o legal, la ausencia de credenciales explícitas del autor puede restar valor y fiabilidad al contenido frente a los algoritmos de Google.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<p>Pedro Pérez es Ingeniero de Software certificado en Ciberseguridad...</p>',
                'example_bad' => '<p>Pedro Pérez escribe sobre cómo proteger tu red doméstica de ataques...</p> (Sin mencionar credenciales o experiencia)',
                'recommendation' => __( 'Menciona brevemente tus credenciales profesionales, certificaciones o años de experiencia en la bio del autor o dentro del cuerpo del artículo.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_content_decayed' => [
                'name' => __( 'Obsolescencia de contenido (Content Decay)', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Identifica si el artículo tiene más de 180 días sin recibir actualizaciones.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Google prioriza los contenidos actualizados y frescos, especialmente en temas informativos o que cambian rápido. Mantener un artículo sin cambios durante mucho tiempo reduce su frescura (Query Deserves Freshness).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Freshness Algorithm Update',
                'source_url' => 'https://developers.google.com/search/docs/appearance/page-experience',
                'why_it_matters' => __( 'La pérdida gradual de posiciones en Google (Content Decay) ocurre a menudo cuando un post envejece y los competidores publican información más actualizada.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[El post fue actualizado hace 15 días con datos frescos del sector]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[El post tiene más de 6 meses desde su última modificación]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade nuevos datos, revisa los enlaces y vuelve a guardar el post para reactivar su frescura en los buscadores.', 'baloa-structure-auditor-seo' )
            ],
            'entities_coverage' => [
                'name' => __( 'Cobertura de entidades semánticas', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Mide el porcentaje de entidades temáticas clave cubiertas en tu artículo.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Compara las entidades y conceptos presentes en el texto con un diccionario temático de tu nicho para evaluar si el contenido cubre el tema de forma exhaustiva.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Relations - Entities & Knowledge Graph',
                'source_url' => 'https://developers.google.com/search/docs/appearance/structured-data/intro-structured-data',
                'why_it_matters' => __( 'Google y los LLMs indexan la información basándose en entidades y relaciones semánticas. Una alta cobertura temática incrementa de forma crítica la relevancia y autoridad del contenido.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[El post sobre SEO cubre términos clave como backlinks, posicionamiento, palabras clave, e indexación]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[El post habla sobre SEO pero carece de menciones de conceptos cruciales como indexación o backlinks]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Incorpora los términos secundarios y conceptos recomendados de tu nicho para fortalecer la autoridad temática de tu página.', 'baloa-structure-auditor-seo' )
            ],
            'entity_missing_critical' => [
                'name' => __( 'Entidades críticas ausentes', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Identifica las entidades temáticas de alta relevancia ausentes en el texto.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Enumera los conceptos semánticos del nicho que están completamente omitidos en el contenido actual, pero que los motores de búsqueda esperan encontrar contiguamente.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'SEMrush Topical Authority Guide',
                'source_url' => 'https://www.semrush.com/blog/topical-authority/',
                'why_it_matters' => __( 'Omitir términos esenciales debilita la señal de autoridad temática de la página, reduciendo las posibilidades de figurar como fuente principal.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[El texto contiene menciones de todas las entidades secundarias recomendadas]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[Faltan menciones a conceptos de apoyo necesarios en el nicho del artículo]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade de forma natural explicaciones o párrafos que incluyan los conceptos críticos que faltan en tu artículo.', 'baloa-structure-auditor-seo' )
            ],
            'naturalness_score' => [
                'name' => __( 'Índice de escritura natural', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Evalúa si el contenido se lee de manera fluida y humana o si suena automatizado por IA.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Analiza la presencia de redundancias, frases de transición exageradamente formales y patrones de muletillas típicos de la generación masiva por LLMs.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Quality Evaluator Guidelines - Original Content',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'El contenido que abusa de muletillas de IA es calificado de baja calidad o "spam" por los algoritmos automatizados y cansa a los lectores humanos.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[El post está redactado de manera directa, usando ejemplos y tono natural]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[El post repite muletillas como "en el panorama actual" o "es importante destacar"]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Reescribe las secciones monótonas y remueve las muletillas detectadas para dotar al texto de un estilo de autor único y natural.', 'baloa-structure-auditor-seo' )
            ],
            'naturalness_cliches_detected' => [
                'name' => __( 'Clichés de IA identificados', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Lista de muletillas y frases robóticas encontradas en el texto.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Identifica de forma exacta los términos y n-gramas detectados que corresponden a plantillas de redacción de IA para su rápida remoción.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Wired - How to spot AI writing',
                'source_url' => 'https://www.wired.com/',
                'why_it_matters' => __( 'Eliminar muletillas robóticas mejora sustancialmente el enganche del usuario, reduciendo el rebote de lectura y optimizando la legibilidad de la marca.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[No se detectaron clichés típicos de IA]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Múltiples apariciones de frases vacías como "cabe destacar" o "en resumen".', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Reemplaza estas frases cliché por conectores textuales más variados y directos.', 'baloa-structure-auditor-seo' )
            ],
            'quality_trusted_citations' => [
                'name' => __( 'Citas externas de autoridad', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la presencia de enlaces externos a dominios de autoridad (.edu, .gov, etc.).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Mide la cantidad de referencias a fuentes primarias confiables e imparciales para sustentar las afirmaciones del artículo.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google E-E-A-T Quality Guidelines',
                'source_url' => 'https://static.googleusercontent.com/media/guidelines.raterhub.com/en//searchqualityevaluatorguidelines.pdf',
                'why_it_matters' => __( 'Citar fuentes oficiales y enciclopédicas demuestra a los buscadores y a los LLMs recomendadores de geolocalización y AEO que el contenido es riguroso y verificable.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="https://wikipedia.org/wiki/SEO">Wikipedia</a>',
                'example_bad' => __( 'Enlaces externos únicamente a redes sociales o blogs de afiliados sin rigor.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade enlaces de valor a sitios de autoridad educativa o gubernamental.', 'baloa-structure-auditor-seo' )
            ],
            'quality_author_bio' => [
                'name' => __( 'Firma e información de autor', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Comprueba si el artículo tiene un autor identificado y perfil enlazado.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Audita señales en el DOM que indiquen autoría humana e información sobre la experiencia y cualificaciones del creador del contenido.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Author markup',
                'source_url' => 'https://developers.google.com/search/docs/appearance/structured-data/article#author-markup',
                'why_it_matters' => __( 'La transparencia de quién escribe el contenido es uno de los pilares principales de E-E-A-T (Experiencia y Autoridad), lo que favorece el posicionamiento orgánico.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<div class="author-bio"><a rel="author">Por Brian Baloa</a></div>',
                'example_bad' => __( 'Contenido publicado de forma anónima sin firmas ni menciones de biografía.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Configura un cuadro de biografía del autor visible al pie de tus artículos.', 'baloa-structure-auditor-seo' )
            ],
            'quality_thin_content' => [
                'name' => __( 'Contenido poco profundo', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Verifica que el artículo cuente con una extensión de palabras mínima.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Mide la cantidad de palabras del cuerpo principal. Artículos de menos de 300 palabras suelen ser insuficientes para dar una respuesta exhaustiva.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Thin Content',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'El contenido poco profundo no aporta valor adicional y suele ser penalizado por las actualizaciones del algoritmo de contenido útil.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Artículos estructurados de más de 800 palabras con cobertura temática completa.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Textos de 150 palabras con explicaciones superficiales y generalistas.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Desarrolla más el tema aportando datos originales y explicaciones detalladas.', 'baloa-structure-auditor-seo' )
            ],
            'quality_heading_ratio' => [
                'name' => __( 'Estructura de muro de texto', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Verifica la distribución equilibrada de encabezados respecto a la longitud del texto.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Mide la frecuencia con la que se utilizan subencabezados (H2, H3) para estructurar el contenido de forma visual.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C Reading & Scanning Guidelines',
                'source_url' => 'https://www.w3.org/WAI/tutorials/page-structure/headings/',
                'why_it_matters' => __( 'Los bloques de texto continuos sin subencabezados ("muros de texto") dificultan la legibilidad móvil y el escaneo por parte de los LLMs.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Encabezado temático cada 250 palabras organizando cada subtema.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Páginas con más de 800 palabras sin ningún H2 o H3 de apoyo.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Agrega encabezados intermedios para separar ideas y mejorar la retención del lector.', 'baloa-structure-auditor-seo' )
            ],
            'quality_ai_deep_audit' => [
                'name' => __( 'Auditoría semántica avanzada por IA', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la disponibilidad del análisis cualitativo y semántico de IA.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Confirma que los proveedores de IA externa estén configurados para realizar la auditoría semántica cualitativa avanzada.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Claude & GPT API Context Integration',
                'source_url' => 'https://api.anthropic.com/',
                'why_it_matters' => __( 'Habilitar la IA permite recibir recomendaciones contextuales personalizadas y reescrituras de contenido en lugar de heurísticas locales.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'API Key configurada en ajustes con Claude o OpenAI activo.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Motor dinámico por defecto (BSA Expert Engine) operando sin credenciales externas.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Ingresa tu clave de API en ajustes para activar el análisis semántico de IA.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 12. CORE WEB VITALS — métricas adicionales
            // ==========================================
            'cwv_fcp' => [
                'name' => __( 'First Contentful Paint (FCP)', 'baloa-structure-auditor-seo' ),
                'category' => 'cwv',
                'short_definition' => __( 'Mide cuándo el navegador renderiza el primer contenido visible (ideal: <1.8s).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El FCP marca el momento en que el primer texto, imagen o elemento no blanco aparece en la pantalla, dando al usuario la primera señal de que la página está cargando.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev FCP',
                'source_url' => 'https://web.dev/fcp/',
                'why_it_matters' => __( 'Un FCP lento hace que el usuario perciba la página como inactiva, aumentando el rebote. Google lo considera en la evaluación de Experiencia de Página.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[FCP de 1.2s — el texto aparece casi instantáneamente]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[FCP de 3.5s — pantalla en blanco durante más de 3 segundos]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Elimina recursos bloqueantes del <head>, usa font-display:swap y minimiza el CSS crítico.', 'baloa-structure-auditor-seo' )
            ],
            'cwv_ttfb' => [
                'name' => __( 'Time to First Byte (TTFB)', 'baloa-structure-auditor-seo' ),
                'category' => 'cwv',
                'short_definition' => __( 'Mide la velocidad de respuesta del servidor al recibir la primera solicitud (ideal: <800ms).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El TTFB mide el tiempo entre la solicitud del navegador y la recepción del primer byte de datos del servidor. Refleja la calidad del hosting y del backend.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev TTFB',
                'source_url' => 'https://web.dev/ttfb/',
                'why_it_matters' => __( 'Un TTFB alto afecta todas las métricas de carga posteriores. Es la base sobre la que se construye la velocidad de la página.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[TTFB de 300ms — servidor con buena respuesta y caché activa]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[TTFB de 2.1s — hosting lento o sin caché de página]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Implementa caché de página (WP Rocket, LiteSpeed), usa un CDN y actualiza tu plan de hosting si es necesario.', 'baloa-structure-auditor-seo' )
            ],
            'cwv_inp' => [
                'name' => __( 'Interaction to Next Paint (INP)', 'baloa-structure-auditor-seo' ),
                'category' => 'cwv',
                'short_definition' => __( 'Mide la capacidad de respuesta de la página a las interacciones del usuario (ideal: <200ms).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El INP evalúa la latencia de todas las interacciones del usuario (clics, toques, teclas) durante la visita y reporta la peor (o casi peor) interacción.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'web.dev INP',
                'source_url' => 'https://web.dev/inp/',
                'why_it_matters' => __( 'Sustituye al FID como métrica Core Web Vital. Un INP alto significa que la página se siente lenta y poco responsiva al interactuar con ella.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[INP de 120ms — página responde instantáneamente a clics y taps]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[INP de 450ms — retraso notable al hacer clic en botones o menús]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Divide tareas largas de JavaScript, evita listeners de eventos pesados y pospón trabajo no crítico con requestIdleCallback.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 13. EEAT — cobertura extendida
            // ==========================================
            'eeat_author_bio' => [
                'name' => __( 'Biografía de autor', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la presencia de un bloque de perfil o biografía del autor del contenido.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Una biografía de autor visible aporta credenciales, experiencia y transparencia sobre quién escribe, reforzando directamente el pilar de Expertise en E-E-A-T.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Quality Rater Guidelines - Author Transparency',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'Google valora que los lectores sepan quién ha escrito el contenido, especialmente en temáticas YMYL (salud, finanzas, legal).', 'baloa-structure-auditor-seo' ),
                'example_good' => '<div class="author-bio">Escrito por <a href="/autor/maria">María García</a>, especialista SEO con 8 años de experiencia.</div>',
                'example_bad' => __( '[El artículo no muestra ninguna biografía ni información del autor]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade un bloque de biografía al final de tus artículos con nombre, foto, especialidad y enlace al perfil del autor.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_first_hand' => [
                'name' => __( 'Lenguaje de experiencia de primera mano', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Detecta si el contenido muestra experiencia directa con el tema tratado.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Analiza el uso de frases y construcciones lingüísticas que denotan experiencia personal y conocimiento práctico directo, no solo información reciclada.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Helpful Content System',
                'source_url' => 'https://developers.google.com/search/updates/helpful-content-update',
                'why_it_matters' => __( 'Google prioriza contenido escrito por personas con experiencia real en el tema. El lenguaje impersonal o genérico puede ser señal de contenido generado sin expertise.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '"Tras 5 años gestionando campañas SEO para eCommerce, he comprobado que..."', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '"El SEO es importante para los negocios online y debe ser considerado..." (vago, sin experiencia)', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Incluye ejemplos concretos de tu experiencia, datos propios y un tono personal que refleje conocimiento práctico real.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_review_signals' => [
                'name' => __( 'Señales de reseñas y testimonios', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Detecta elementos de prueba social como testimonios, valoraciones o menciones de clientes.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las reseñas auténticas y testimonios verificables refuerzan la credibilidad percibida del sitio y del contenido, impactando positivamente en la señal de Trust de E-E-A-T.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Quality Guidelines - Reputation & Trust',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'Los sitios con evidencia de satisfacción real de usuarios o clientes son considerados más confiables por los algoritmos de calidad de Google.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '"[Nombre Cliente]: Excelente servicio, nuestro tráfico orgánico creció un 200% en 6 meses."', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[El artículo no contiene testimonios, casos de éxito ni menciones verificables de clientes]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Incluye reseñas verificables de clientes, casos de éxito concretos con datos o testimonios en video.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_trusted_citations' => [
                'name' => __( 'Citas a fuentes de confianza', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la presencia de enlaces externos a dominios de autoridad y fuentes primarias.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Citar fuentes oficiales, estudios académicos y referencias verificables demuestra rigor y sustenta las afirmaciones del contenido con evidencia externa objetiva.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google E-E-A-T Quality Evaluator Guidelines',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'Respaldar tus afirmaciones con fuentes externas de calidad construye autoridad y reduce la percepción de contenido especulativo o no verificado.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="https://developers.google.com/search/docs/fundamentals/seo-starter-guide">Google SEO Starter Guide</a>',
                'example_bad' => __( '[El artículo no contiene enlaces a fuentes externas de autoridad verificable]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade enlaces a fuentes primarias, estudios oficiales o documentación técnica que respalden tus afirmaciones clave.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_content_depth' => [
                'name' => __( 'Profundidad del contenido', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Mide si el artículo tiene la extensión y subestructura necesarias para cubrir el tema.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Evalúa la cantidad de palabras y subencabezados para determinar si el contenido ofrece una cobertura temática exhaustiva o es superficial.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Backlinko - Content Depth Study',
                'source_url' => 'https://backlinko.com/long-form-content',
                'why_it_matters' => __( 'El contenido profundo y bien estructurado tiende a posicionar mejor porque cubre el tema de forma completa, respondiendo a más intenciones de búsqueda.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[Artículo de +800 palabras con 6 subencabezados H2 que cubren todos los aspectos del tema]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[Artículo de 200 palabras con un solo párrafo genérico sin estructura]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Expande el artículo añadiendo secciones con subencabezados que cubran aspectos relacionados del tema principal.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_author_schema' => [
                'name' => __( 'Schema de autoría', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica que el marcado Schema incluya información de autor (Person u Organization).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El Schema de tipo Person u Organization dentro de los datos estructurados identifica formalmente al autor o entidad responsable del contenido, reforzando la transparencia y autoría.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Schema.org Person / Organization types',
                'source_url' => 'https://schema.org/Person',
                'why_it_matters' => __( 'Google utiliza el marcado de autor para asociar contenido con entidades verificadas en su Knowledge Graph, potenciando la autoridad temática.', 'baloa-structure-auditor-seo' ),
                'example_good' => '{"@type":"Person","name":"María García","url":"/autor/maria","sameAs":["https://linkedin.com/in/maria"]}',
                'example_bad' => __( '[El Schema no incluye información de autor ni entidad responsable del contenido]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade el tipo Person u Organization en tu JSON-LD con nombre, url y enlaces sameAs a perfiles verificados.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_sameas_links' => [
                'name' => __( 'Enlaces sameAs en Schema', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la presencia de enlaces sameAs a perfiles sociales verificados en el Schema.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La propiedad sameAs en Schema.org establece conexiones verificables entre la entidad del sitio y sus perfiles oficiales en redes sociales y plataformas de autoridad.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Schema.org sameAs property',
                'source_url' => 'https://schema.org/sameAs',
                'why_it_matters' => __( 'Los enlaces sameAs ayudan a Google a consolidar la identidad digital de la entidad, reduciendo ambigüedad y fortaleciendo las señales E-E-A-T.', 'baloa-structure-auditor-seo' ),
                'example_good' => '"sameAs":["https://linkedin.com/company/ejemplo","https://twitter.com/ejemplo"]',
                'example_bad' => __( '[El Schema no contiene enlaces sameAs a redes sociales o plataformas verificadas]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade enlaces sameAs a tus perfiles oficiales de LinkedIn, Twitter/X, YouTube, Wikipedia y otras plataformas verificadas.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_contact_linked' => [
                'name' => __( 'Enlace a página de contacto', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la presencia de un enlace a la página de contacto en el sitio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Una página de contacto accesible demuestra transparencia operativa y permite a usuarios y evaluadores verificar la legitimidad del sitio.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Quality Rater Guidelines - Contact Information',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'Los sitios sin información de contacto clara son considerados menos confiables, especialmente para negocios y contenido YMYL.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="/contacto">Contacto</a> o <a href="mailto:info@ejemplo.com">info@ejemplo.com</a>',
                'example_bad' => __( '[No hay enlace visible a página de contacto ni dirección de email en el sitio]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade un enlace a tu página de contacto en el menú principal o en el footer del sitio.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_privacy_linked' => [
                'name' => __( 'Enlace a política de privacidad', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica la presencia de un enlace a la política de privacidad o aviso legal.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La página de política de privacidad es un requisito legal en la mayoría de jurisdicciones y demuestra compromiso con la protección de datos del usuario.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'GDPR / CCPA Compliance Guidelines',
                'source_url' => 'https://gdpr.eu/privacy-notice/',
                'why_it_matters' => __( 'Google favorece sitios que cumplen con normativas de privacidad y transparencia. Su ausencia puede perjudicar la confianza algorítmica.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="/politica-privacidad">Política de Privacidad</a>',
                'example_bad' => __( '[No se detecta enlace a política de privacidad ni aviso legal en el sitio]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Crea una página de política de privacidad y enlázala desde el footer de tu sitio.', 'baloa-structure-auditor-seo' )
            ],
            'eeat_https' => [
                'name' => __( 'Conexión segura HTTPS', 'baloa-structure-auditor-seo' ),
                'category' => 'eeat',
                'short_definition' => __( 'Verifica que el sitio se sirva mediante protocolo HTTPS con certificado SSL válido.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'HTTPS cifra la comunicación entre el navegador y el servidor, protegiendo los datos del usuario. Es un factor de ranking confirmado por Google desde 2014.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - HTTPS as ranking signal',
                'source_url' => 'https://developers.google.com/search/blog/2014/08/https-as-ranking-signal',
                'why_it_matters' => __( 'Los sitios sin HTTPS son marcados como "No seguros" por los navegadores y pueden ser penalizados en el ranking, además de perder la confianza del usuario.', 'baloa-structure-auditor-seo' ),
                'example_good' => 'https://ejemplo.com (candado verde en el navegador)',
                'example_bad' => 'http://ejemplo.com (marcado como "No seguro")',
                'recommendation' => __( 'Instala un certificado SSL en tu hosting y configura la redirección 301 de HTTP a HTTPS.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 14. ENLACES — cobertura extendida
            // ==========================================
            'links_internal_count' => [
                'name' => __( 'Cantidad de enlaces internos', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Mide el número de enlaces que apuntan a otras páginas dentro del mismo dominio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los enlaces internos conectan las páginas de tu sitio entre sí, distribuyendo la autoridad de página (link juice) y ayudando a los usuarios y crawlers a navegar tu contenido.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Internal Links',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/links-crawlable',
                'why_it_matters' => __( 'Una red de enlaces internos sólida ayuda a Google a descubrir, rastrear e indexar tus páginas, además de establecer jerarquía temática.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="/guia-seo-avanzada">Guía SEO avanzada</a> (enlace contextual a contenido relacionado)',
                'example_bad' => __( '[Página sin ningún enlace interno — contenido aislado]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade al menos 3 enlaces internos contextuales a otras páginas relevantes de tu sitio.', 'baloa-structure-auditor-seo' )
            ],
            'links_internal_nofollow' => [
                'name' => __( 'Enlaces internos con nofollow', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Detecta enlaces internos que tienen el atributo rel="nofollow".', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El atributo nofollow indica a los buscadores que no sigan ni transfieran autoridad a través de ese enlace. En enlaces internos, su uso generalizado puede bloquear el flujo de link juice dentro del sitio.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Qualify outbound links',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/qualify-outbound-links',
                'why_it_matters' => __( 'Los nofollow en enlaces internos impiden que Google distribuya la autoridad entre tus páginas, debilitando la estructura de enlazado interno.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="/contacto">Contacto</a> (sin nofollow)',
                'example_bad' => '<a href="/contacto" rel="nofollow">Contacto</a> (nofollow innecesario en enlace interno)',
                'recommendation' => __( 'Elimina el atributo nofollow de los enlaces internos, a menos que apunten a páginas que no quieres indexar.', 'baloa-structure-auditor-seo' )
            ],
            'links_external_count' => [
                'name' => __( 'Enlaces externos', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Mide la presencia de enlaces a dominios externos como citas y referencias.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los enlaces externos a fuentes de autoridad demuestran que tu contenido está respaldado por referencias verificables, lo cual es especialmente importante para contenido YMYL.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Quality Guidelines - Citations',
                'source_url' => 'https://developers.google.com/search/docs/fundamentals/creating-helpful-content',
                'why_it_matters' => __( 'Citar fuentes externas de calidad refuerza la credibilidad del contenido y puede mejorar las señales E-E-A-T.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="https://developers.google.com/search/docs" target="_blank" rel="nofollow noopener">Google Search Docs</a>',
                'example_bad' => __( '[Artículo sin enlaces a fuentes externas — contenido aislado sin referencias]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade enlaces externos a fuentes de autoridad que respalden tus afirmaciones, usando rel="nofollow noopener" o rel="noreferrer".', 'baloa-structure-auditor-seo' )
            ],
            'links_no_anchor_text' => [
                'name' => __( 'Enlaces sin texto ancla', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Detecta enlaces que no tienen texto descriptivo (anchor text vacío o genérico).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El texto ancla es el texto visible y clickeable de un enlace. Proporciona contexto tanto a usuarios como a buscadores sobre el contenido de la página de destino.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Link best practices',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/links-crawlable',
                'why_it_matters' => __( 'Los enlaces sin texto ancla o con texto genérico ("clic aquí") no aportan señales semánticas a Google y degradan la accesibilidad.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="/guia-seo">Guía completa de SEO para principiantes</a>',
                'example_bad' => '<a href="/guia-seo">clic aquí</a> o <a href="/guia-seo"></a>',
                'recommendation' => __( 'Reemplaza los textos ancla genéricos por descripciones precisas del contenido de destino.', 'baloa-structure-auditor-seo' )
            ],
            'links_canonical' => [
                'name' => __( 'Etiqueta Canonical en enlaces', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Verifica que el canonical link sea correcto y auto-referencial.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La etiqueta canonical indica a los buscadores cuál es la URL canónica preferida para indexar la página, previniendo problemas de contenido duplicado.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Search Central - Canonicalization',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/canonicalization',
                'why_it_matters' => __( 'Un canonical mal configurado (apuntando a otra URL) puede causar que Google indexe la URL equivocada o ignore tu página.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<link rel="canonical" href="/pagina-ejemplo/">',
                'example_bad' => '<link rel="canonical" href="/otra-pagina-diferente/"> (canonical apunta a URL distinta)',
                'recommendation' => __( 'Asegúrate de que cada página tenga un canonical auto-referencial que apunte a su propia URL canónica.', 'baloa-structure-auditor-seo' )
            ],
            'links_redirect_check' => [
                'name' => __( 'Enlaces con redirección', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Identifica enlaces externos que responden con redirecciones HTTP 3xx.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las redirecciones añaden latencia y pueden confundir a los crawlers. Aunque a veces son necesarias, es preferible enlazar directamente a la URL final.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'W3C HTTP Redirect Guidelines',
                'source_url' => 'https://www.w3.org/Protocols/rfc2616/rfc2616-sec10.html',
                'why_it_matters' => __( 'Los enlaces que pasan por redirecciones pierden parte del link juice y ralentizan la experiencia del usuario.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="https://ejemplo.com/pagina-final">Enlace directo</a>',
                'example_bad' => '<a href="https://ejemplo.com/pagina-antigua">Enlace a URL que redirige 301</a>',
                'recommendation' => __( 'Actualiza los enlaces para que apunten directamente a la URL final (después de la redirección).', 'baloa-structure-auditor-seo' )
            ],
            'links_timeout_check' => [
                'name' => __( 'Enlaces con timeout', 'baloa-structure-auditor-seo' ),
                'category' => 'links',
                'short_definition' => __( 'Detecta enlaces externos cuyo servidor no responde en un tiempo razonable.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Cuando un enlace externo tarda demasiado en responder, puede indicar que el sitio de destino tiene problemas de rendimiento, está caído o ya no existe.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Google Web Performance Guidelines',
                'source_url' => 'https://developers.google.com/speed/docs/insights/Server',
                'why_it_matters' => __( 'Los enlaces a sitios con timeout degradan la experiencia del usuario y pueden señalar fuentes no confiables o desactualizadas.', 'baloa-structure-auditor-seo' ),
                'example_good' => '<a href="https://ejemplo.com">Enlace a sitio activo y rápido</a>',
                'example_bad' => '<a href="https://ejemplo-caido.com">Enlace a servidor que no responde</a>',
                'recommendation' => __( 'Verifica manualmente el enlace y sustitúyelo por una fuente activa o elimínalo si ya no existe.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 15. LLMS CHECKER — calidad del llms.txt
            // ==========================================
            'llms_has_h1' => [
                'name' => __( 'llms.txt: título principal', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica que el archivo llms.txt contenga un título principal (H1 en Markdown).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El estándar llms.txt requiere que el archivo comience con un título de nivel 1 (# Título) que identifique el sitio de forma clara para los agentes de IA.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org Specification',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'El título H1 es el primer elemento que los LLMs procesan para entender el propósito y temática de tu sitio.', 'baloa-structure-auditor-seo' ),
                'example_good' => '# Sitio de Documentación Técnica y Tutoriales',
                'example_bad' => __( '[El llms.txt no tiene título H1 — falta la línea que empieza con #]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade una línea con # Nombre del Sitio al inicio de tu llms.txt.', 'baloa-structure-auditor-seo' )
            ],
            'llms_has_description' => [
                'name' => __( 'llms.txt: descripción del sitio', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica que el llms.txt incluya una descripción breve del sitio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La descripción en formato blockquote (>) después del H1 proporciona a los LLMs un resumen conciso del propósito y valor del sitio web.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org Specification',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'Una descripción clara ayuda a los agentes de IA a decidir si tu contenido es relevante para las consultas de los usuarios.', 'baloa-structure-auditor-seo' ),
                'example_good' => '> Documentación técnica, tutoriales prácticos y guías de referencia para desarrolladores web.',
                'example_bad' => __( '[Falta la línea de descripción con > después del título H1]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade una línea con > descripción del sitio después del título H1 en tu llms.txt.', 'baloa-structure-auditor-seo' )
            ],
            'llms_has_sections' => [
                'name' => __( 'llms.txt: secciones estructuradas', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica que el llms.txt contenga secciones organizadas con encabezados H2.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las secciones con encabezados de nivel 2 (## Sección) organizan el mapa del sitio para que los LLMs puedan navegar la estructura de contenido de forma eficiente.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org Specification',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'Un llms.txt sin secciones carece de organización, lo que dificulta que los agentes de IA encuentren información relevante rápidamente.', 'baloa-structure-auditor-seo' ),
                'example_good' => '## Documentación\n- [Guía de inicio](/docs/inicio)\n\n## Tutoriales\n- [SEO para principiantes](/tutoriales/seo)',
                'example_bad' => __( '[El llms.txt no tiene secciones H2 — solo enlaces sueltos sin categorizar]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Organiza tu llms.txt en secciones con ## Encabezado agrupando páginas por temática.', 'baloa-structure-auditor-seo' )
            ],
            'llms_has_links' => [
                'name' => __( 'llms.txt: enlaces a recursos', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica que el llms.txt contenga enlaces en formato Markdown a las páginas del sitio.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los enlaces en formato Markdown (- [Texto](url)) permiten a los LLMs descubrir y acceder al contenido principal del sitio de forma estructurada.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org Specification',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'Sin enlaces, el llms.txt es inútil para los agentes de IA ya que no pueden descubrir el contenido real del sitio.', 'baloa-structure-auditor-seo' ),
                'example_good' => '- [Guía de SEO](/seo-guia)\n- [API Reference](/api)\n- [Blog](/blog)',
                'example_bad' => __( '[El llms.txt no contiene enlaces en formato Markdown]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade enlaces a tus páginas principales usando el formato - [Texto descriptivo](url).', 'baloa-structure-auditor-seo' )
            ],
            'llms_length' => [
                'name' => __( 'llms.txt: longitud del contenido', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica que el llms.txt tenga contenido suficiente (mínimo 50 palabras).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Un llms.txt con muy poco contenido no proporciona suficiente información a los agentes de IA para entender y navegar tu sitio de forma efectiva.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'llms-txt.org Best Practices',
                'source_url' => 'https://llms-txt.org/',
                'why_it_matters' => __( 'Un llms.txt demasiado corto es ignorado por la mayoría de agentes de IA, ya que no aporta valor sobre la estructura del sitio.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '[llms.txt con 200+ palabras cubriendo todas las secciones principales del sitio]', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '[llms.txt con solo 10 palabras — insuficiente para que los LLMs entiendan el sitio]', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Expande tu llms.txt incluyendo más secciones y enlaces para alcanzar al menos 50 palabras de contenido útil.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 16. LEGIBILIDAD — cobertura extendida
            // ==========================================
            'readability_long_sentences' => [
                'name' => __( 'Oraciones excesivamente largas', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Detecta el porcentaje de oraciones que superan las 20 palabras.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las oraciones con más de 20 palabras son más difíciles de procesar para los lectores, especialmente en dispositivos móviles. Se recomienda mantener la mayoría de oraciones por debajo de este umbral.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Plain Language Guidelines - Sentence Length',
                'source_url' => 'https://www.plainlanguage.gov/guidelines/concise/write-short-sentences/',
                'why_it_matters' => __( 'Las oraciones largas fatigan al lector, aumentan la tasa de rebote y dificultan la extracción de fragmentos por parte de los sistemas de IA.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '"El SEO mejora la visibilidad. También atrae tráfico cualificado. Ambos factores impulsan las ventas." (oraciones cortas y directas)', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '"El SEO es una disciplina del marketing digital que mejora la visibilidad de los sitios web en los motores de búsqueda y atrae tráfico cualificado lo cual a su vez impulsa las conversiones y ventas del negocio." (una sola oración de 30+ palabras)', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Divide las oraciones de más de 20 palabras en frases más cortas usando puntos y seguido.', 'baloa-structure-auditor-seo' )
            ],
            'readability_passive_voice' => [
                'name' => __( 'Uso excesivo de voz pasiva', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Mide el porcentaje de oraciones redactadas en voz pasiva (ideal: <10%).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'La voz pasiva invierte el orden natural sujeto-acción, haciendo el texto menos directo y más difícil de procesar. La voz activa es más clara y persuasiva.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Plain Language Guidelines - Active Voice',
                'source_url' => 'https://www.plainlanguage.gov/guidelines/conversational/use-active-voice/',
                'why_it_matters' => __( 'El abuso de la voz pasiva hace que el texto suene impersonal y burocrático, reduciendo el engagement y la retención del lector.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '"El equipo de SEO implementó las mejoras." (voz activa, directa)', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '"Las mejoras fueron implementadas por el equipo de SEO." (voz pasiva, indirecta)', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Reescribe las frases en voz pasiva usando la estructura sujeto + verbo + complemento en voz activa.', 'baloa-structure-auditor-seo' )
            ],
            'readability_transitions' => [
                'name' => __( 'Palabras de transición', 'baloa-structure-auditor-seo' ),
                'category' => 'readability',
                'short_definition' => __( 'Mide el porcentaje de conectores y palabras de transición en el texto (ideal: >30%).', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Las palabras de transición (sin embargo, además, por lo tanto, en consecuencia) conectan ideas y guían al lector a través del texto de forma fluida.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Yoast SEO - Transition Words Analysis',
                'source_url' => 'https://yoast.com/transition-words/',
                'why_it_matters' => __( 'Un bajo porcentaje de transiciones produce texto entrecortado y difícil de seguir. Los lectores y sistemas de IA procesan mejor el contenido con conectores lógicos claros.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( '"El SEO es importante. Sin embargo, no basta con optimizar solo las keywords. Además, necesitas enlaces de calidad y contenido útil."', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( '"El SEO es importante. Optimiza keywords. Consigue enlaces. Escribe contenido." (texto entrecortado sin conectores lógicos)', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Añade conectores lógicos (sin embargo, por lo tanto, además, en primer lugar) entre tus ideas para mejorar la fluidez.', 'baloa-structure-auditor-seo' )
            ],

            // ==========================================
            // 17. PRO INFO — checks informativos de extensión
            // ==========================================
            'aeo_advanced_suggestions' => [
                'name' => __( 'Sugerencias AEO avanzadas (PRO)', 'baloa-structure-auditor-seo' ),
                'category' => 'aeo',
                'short_definition' => __( 'Indica que el módulo de sugerencias avanzadas de Answer Engine Optimization está activo.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El módulo PRO de AEO proporciona análisis adicional de patrones de pregunta-respuesta, estructura de fragmentos y optimización para motores de respuesta de IA.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Baloa AEO Engine Documentation',
                'source_url' => 'https://tecnicoelho.com',
                'why_it_matters' => __( 'Las sugerencias AEO avanzadas analizan patrones más profundos de tu contenido para maximizar la probabilidad de aparecer en respuestas generativas de IA.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Sugerencias AEO avanzadas procesadas correctamente con el motor PRO.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Motor AEO básico activo — actualiza a PRO para análisis avanzado de patrones.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Revisa las sugerencias AEO adicionales en la pestaña de AEO/Contenido del dashboard.', 'baloa-structure-auditor-seo' )
            ],
            'llms_pro_generator' => [
                'name' => __( 'Generador llms.txt dinámico (PRO)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Indica que el generador dinámico de archivos llms.txt está activo en modo PRO.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El generador PRO de llms.txt mantiene actualizado automáticamente el archivo y monitorea nuevos AI crawlers para incluirlos en las reglas de acceso.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Baloa GEO Engine Documentation',
                'source_url' => 'https://tecnicoelho.com',
                'why_it_matters' => __( 'Mantener el llms.txt actualizado automáticamente asegura que los agentes de IA siempre tengan acceso a la estructura más reciente de tu sitio.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Generador llms.txt PRO activo — contenido actualizado automáticamente.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Modo básico — actualiza a PRO para generación y monitoreo automático de llms.txt.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Configura el generador automático en Ajustes > GEO / LLMs para mantener tu llms.txt siempre actualizado.', 'baloa-structure-auditor-seo' )
            ],
            'geo_generative_simulator' => [
                'name' => __( 'Simulador de visibilidad generativa (PRO)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Indica que el simulador de visibilidad en motores generativos de IA está activo.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'El simulador PRO evalúa cómo los motores generativos (Google SGE/AI Overviews, ChatGPT, Claude) interpretarían y presentarían tu contenido en sus respuestas.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Baloa GEO Simulator Documentation',
                'source_url' => 'https://tecnicoelho.com',
                'why_it_matters' => __( 'Entender cómo tu contenido es interpretado por motores generativos te permite optimizarlo para maximizar la visibilidad en estos nuevos canales de tráfico.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Simulador generativo activo — analizando visibilidad en Google SGE, ChatGPT y Claude.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Simulador no disponible en modo básico.', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Activa el simulador generativo en Ajustes > GEO / LLMs para evaluar tu visibilidad en motores de IA.', 'baloa-structure-auditor-seo' )
            ],
            'ai_token_efficiency' => [
                'name' => __( 'Eficiencia de tokens y densidad de contenido para LLMs', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Mide la proporción de texto sustantivo frente al código HTML circundante para ingesta por modelos de lenguaje.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Los rastreadores de IA pagan un alto costo computacional por cada token de HTML redundante (divs anidados, estilos inline, scripts y SVG). Un ratio de texto útil mayor al 15% asegura que el contenido sea indexado sin truncarse en la ventana de contexto.', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Cloudflare AI Readiness & Context Window Optimization',
                'source_url' => 'https://blog.cloudflare.com/ai-audit/',
                'why_it_matters' => __( 'Páginas con demasiado Token Bloat suelen ser ignoradas o recortadas por los agentes de IA debido a límites de contexto y costos de inferencia.', 'baloa-structure-auditor-seo' ),
                'example_good' => __( 'Página con 20% de texto sustantivo o con negociación de contenido Markdown habilitada.', 'baloa-structure-auditor-seo' ),
                'example_bad' => __( 'Página de 300KB de HTML con apenas 100 palabras de contenido útil (<2% de texto real).', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Reduce la profundidad del DOM o activa el servicio de negociación Markdown del plugin para servir respuestas semánticas directas a rastreadores de IA.', 'baloa-structure-auditor-seo' )
            ],
            'ai_entity_grounding' => [
                'name' => __( 'Desambiguación de entidad para IA (Knowledge Graph)', 'baloa-structure-auditor-seo' ),
                'category' => 'llms',
                'short_definition' => __( 'Verifica la presencia de @id y enlaces sameAs en los datos estructurados para anclar la entidad en el Knowledge Graph.', 'baloa-structure-auditor-seo' ),
                'full_definition' => __( 'Para que un modelo generativo cite a tu empresa, autor o producto de manera inequívoca y sin alucinaciones, requiere un identificador unívoco (@id) y enlaces canónicos (sameAs hacia Wikidata, Wikipedia o perfiles oficiales).', 'baloa-structure-auditor-seo' ),
                'source_name' => 'Schema.org & Google Knowledge Graph Guidelines',
                'source_url' => 'https://schema.org/sameAs',
                'why_it_matters' => __( 'Sin desambiguación de entidad, los LLMs pueden atribuir citas a competidores o confundir tu negocio con otra entidad homónima.', 'baloa-structure-auditor-seo' ),
                'example_good' => '{"@context": "https://schema.org", "@type": "Organization", "@id": "https://example.com/#org", "sameAs": ["https://www.wikidata.org/wiki/Q12345"]}',
                'example_bad' => '{"@type": "Organization", "name": "Mi Empresa"}',
                'recommendation' => __( 'Configura enlaces sameAs y un @id canónico en el generador de Schema JSON-LD de Baloa.', 'baloa-structure-auditor-seo' )
            ]
        ];

        // Ensure we support the full list by auto-filling default representations for missing ones
        // or letting developers extend/filter the array using a WordPress filter.
        self::$terms = apply_filters( 'baloa_structure_auditor_seo_bookman_terms', $raw_terms );

        return self::$terms;
    }

    /**
     * Get details of a single term by ID.
     */
    public static function get_term( string $id ): ?array {
        $terms = self::get_terms();
        if ( isset( $terms[ $id ] ) ) {
            $term = $terms[ $id ];
            $term['id'] = $id;
            return $term;
        }

        return self::get_dynamic_term_fallback( $id );
    }

    /**
     * Resolve dynamic crawler, schema or heading fallback terms.
     */
    private static function resolve_crawler_or_schema_term( string $id ): ?array {
        if ( str_starts_with( $id, 'crawler_allowed_' ) ) {
            $bot = ucwords( str_replace( 'crawler_allowed_', '', $id ) );
            return [
                'id' => $id,
                'name' => sprintf( 'Crawler de IA permitido: %s', $bot ),
                'category' => 'llms',
                'short_definition' => sprintf( 'Comprueba si se permite al rastreador de IA "%s" indexar tu web.', $bot ),
                'full_definition' => sprintf( 'Este bot corresponde al crawler automatizado que utiliza la empresa de inteligencia artificial para recabar datos con los que responder a sus usuarios. Permitir este bot ayuda a aparecer en sus fuentes.', $bot ),
                'source_name' => 'Robots.txt Specifications',
                'source_url' => 'https://developers.google.com/search/docs/crawling-indexing/robots/intro',
                'why_it_matters' => __( 'Los buscadores generativos de IA necesitan leer el contenido de tu web para citarte. Si los bloqueas en el archivo robots.txt, pierdes toda presencia en sus chats.', 'baloa-structure-auditor-seo' ),
                'example_good' => "User-agent: *\nAllow: /",
                'example_bad' => sprintf( "User-agent: %s\nDisallow: /", $bot ),
                'recommendation' => __( 'Asegúrate de no bloquear este bot en las directivas de tu archivo robots.txt.', 'baloa-structure-auditor-seo' )
            ];
        }

        if ( str_starts_with( $id, 'schema_field_' ) ) {
            $parts = explode( '_', $id );
            $field = end( $parts );
            $is_url = ( $field === 'url' );
            return [
                'id' => $id,
                'name' => sprintf( 'Propiedad Schema recomendada: %s', $field ),
                'category' => 'schema',
                'short_definition' => $is_url
                    ? 'Comprueba que la entidad Schema incluya la URL canónica de la página analizada.'
                    : sprintf( 'Comprueba si tu bloque de marcado Schema incluye el campo recomendado "%s".', $field ),
                'full_definition' => $is_url
                    ? 'La propiedad "url" es el identificador canónico en Schema.org. Enlaza la entidad estructurada con la dirección web oficial accesible.'
                    : sprintf( 'Schema.org define campos recomendados para cada tipo de entidad. La propiedad "%s" es recomendada para enriquecer el contexto del objeto.', $field ),
                'source_name' => 'Schema.org Specifications',
                'source_url' => $is_url ? 'https://schema.org/url' : 'https://schema.org',
                'why_it_matters' => $is_url
                    ? __( 'Sin la propiedad "url", los motores de búsqueda y las IAs no pueden asociar de forma unívoca la entidad a la URL de tu sitio web.', 'baloa-structure-auditor-seo' )
                    : __( 'Tener esquemas completos incrementa notablemente la elegibilidad para obtener fragmentos enriquecidos (Rich Results) en Google y previene advertencias críticas en Search Console.', 'baloa-structure-auditor-seo' ),
                'example_good' => $is_url ? '"url": "https://tudominio.com/pagina"' : sprintf( "\"%s\": \"Valor válido descriptivo\"", $field ),
                'example_bad' => sprintf( "[La propiedad \"%s\" está completamente omitida en el objeto JSON-LD]", $field ),
                'recommendation' => $is_url
                    ? __( 'Añade `"url": "https://tudominio.com/..."` dentro del bloque JSON-LD de la entidad para vincularla formalmente con la web.', 'baloa-structure-auditor-seo' )
                    : __( 'Añade esta propiedad con información verídica a tus datos estructurados JSON-LD.', 'baloa-structure-auditor-seo' )
            ];
        }

        if ( str_starts_with( $id, 'heading_order_' ) ) {
            $order_term = self::get_term( 'heading_order' );
            if ( $order_term ) {
                $order_term['name'] .= ' (Salto #' . substr( $id, 14 ) . ')';
                return $order_term;
            }
        }

        return null;
    }

    /**
     * Resolve dynamic meta tags, twitter or CWV fallback terms.
     */
    private static function resolve_meta_or_cwv_term( string $id ): ?array {
        if ( str_starts_with( $id, 'og_og_' ) ) {
            $prop_name = str_replace( 'og_og_', 'og:', $id );
            return [
                'id' => $id,
                'name' => sprintf( 'Propiedad Open Graph: %s', $prop_name ),
                'category' => 'metatags',
                'short_definition' => sprintf( 'Verifica que la meta etiqueta Open Graph "%s" esté presente con valor válido.', $prop_name ),
                'full_definition' => sprintf( 'La propiedad "%s" es parte del protocolo Open Graph que controla cómo se muestra tu página al compartirla en Facebook, LinkedIn, WhatsApp y otras plataformas.', $prop_name ),
                'source_name' => 'Open Graph Protocol',
                'source_url' => 'https://ogp.me/',
                'why_it_matters' => __( 'Cada propiedad Open Graph enriquece la vista previa social de tu contenido, mejorando el CTR en redes.', 'baloa-structure-auditor-seo' ),
                'example_good' => sprintf( '<meta property="%s" content="Título optimizado para redes sociales">', $prop_name ),
                'example_bad' => sprintf( '[Falta la meta etiqueta "%s" en el <head>]', $prop_name ),
                'recommendation' => sprintf( 'Añade <meta property="%s" content="..."> en el <head> de tu página.', $prop_name ),
            ];
        }

        if ( preg_match( '/^twitter_(title|description|image)$/', $id ) ) {
            $prop_name = 'twitter:' . substr( $id, 8 );
            return [
                'id' => $id,
                'name' => sprintf( 'Etiqueta Twitter: %s', $prop_name ),
                'category' => 'metatags',
                'short_definition' => sprintf( 'Verifica la presencia de la meta etiqueta "%s" para Twitter Cards.', $prop_name ),
                'full_definition' => sprintf( 'La etiqueta "%s" complementa la Twitter Card y permite a X/Twitter mostrar una vista previa atractiva de tu contenido.', $prop_name ),
                'source_name' => 'Twitter Developer Docs',
                'source_url' => 'https://developer.twitter.com/en/docs/twitter-for-websites/cards/overview/markup',
                'why_it_matters' => __( 'Cada etiqueta Twitter adicional enriquece la vista previa y aumenta los clics desde X/Twitter.', 'baloa-structure-auditor-seo' ),
                'example_good' => sprintf( '<meta name="%s" content="Título para X/Twitter">', $prop_name ),
                'example_bad' => sprintf( '[Falta la meta etiqueta "%s" en el <head>]', $prop_name ),
                'recommendation' => sprintf( 'Añade <meta name="%s" content="..."> en el <head>.', $prop_name ),
            ];
        }

        if ( str_starts_with( $id, 'cwv_cat_' ) ) {
            $cat_name = ucwords( str_replace( '_', ' ', substr( $id, 8 ) ) );
            return [
                'id' => $id,
                'name' => sprintf( 'Categoría Lighthouse: %s', $cat_name ),
                'category' => 'cwv',
                'short_definition' => sprintf( 'Puntuación de la auditoría Lighthouse en la categoría "%s" (escala 0-100).', $cat_name ),
                'full_definition' => sprintf( 'Google Lighthouse evalúa la página en la categoría "%s" analizando múltiples métricas y buenas prácticas. Una puntuación ≥90 es excelente.', $cat_name ),
                'source_name' => 'Google Lighthouse Documentation',
                'source_url' => 'https://developer.chrome.com/docs/lighthouse/overview/',
                'why_it_matters' => __( 'Las puntuaciones Lighthouse son utilizadas por Google como señales de calidad para el ranking. Categorías por debajo de 50 pueden penalizar el posicionamiento.', 'baloa-structure-auditor-seo' ),
                'example_good' => sprintf( '%s: 95/100 (Excelente)', $cat_name ),
                'example_bad' => sprintf( '%s: 35/100 (Deficiente)', $cat_name ),
                'recommendation' => sprintf( 'Revisa las recomendaciones específicas de Lighthouse para la categoría "%s" y aplica las mejoras sugeridas.', $cat_name ),
            ];
        }

        return null;
    }

    /**
     * Fallback for dynamic keys (like crawler_allowed_*, schema_field_*, schema_complete_*).
     */
    private static function get_dynamic_term_fallback( string $id ): ?array {
        return self::resolve_crawler_or_schema_term( $id ) ?? self::resolve_meta_or_cwv_term( $id );
    }

    /**
     * Get Bookman data enriched for recommendation generation.
     * Returns only terms that match the given check IDs.
     *
     * @param string[] $check_ids Array of failed check IDs.
     * @return array Matching terms with full recommendation data.
     */
    public static function get_recommendations_for_checks( array $check_ids ): array {
        $result = [];
        foreach ( $check_ids as $id ) {
            $term = self::get_term( $id );
            if ( $term ) {
                $result[ $id ] = $term;
            }
        }
        return $result;
    }
}
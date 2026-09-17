<?php
declare(strict_types=1);


namespace BaloaStructureAuditorSEO\Core;

if ( ! defined( 'ABSPATH' ) ) exit;

class CheckCatalog {
    public static function present( array $check ): ?array {
        $id       = (string) ( $check['id'] ?? '' );
        $severity = (string) ( $check['severity'] ?? '' );
        $context  = is_array( $check['context'] ?? null ) ? $check['context'] : [];

        if ( $id === '' ) return null;

        // Dynamic structural check: heading order skip (heading_order_0, heading_order_1...)
        if ( 'heading_order' === SnippetExtractor::normalize_id( $id ) ) {
            return self::present_heading_order( $check, $context );
        }

        $schema_prefix = self::present_schema_prefix( $id, $context );
        if ( $schema_prefix !== null ) {
            return $schema_prefix;
        }

        $from_bookman = self::present_from_bookman( $id, $severity, $check );
        if ( $from_bookman !== null ) {
            return $from_bookman;
        }

        return match ( $id ) {
            'single_body' => self::present_single_body( $severity, $context ),
            'single_h1' => self::present_single_h1( $severity, $context ),
            'heading_hierarchy' => self::present_heading_hierarchy( $severity, $context ),
            'has_footer' => self::present_has_footer( $severity, $context ),
            'has_main' => self::present_has_main( $severity, $context ),
            'semantic_tags' => self::present_semantic_tags( $severity, $context ),
            'has_paragraphs' => self::present_has_paragraphs( $severity, $context ),
            'article_in_section' => [
                'title'   => __('Semantic content grouping', 'baloa-structure-auditor-seo'),
                'problem' => __('<article> inside <section> detected.', 'baloa-structure-auditor-seo'),
                'why'     => __('Semantic grouping improves structure for accessibility, crawling, and AI extraction.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ],

            'meta_title' => self::present_meta_title( $severity, $context ),
            'meta_description' => self::present_meta_description( $severity, $context ),
            'meta_canonical' => self::present_meta_canonical( $severity, $context ),
            'meta_robots' => self::present_meta_robots( $severity, $context ),
            'meta_viewport' => self::present_meta_viewport( $severity, $context ),
            'og_incomplete' => self::present_og_incomplete( $severity, $context ),
            'twitter_card' => self::present_twitter_card( $severity, $context ),
            'twitter_incomplete' => self::present_twitter_incomplete( $severity, $context ),

            'schema_present' => self::present_schema_present( $severity, $context ),
            'schema_json_ld_valid' => self::present_schema_json_ld_valid( $severity, $context ),
            'schema_microdata' => self::present_schema_microdata( $severity, $context ),
            'ai_crawlers_wildcard_blocked' => self::present_ai_crawlers_wildcard( $severity, $context ),
            'html_dom_depth' => self::present_html_dom_depth( $severity, $context ),
            'html_text_ratio' => self::present_html_text_ratio( $severity, $context ),
            'html_render_blocking' => self::present_html_render_blocking( $severity, $context ),
            'schema_entity_graph' => self::present_schema_entity_graph( $severity, $context ),
            'schema_aeo_presence' => self::present_schema_aeo_presence( $severity, $context ),
            'links_equity_loss' => self::present_links_equity_loss( $severity, $context ),
            'links_anchor_diversity' => self::present_links_anchor_diversity( $severity, $context ),
            'image_cls_prevention' => self::present_image_cls_prevention( $severity, $context ),
            'image_semantic_alt' => self::present_image_semantic_alt( $severity, $context ),
            'meta_ctr_power_words' => self::present_meta_ctr_power_words( $severity, $context ),
            'meta_ctr_cta' => self::present_meta_ctr_cta( $severity, $context ),
            'meta_intent_sync' => self::present_meta_intent_sync( $severity, $context ),
            'readability_ai_chunking' => self::present_readability_ai_chunking( $severity, $context ),
            'readability_gunning_fog' => self::present_readability_gunning_fog( $severity, $context ),
            'aeo_chunkability_score' => self::present_aeo_chunkability_score( $severity, $context ),
            'aeo_unbacked_claims' => self::present_aeo_unbacked_claims( $severity, $context ),
            'aeo_speakable_schema' => self::present_aeo_speakable_schema( $severity, $context ),
            'aeo_fact_tables' => self::present_aeo_fact_tables( $severity, $context ),
            'aeo_smart_sourcing' => self::present_aeo_smart_sourcing( $severity, $context ),
            'content_signals_present' => self::present_content_signals( $severity, $context, $check ),
            'agent_link_headers' => self::present_agent_link_headers( $severity, $context, $check ),
            'markdown_negotiation' => self::present_markdown_negotiation( $severity, $context, $check ),
            default => self::present_unknown( $id, $severity, $context, $check ),
        };
    }

    private static function present_from_bookman( string $id, string $severity, array $check ): ?array {
        $term = \BaloaStructureAuditorSEO\Core\Bookman::get_term( $id );
        if ( ! $term ) {
            return null;
        }

        if ( ! empty( $check['message'] ) ) {
            $problem = $check['message'];
        } elseif ( $severity === 'pass' ) {
            /* translators: %s: Short definition of the term. */
            $problem = sprintf( __( 'Correcto: %s', 'baloa-structure-auditor-seo' ), $term['short_definition'] );
        } else {
            $problem = $term['recommendation'];
        }

        return [
            'title'   => $term['name'],
            'problem' => $problem,
            'why'     => $term['why_it_matters'],
            'how'     => [ $term['recommendation'] ],
        ];
    }

    private static function present_schema_prefix( string $id, array $context ): ?array {
        if ( str_starts_with( $id, 'schema_field_' ) ) {
            $parts = explode( '_', $id );
            $field = (string) ( $context['field'] ?? end( $parts ) );
            $type  = (string) ( $context['type'] ?? 'WebPage' );
            return self::build_schema_field_presentation( $type, $field );
        }
        if ( str_starts_with( $id, 'schema_complete_' ) ) {
            $type = (string) ( $context['type'] ?? 'WebPage' );
            return [
                'title'   => 'Completitud de Schema',
                'problem' => sprintf( 'Schema %s: campos recomendados completos.', $type ),
                'why'     => 'Un bloque Schema completo mejora la elegibilidad para fragmentos enriquecidos.',
                'how'     => [],
            ];
        }
        return null;
    }

    private static function build_schema_field_presentation( string $type, string $field ): array {
        $title = sprintf( 'Propiedad Schema recomendada: %s', $field );
        if ( $field === 'url' ) {
            return [
                'title'   => $title,
                'problem' => sprintf( 'La entidad Schema "%s" no incluye la propiedad "url" (la dirección web canónica de la entidad).', $type ),
                'why'     => 'La propiedad "url" es el identificador canónico en JSON-LD. Permite a Google e IAs vincular la entidad con la web oficial.',
                'how'     => [ sprintf( 'Agrega `"url": "https://tudominio.com%s"` dentro del objeto JSON-LD de la entidad "%s".', ( $type === 'WebPage' ? '/' : '/recurso/' ), $type ) ],
            ];
        }
        return [
            'title'   => $title,
            'problem' => sprintf( 'La entidad Schema "%s" no incluye la propiedad recomendada "%s".', $type, $field ),
            'why'     => 'Completar propiedades recomendadas previene advertencias en Search Console y mejora la indexación de la entidad.',
            'how'     => [ sprintf( 'Añade la propiedad "%s" con su valor correspondiente dentro del objeto JSON-LD de "%s".', $field, $type ) ],
        ];
    }

    private static function present_unknown( string $id, string $severity, array $context, array $check ): array {
        $crawler = self::present_dynamic_crawler( $id, $severity, $context );
        if ( $crawler !== null ) {
            return $crawler;
        }

        $title   = ucwords( str_replace( '_', ' ', $id ) );
        $message = (string) ( $check['message'] ?? $context['message'] ?? '' );
        if ( $message !== '' ) {
            $problem = $message;
        } elseif ( $severity === 'pass' ) {
            /* translators: %s: Title of the check that passed. */
            $problem = sprintf( __( 'El check "%s" se ha superado correctamente.', 'baloa-structure-auditor-seo' ), $title );
        } else {
            /* translators: %s: Title of the check with an issue. */
            $problem = sprintf( __( 'Se detectó un aspecto a mejorar en: %s.', 'baloa-structure-auditor-seo' ), $title );
        }

        return [
            'title'   => $title,
            'problem' => $problem,
            'why'     => __( 'Este elemento forma parte de la auditoría estructural de tu sitio y afecta la visibilidad en buscadores e inteligencia artificial.', 'baloa-structure-auditor-seo' ),
            'how'     => [],
        ];
    }

    private static function present_heading_order( array $check, array $context ): array {
        $expected = 'h2';
        $off_tag  = '';
        $prev_tag = '';
        $text     = '';

        $message = (string) ( $check['message'] ?? '' );
        if ( preg_match( '/<(h[1-6])>\s*after\s*<h([1-6])>/i', $message, $m ) ) {
            $off_tag  = strtolower( $m[1] );
            $prev_tag = 'h' . (int) $m[2];
            $expected = 'h' . ( (int) $m[2] + 1 );
        }
        if ( preg_match( '/[—\-]\s*"?(.*?)"?\s*$/u', $message, $t ) ) {
            $text = trim( $t[1], " \t\n\r\0\x0B\"—”" );
        }

        $problem = ( $off_tag !== '' && $prev_tag !== '' )
            ? sprintf(
                /* translators: 1: offending heading tag, 2: previous heading tag, 3: expected heading tag, 4: heading text */
                __( 'Aparece <%1$s> después de <%2$s> sin un <%3$s> intermedio. Encabezado afectado: «%4$s».', 'baloa-structure-auditor-seo' ),
                $off_tag,
                $prev_tag,
                $expected,
                $text
            )
            : __( 'La secuencia de encabezados salta un nivel (por ejemplo H1 -> H3 sin un H2 intermedio).', 'baloa-structure-auditor-seo' );

        return [
            'title'   => __( 'Orden jerárquico consecutivo (salto de nivel)', 'baloa-structure-auditor-seo' ),
            'problem' => $problem,
            'why'     => __( 'Los buscadores y las IA fragmentan el contenido usando los niveles de encabezado; un salto asocia un subtítulo al contexto equivocado y rompe la jerarquía de entidades.', 'baloa-structure-auditor-seo' ),
            'how'     => [
                __( 'Paso 1 (Localizar): Abre la entrada en el editor de bloques y activa la vista de esquema (icono de lista).', 'baloa-structure-auditor-seo' ),
                /* translators: 1: offending heading tag, 2: expected heading tag */
                sprintf( __( 'Paso 2 (Implementar): Convierte el <%1$s> señalado en <%2$s> para restaurar la secuencia.', 'baloa-structure-auditor-seo' ), $off_tag !== '' ? $off_tag : 'h3', $expected ),
                __( 'Paso 3 (Validar): Re-escanea la URL en el módulo SEO Estructural y confirma que no quedan saltos.', 'baloa-structure-auditor-seo' ),
            ],
        ];
    }

    private static function present_single_body( string $severity, array $context ): array {
        $count = (int) ( $context['count'] ?? 0 );

        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Valid HTML body', 'baloa-structure-auditor-seo'),
                'problem' => __('Exactly one <body> tag was found.', 'baloa-structure-auditor-seo'),
                'why'     => __('Valid HTML reduces crawler confusion and prevents rendering edge cases.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Valid HTML body', 'baloa-structure-auditor-seo'),
            /* translators: %d: Number of body tags found. */
            'problem' => sprintf( __('Found %d <body> tags (should be 1).', 'baloa-structure-auditor-seo'), $count ),
            'why'     => __('Duplicate <body> tags confuse crawlers and AI bots, causing indexing errors and broken rendering on mobile devices.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Edit your theme\'s header.php and footer.php to ensure only ONE <body> opening and closing tag exists across all template files.', 'baloa-structure-auditor-seo'),
                __('If using a page builder (Elementor, Divi), check the theme builder templates for duplicate body wrappers.', 'baloa-structure-auditor-seo'),
                __('Verify your child theme is not accidentally injecting a second <body> via a hook or filter.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_single_h1( string $severity, array $context ): array {
        $count = (int) ( $context['count'] ?? 0 );

        if ( $severity === 'pass' ) {
            $value = (string) ( $context['value'] ?? '' );
            if ( $value !== '' ) {
                /* translators: %s: Title or content of the H1 heading. */
                $problem = sprintf( __('Exactly one <h1> was found: "%s".', 'baloa-structure-auditor-seo'), $value );
            } else {
                $problem = __('Exactly one <h1> was found.', 'baloa-structure-auditor-seo');
            }
            return [
                'title'   => __('Single H1', 'baloa-structure-auditor-seo'),
                'problem' => $problem,
                'why'     => __('The H1 is a primary on-page topic signal used by search engines and AI systems to understand what the page is about.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        if ( $count <= 0 ) {
            $texts = is_array( $context['texts'] ?? null ) ? $context['texts'] : [];
            $sample = ! empty( $texts ) ? ' "' . implode( '", "', array_slice( $texts, 0, 3 ) ) . '"' : '';
            return [
                'title'   => __('Single H1', 'baloa-structure-auditor-seo'),
                'problem' => __('No <h1> heading was found on the page.', 'baloa-structure-auditor-seo'),
                'why'     => __('Without a clear main heading, relevance signals are weaker and it is harder for crawlers and AI to summarize the page.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('In your WordPress editor, set the main title block to "Heading 1" (H1) level.', 'baloa-structure-auditor-seo'),
                    __('If using a theme that hides the H1, edit single.php or page.php and add: <h1><?php the_title(); ?></h1>.', 'baloa-structure-auditor-seo'),
                    __('Use <h2>/<h3> for section headings inside the content, not additional <h1> tags.', 'baloa-structure-auditor-seo'),
                ],
            ];
        }

        $texts = is_array( $context['texts'] ?? null ) ? $context['texts'] : [];
        $sample = ! empty( $texts ) ? ': "' . implode( '", "', array_slice( $texts, 0, 3 ) ) . '"' : '';
        return [
            'title'   => __('Single H1', 'baloa-structure-auditor-seo'),
            /* translators: 1: Number of H1 tags found. 2: Sample of H1 texts. */
            'problem' => sprintf( __('Found %1$d <h1> tags%2$s (should be 1).', 'baloa-structure-auditor-seo'), $count, $sample ),
            'why'     => __('Multiple H1 tags dilute topic focus. Search engines and AI struggle to determine the primary topic of your page.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Keep one <h1> for the main page title only.', 'baloa-structure-auditor-seo'),
                __('Convert other H1 tags into <h2> or <h3> depending on the hierarchy: edit the heading block in WordPress and select a lower level.', 'baloa-structure-auditor-seo'),
                __('In your theme\'s single.php, check that only the post title outputs as H1, not widget titles or logo text.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_heading_hierarchy( string $severity, array $context ): array {
        if ( $severity === 'pass' ) {
            $count = (int) ( $context['h2_count'] ?? 0 );
            return [
                'title'   => __('Heading hierarchy', 'baloa-structure-auditor-seo'),
                /* translators: %d: Number of H2 headings detected. */
                'problem' => sprintf( __('<h2> headings detected (%d).', 'baloa-structure-auditor-seo'), $count ),
                'why'     => __('A logical hierarchy helps crawlers and AI segment content into understandable sections.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        $h3_count = (int) ( $context['h3_count'] ?? 0 );
        return [
            'title'   => __('Heading hierarchy', 'baloa-structure-auditor-seo'),
            'problem' => $h3_count > 0
                ? __('There are <h3> headings without any preceding <h2> headings (broken hierarchy).', 'baloa-structure-auditor-seo')
                : __('Heading hierarchy has issues.', 'baloa-structure-auditor-seo'),
            'why'     => __('Skipping heading levels reduces structural clarity, which can harm SEO and AI extraction.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Structure headings in order: h1 Ã¢â€ â€™ h2 Ã¢â€ â€™ h3 without skipping levels.', 'baloa-structure-auditor-seo'),
                __('If you need a sub-section under an H1, start with an H2.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_has_footer( string $severity, array $context ): array {
        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Semantic footer', 'baloa-structure-auditor-seo'),
                'problem' => __('A <footer> element was found.', 'baloa-structure-auditor-seo'),
                'why'     => __('Semantic landmarks improve accessibility and document structure for crawlers.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Semantic footer', 'baloa-structure-auditor-seo'),
            'problem' => __('No <footer> element was found.', 'baloa-structure-auditor-seo'),
            'why'     => __('Without semantic landmarks, page structure is less explicit for accessibility tools and crawlers, and footer links may be misinterpreted as main content.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Edit footer.php of your theme: wrap the entire footer area in <footer>...</footer> tags.', 'baloa-structure-auditor-seo'),
                __('If using a page builder, set the footer section container to use the HTML5 semantic tag "Footer" instead of "DIV".', 'baloa-structure-auditor-seo'),
                __('Do NOT wrap the entire <body> content in <footer> — only the bottom section with copyright, legal links, and secondary navigation.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_has_main( string $severity, array $context ): array {
        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Main content landmark', 'baloa-structure-auditor-seo'),
                'problem' => __('A <main> element was found.', 'baloa-structure-auditor-seo'),
                'why'     => __('The <main> landmark helps crawlers and AI identify the primary content versus navigation and boilerplate.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Main content landmark', 'baloa-structure-auditor-seo'),
            'problem' => __('No <main> element was found.', 'baloa-structure-auditor-seo'),
            'why'     => __('When the main content is not clearly delimited, AI and crawlers may misinterpret navigation or footer content as part of the main topic.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Edit your theme\'s header.php: close <header> and open <main> before the content loop.', 'baloa-structure-auditor-seo'),
                __('Edit footer.php: close </main> before opening <footer>.', 'baloa-structure-auditor-seo'),
                __('In page builders (Elementor/Gutenberg): wrap the content blocks in a Container/Group and assign it role="main" or use a semantic HTML5 element.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_semantic_tags( string $severity, array $context ): array {
        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Semantic sections', 'baloa-structure-auditor-seo'),
                'problem' => __('Semantic tags (<section> and/or <article>) were detected.', 'baloa-structure-auditor-seo'),
                'why'     => __('Semantic chunking helps crawlers and AI segment and interpret content more accurately.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Semantic sections', 'baloa-structure-auditor-seo'),
            'problem' => __('No <section> or <article> elements were detected.', 'baloa-structure-auditor-seo'),
            'why'     => __('Without semantic blocks, pages are harder to process into meaningful chunks for search engines and AI systems.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Wrap related content blocks in <section> or <article>.', 'baloa-structure-auditor-seo'),
                __('Use headings inside those blocks to reinforce structure.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_has_paragraphs( string $severity, array $context ): array {
        $count = (int) ( $context['count'] ?? 0 );

        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Paragraph structure', 'baloa-structure-auditor-seo'),
                /* translators: %d: Number of paragraph tags detected. */
                'problem' => sprintf( __('<p> tags detected (%d).', 'baloa-structure-auditor-seo'), $count ),
                'why'     => __('Paragraph markup makes content easier to parse for SEO, accessibility, and AI extraction.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Paragraph structure', 'baloa-structure-auditor-seo'),
            'problem' => __('No <p> tags were found.', 'baloa-structure-auditor-seo'),
            'why'     => __('If content is not marked up as paragraphs, it becomes harder to process and can reduce readability signals and extraction quality.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Use <p> tags for body text instead of plain text nodes or generic containers.', 'baloa-structure-auditor-seo'),
                __('Ensure your editor/page builder outputs semantic paragraph markup.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_meta_title( string $severity, array $context ): array {
        $length = (int) ( $context['length'] ?? 0 );
        $value  = (string) ( $context['value'] ?? '' );

        return match ( $severity ) {
            'error' => [
                'title'   => __('Title tag', 'baloa-structure-auditor-seo'),
                'problem' => __('The <title> tag is missing.', 'baloa-structure-auditor-seo'),
                'why'     => __('The title tag is one of the strongest on-page relevance signals and is shown in search results.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Add a unique, descriptive title between 30 and 60 characters.', 'baloa-structure-auditor-seo'),
                    __('Include the primary keyword and a clear value proposition.', 'baloa-structure-auditor-seo'),
                ],
            ],
            'warning' => [
                'title'   => __('Title tag', 'baloa-structure-auditor-seo'),
                'problem' => $value !== ''
                    /* translators: 1: Title length in characters, 2: Actual title text content. */
                    ? sprintf( __('The <title> length is not optimal (%1$d characters): "%2$s".', 'baloa-structure-auditor-seo'), $length, $value )
                    /* translators: %d: Title length in characters. */
                    : sprintf( __('The <title> length is not optimal (%d characters).', 'baloa-structure-auditor-seo'), $length ),
                'why'     => __('Very short titles miss context; very long titles may be truncated in search results.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Keep the title between 30 and 60 characters.', 'baloa-structure-auditor-seo'),
                    __('Front-load the important terms.', 'baloa-structure-auditor-seo'),
                ],
            ],
            default => [
                'title'   => __('Title tag', 'baloa-structure-auditor-seo'),
                'problem' => $value !== ''
                    /* translators: 1: Title length in characters, 2: Actual title text content. */
                    ? sprintf( __('The <title> looks good (%1$d characters): "%2$s".', 'baloa-structure-auditor-seo'), $length, $value )
                    /* translators: %d: Title length in characters. */
                    : sprintf( __('The <title> looks good (%d characters).', 'baloa-structure-auditor-seo'), $length ),
                'why'     => __('A well-formed title improves relevance and click-through rate.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ],
        };
    }

    private static function present_meta_description( string $severity, array $context ): array {
        $length = (int) ( $context['length'] ?? 0 );
        $value  = (string) ( $context['value'] ?? '' );

        return match ( $severity ) {
            'error' => [
                'title'   => __('Meta description', 'baloa-structure-auditor-seo'),
                'problem' => __('The meta description is missing.', 'baloa-structure-auditor-seo'),
                'why'     => __('While not a direct ranking factor, meta descriptions strongly affect CTR and are often used by AI systems to summarize pages.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Add a meta description between 70 and 155 characters.', 'baloa-structure-auditor-seo'),
                    __('Include the primary keyword and a clear benefit or call to action.', 'baloa-structure-auditor-seo'),
                ],
            ],
            'warning' => [
                'title'   => __('Meta description', 'baloa-structure-auditor-seo'),
                /* translators: %d: Meta description length in characters. */
                'problem' => sprintf( __('The meta description length is not optimal (%d characters).', 'baloa-structure-auditor-seo'), $length ),
                'why'     => __('Very short descriptions miss persuasion; very long ones may be truncated.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Keep it between 70 and 155 characters.', 'baloa-structure-auditor-seo'),
                    __('Make it descriptive and specific to the page.', 'baloa-structure-auditor-seo'),
                ],
            ],
            default => [
                'title'   => __('Meta description', 'baloa-structure-auditor-seo'),
                /* translators: %d: Meta description length in characters. */
                'problem' => sprintf( __('The meta description looks good (%d characters).', 'baloa-structure-auditor-seo'), $length ),
                'why'     => __('A good meta description improves click-through rate and snippet quality.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ],
        };
    }

    private static function present_meta_canonical( string $severity, array $context ): array {
        $value = (string) ( $context['value'] ?? '' );
        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Canonical URL', 'baloa-structure-auditor-seo'),
                /* translators: %s: Canonical URL. */
                'problem' => $value !== '' ? sprintf( __('Canonical is set: %s', 'baloa-structure-auditor-seo'), $value ) : __('Canonical is set.', 'baloa-structure-auditor-seo'),
                'why'     => __('Canonicals help consolidate duplicate URLs and ensure the correct version is indexed.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Canonical URL', 'baloa-structure-auditor-seo'),
            'problem' => __('No canonical URL was found (<link rel="canonical">).', 'baloa-structure-auditor-seo'),
            'why'     => __('Without a canonical, search engines may index unintended URL variants and split ranking signals.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Add a canonical tag pointing to the preferred URL of the page.', 'baloa-structure-auditor-seo'),
                __('Ensure it matches the final URL after redirects.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_meta_robots( string $severity, array $context ): array {
        $value = (string) ( $context['value'] ?? '' );

        return match ( $severity ) {
            'error' => [
                'title'   => __('Robots meta', 'baloa-structure-auditor-seo'),
                'problem' => $value !== ''
                    /* translators: %s: Directives found in robots meta tag. */
                    ? sprintf( __('Robots meta contains "noindex": %s', 'baloa-structure-auditor-seo'), $value )
                    : __('Robots meta contains "noindex".', 'baloa-structure-auditor-seo'),
                'why'     => __('Pages marked noindex will not appear in search results and are often skipped by AI crawlers.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Remove "noindex" if this page should be indexed.', 'baloa-structure-auditor-seo'),
                    __('Confirm the directive is not being injected by another plugin or template.', 'baloa-structure-auditor-seo'),
                ],
            ],
            'warning' => [
                'title'   => __('Robots meta', 'baloa-structure-auditor-seo'),
                'problem' => __('Robots meta is missing (defaults to index, follow).', 'baloa-structure-auditor-seo'),
                'why'     => __('Explicit directives reduce ambiguity and prevent accidental indexing issues.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Add <meta name="robots" content="index, follow"> if appropriate.', 'baloa-structure-auditor-seo'),
                ],
            ],
            default => [
                'title'   => __('Robots meta', 'baloa-structure-auditor-seo'),
                /* translators: %s: Robots meta tag value. */
                'problem' => $value !== '' ? sprintf( __('Robots meta is set: %s', 'baloa-structure-auditor-seo'), $value ) : __('Robots meta is set.', 'baloa-structure-auditor-seo'),
                'why'     => __('Correct indexing directives help search engines crawl and index your content as intended.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ],
        };
    }

    private static function present_meta_viewport( string $severity, array $context ): array {
        $value = (string) ( $context['value'] ?? '' );

        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Viewport meta', 'baloa-structure-auditor-seo'),
                /* translators: %s: Viewport meta tag content. */
                'problem' => $value !== '' ? sprintf( __('Viewport meta is set: %s', 'baloa-structure-auditor-seo'), $value ) : __('Viewport meta is set.', 'baloa-structure-auditor-seo'),
                'why'     => __('Viewport configuration is required for mobile-friendly rendering, which affects SEO.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Viewport meta', 'baloa-structure-auditor-seo'),
            'problem' => __('Viewport meta is missing.', 'baloa-structure-auditor-seo'),
            'why'     => __('Without it, pages may not render correctly on mobile devices, hurting usability and rankings.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Add <meta name="viewport" content="width=device-width, initial-scale=1">.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_og_incomplete( string $severity, array $context ): array {
        $missing = is_array( $context['missing'] ?? null ) ? $context['missing'] : [];

        return [
            'title'   => __('Open Graph tags', 'baloa-structure-auditor-seo'),
            'problem' => ! empty( $missing )
                /* translators: %s: Comma-separated list of missing Open Graph properties. */
                ? sprintf( __('Open Graph is incomplete. Missing: %s.', 'baloa-structure-auditor-seo'), implode( ', ', $missing ) )
                : __('Open Graph is incomplete.', 'baloa-structure-auditor-seo'),
            'why'     => __('Open Graph tags control how the page appears when shared and can provide extra context for some AI systems.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Add og:title, og:description, og:image, og:type, and og:url.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_twitter_card( string $severity, array $context ): array {
        $value = (string) ( $context['value'] ?? '' );

        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Twitter Card', 'baloa-structure-auditor-seo'),
                /* translators: %s: Twitter Card card type value. */
                'problem' => $value !== '' ? sprintf( __('Twitter Card is set: %s', 'baloa-structure-auditor-seo'), $value ) : __('Twitter Card is set.', 'baloa-structure-auditor-seo'),
                'why'     => __('It controls how content appears when shared on X/Twitter.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Twitter Card', 'baloa-structure-auditor-seo'),
            'problem' => __('Twitter Card meta is missing (twitter:card).', 'baloa-structure-auditor-seo'),
            'why'     => __('Without it, shared previews may be inconsistent and less clickable.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Add <meta name="twitter:card" content="summary_large_image">.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_twitter_incomplete( string $severity, array $context ): array {
        $missing = is_array( $context['missing'] ?? null ) ? $context['missing'] : [];

        return [
            'title'   => __('Twitter meta tags', 'baloa-structure-auditor-seo'),
            'problem' => ! empty( $missing )
                /* translators: %s: Comma-separated list of missing Twitter meta tags. */
                ? sprintf( __('Twitter meta tags are incomplete. Missing: %s.', 'baloa-structure-auditor-seo'), implode( ', ', $missing ) )
                : __('Twitter meta tags are incomplete.', 'baloa-structure-auditor-seo'),
            'why'     => __('Completing Twitter meta improves share previews and consistency across platforms.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Add twitter:title, twitter:description, and twitter:image.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_schema_present( string $severity, array $context ): array {
        if ( $severity === 'pass' ) {
            return [
                'title'   => __('Schema.org presence', 'baloa-structure-auditor-seo'),
                'problem' => __('Schema.org markup was detected.', 'baloa-structure-auditor-seo'),
                'why'     => __('Schema markup improves eligibility for rich results and helps AI systems understand the content type.', 'baloa-structure-auditor-seo'),
                'how'     => [],
            ];
        }

        return [
            'title'   => __('Schema.org presence', 'baloa-structure-auditor-seo'),
            'problem' => __('No Schema.org markup was detected (no JSON-LD and no microdata).', 'baloa-structure-auditor-seo'),
            'why'     => __('Without Schema, your content is less likely to qualify for rich results (stars, FAQs, recipes) and harder for AI systems to classify and cite.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Add JSON-LD structured data to your page header. In WordPress, use a SEO plugin (Yoast, RankMath) or this plugin\'s Auto-Fix feature.', 'baloa-structure-auditor-seo'),
                __('Start with the schema type matching your content: Article for blog posts, Product for e-commerce, FAQPage for Q&A pages, LocalBusiness for physical stores.', 'baloa-structure-auditor-seo'),
                __('Place the JSON-LD <script type="application/ld+json"> block inside <head> or just before </body>.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_schema_json_ld_valid( string $severity, array $context ): array {
        return [
            'title'   => __('JSON-LD validity', 'baloa-structure-auditor-seo'),
            'problem' => __('JSON-LD was found but could not be parsed (invalid JSON).', 'baloa-structure-auditor-seo'),
            'why'     => __('Invalid JSON-LD is ignored by search engines and AI crawlers.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Validate your JSON-LD with Google Rich Results Test.', 'baloa-structure-auditor-seo'),
                __('Fix syntax errors such as missing quotes, trailing commas, or broken braces.', 'baloa-structure-auditor-seo'),
            ],
        ];
    }

    private static function present_schema_microdata( string $severity, array $context ): array {
        $types = is_array( $context['types'] ?? null ) ? $context['types'] : [];
        return [
            'title'   => __('Microdata detected', 'baloa-structure-auditor-seo'),
            'problem' => ! empty( $types )
                /* translators: %s: Comma-separated list of Schema types found in Microdata. */
                ? sprintf( __('Microdata detected: %s', 'baloa-structure-auditor-seo'), implode( ', ', $types ) )
                : __('Microdata detected.', 'baloa-structure-auditor-seo'),
            'why'     => __('Microdata can provide structured information for crawlers, but JSON-LD is typically easier to maintain.', 'baloa-structure-auditor-seo'),
            'how'     => [],
        ];
    }

    // Ã¢â€â‚¬Ã¢â€â‚¬ AI Crawler consolidated warning Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬

    private static function present_ai_crawlers_wildcard( string $severity, array $context ): array {
        $count      = (int) ( $context['blocked_count'] ?? 0 );
        $bots       = is_array( $context['blocked_bots'] ?? null ) ? $context['blocked_bots'] : [];
        $directives = (string) ( $context['allow_directives'] ?? '' );

        $bot_list = ! empty( $bots ) ? implode( ', ', $bots ) : __('Multiple AI crawlers', 'baloa-structure-auditor-seo');

        return [
            'title'   => __('AI crawlers blocked by wildcard rule', 'baloa-structure-auditor-seo'),
            'problem' => sprintf(
                /* translators: 1: Count of blocked AI crawlers, 2: List of blocked bots. */
                __('%1$d AI crawler(s) are blocked indirectly by a wildcard (*) Disallow rule in robots.txt: %2$s.', 'baloa-structure-auditor-seo'),
                $count,
                $bot_list
            ),
            'why'     => __('A blanket "User-agent: * / Disallow: /" rule prevents all AI crawlers from indexing your content. This means services like ChatGPT, Claude, Perplexity, and Google AI Overviews cannot access your pages, significantly reducing your AI visibility. The plugin does NOT modify robots.txt automatically for security reasons.', 'baloa-structure-auditor-seo'),
            'how'     => [
                __('Copy the Allow directives shown below and paste them into your robots.txt file, BEFORE the wildcard Disallow rule.', 'baloa-structure-auditor-seo'),
                __('Each directive explicitly allows a specific AI crawler to access your site.', 'baloa-structure-auditor-seo'),
                __('After editing, verify your robots.txt is accessible at yourdomain.com/robots.txt.', 'baloa-structure-auditor-seo'),
            ],
            'context' => [
                'allow_directives' => $directives,
            ],
        ];
    }

    private static function present_dynamic_crawler( string $id, string $severity, array $context ): ?array {
        if ( str_starts_with( $id, 'crawler_blocked_' ) || str_starts_with( $id, 'crawler_unlisted_' ) || str_starts_with( $id, 'crawler_allowed_' ) ) {
            $bot = (string) ( $context['bot'] ?? '' );

            if ( $severity === 'pass' ) {
                return [
                    'title'   => __('AI crawler policy', 'baloa-structure-auditor-seo'),
                    /* translators: %s: AI crawler name. */
                    'problem' => $bot !== '' ? sprintf( __('AI crawler allowed: %s', 'baloa-structure-auditor-seo'), $bot ) : __('AI crawler is allowed.', 'baloa-structure-auditor-seo'),
                    'why'     => __('Allowing AI crawlers to access your content improves your visibility in AI-generated answers.', 'baloa-structure-auditor-seo'),
                    'how'     => [],
                ];
            }

            $is_blocked = str_starts_with( $id, 'crawler_blocked_' );
            return [
                'title'   => __('AI crawler policy', 'baloa-structure-auditor-seo'),
                'problem' => $bot !== ''
                    ? ( $is_blocked 
                        /* translators: %s: AI crawler name. */
                        ? sprintf( __('AI crawler explicitly blocked: %s', 'baloa-structure-auditor-seo'), $bot ) 
                        /* translators: %s: AI crawler name. */
                        : sprintf( __('AI crawler has no explicit rule: %s', 'baloa-structure-auditor-seo'), $bot ) )
                    : __('AI crawler access issue detected.', 'baloa-structure-auditor-seo'),
                'why'     => __('Blocking or not explicitly allowing AI crawlers reduces the chance of your content being cited in AI-generated responses.', 'baloa-structure-auditor-seo'),
                'how'     => [
                    __('Review and adjust the relevant User-agent rules in your robots.txt file manually.', 'baloa-structure-auditor-seo'),
                ],
            ];
        }

        return null;
    }

    private static function present_html_dom_depth( string $severity, array $context ): array {
        $depth = $context['depth'] ?? 0;
        return [
            'title'   => __('Profundidad del DOM', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass' 
                ? sprintf( __('Profundidad del DOM óptima (%d niveles).', 'baloa-structure-auditor-seo'), $depth )
                : sprintf( __('La profundidad del DOM es excesiva (%d niveles).', 'baloa-structure-auditor-seo'), $depth ),
            'why'     => __('Un DOM muy profundo retrasa el renderizado inicial y penaliza Core Web Vitals.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Reduce contenedores anidados innecesarios en tu constructor de páginas.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_html_text_ratio( string $severity, array $context ): array {
        $ratio = $context['ratio'] ?? 0;
        return [
            'title'   => __('Ratio Texto-HTML', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Ratio de texto adecuado (%.2f%%).', 'baloa-structure-auditor-seo'), $ratio )
                : sprintf( __('Ratio de texto muy bajo (%.2f%%).', 'baloa-structure-auditor-seo'), $ratio ),
            'why'     => __('Páginas con mucho código y poco texto son consideradas de bajo valor ("Thin content") por los buscadores.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Añade más contenido semántico o reduce el HTML innecesario de maquetación.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_html_render_blocking( string $severity, array $context ): array {
        $count = $context['count'] ?? 0;
        return [
            'title'   => __('Bloqueo de Renderizado', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('No se encontraron recursos que bloqueen el renderizado.', 'baloa-structure-auditor-seo')
                : sprintf( __('Se encontraron %d recursos (CSS/JS) bloqueando el renderizado inicial.', 'baloa-structure-auditor-seo'), $count ),
            'why'     => __('Los recursos bloqueantes impiden que la página se muestre rápidamente al usuario, afectando el First Contentful Paint (FCP).', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Aplica atributos "defer" o "async" a tus scripts, y posterga o divide tus hojas de estilo CSS.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_schema_entity_graph( string $severity, array $context ): array {
        $entities = $context['entities'] ?? 0;
        return [
            'title'   => __('Grafo de Entidades Schema', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('El Schema está conectado correctamente formando un grafo (%d entidades conectadas).', 'baloa-structure-auditor-seo'), $entities )
                : __('Las entidades Schema están fragmentadas o no están conectadas vía @id.', 'baloa-structure-auditor-seo'),
            'why'     => __('Un grafo estructurado permite a los buscadores y la IA comprender exactamente cómo se relacionan el autor, el sitio web y el contenido.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Utiliza @id para vincular la WebPage con el Article, y el Article con su Author.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_schema_aeo_presence( string $severity, array $context ): array {
        $types = $context['types'] ?? '';
        return [
            'title'   => __('Optimización para Motores de Respuesta (AEO)', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Se detectaron Schemas conversacionales: %s.', 'baloa-structure-auditor-seo'), $types )
                : __('No se encontraron Schemas conversacionales recomendados para IA (FAQPage, QAPage, HowTo).', 'baloa-structure-auditor-seo'),
            'why'     => __('Estos Schemas aumentan masivamente las probabilidades de que tu contenido sea citado como fuente por ChatGPT, Perplexity o Google AI.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Implementa Schema FAQPage para preguntas y respuestas clave de tu artículo.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_links_equity_loss( string $severity, array $context ): array {
        $ext = $context['external'] ?? 0;
        $int = $context['internal'] ?? 0;
        return [
            'title'   => __('Fuga de Link Equity', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Flujo de autoridad interno estable.', 'baloa-structure-auditor-seo')
                : sprintf( __('Fuga de autoridad masiva: Tienes %d enlaces dofollow salientes vs %d internos.', 'baloa-structure-auditor-seo'), $ext, $int ),
            'why'     => __('Abusar de enlaces externos "dofollow" diluye la autoridad de tu página. Debes priorizar el enlazado interno.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Añade rel="nofollow" a enlaces salientes no esenciales, o compensa con más enlazado interno estratégico.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_links_anchor_diversity( string $severity, array $context ): array {
        $terms = $context['terms'] ?? '';
        return [
            'title'   => __('Sobre-optimización de Anchor Text', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Buena diversidad semántica en textos ancla.', 'baloa-structure-auditor-seo')
                : sprintf( __('Se detectó sobre-optimización abusiva en anchors (ej. %s).', 'baloa-structure-auditor-seo'), $terms ),
            'why'     => __('Repetir el mismo Anchor Text exacto más de 10 veces parece artificial y puede disparar filtros anti-spam de Google (Penguin).', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Usa sinónimos, LSI keywords y variaciones naturales al enlazar internamente.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_image_cls_prevention( string $severity, array $context ): array {
        $missing = $context['missing'] ?? 0;
        return [
            'title'   => __('Prevención de CLS en Imágenes', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Las imágenes tienen declaradas sus dimensiones para prevenir el CLS.', 'baloa-structure-auditor-seo')
                : sprintf( __('Hay %d imágenes sin atributos explícitos de "width" y "height".', 'baloa-structure-auditor-seo'), $missing ),
            'why'     => __('No reservar espacio para la imagen causa "salto de diseño" (Cumulative Layout Shift) cuando termina de cargar, arruinando Core Web Vitals.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Añade width="..." height="..." a todas las etiquetas <img> en tu HTML o editor.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_image_semantic_alt( string $severity, array $context ): array {
        $stuffed = $context['stuffed'] ?? 0;
        return [
            'title'   => __('Semántica del Atributo ALT', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Contexto de atributos ALT limpio.', 'baloa-structure-auditor-seo')
                : sprintf( __('Se detectaron %d imágenes con posible "Keyword Stuffing" excesivo en el ALT.', 'baloa-structure-auditor-seo'), $stuffed ),
            'why'     => __('Los motores de IA penalizan los atributos ALT muy largos y repetitivos que solo buscan posicionar palabras clave en lugar de describir la imagen.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Escribe descripciones naturales y concisas (menos de 12 palabras) que sirvan de verdad a usuarios con lectores de pantalla.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_meta_ctr_power_words( string $severity, array $context ): array {
        $words = $context['words'] ?? [];
        $brackets = $context['brackets'] ?? false;
        
        if ( $severity === 'pass' ) {
            $msg = __('El Title incluye elementos persuasivos de alto CTR (Power Words o corchetes).', 'baloa-structure-auditor-seo');
        } else {
            $msg = __('El Title carece de "Power Words" (palabras emocionales) o corchetes.', 'baloa-structure-auditor-seo');
        }
        
        return [
            'title'   => __('Análisis Predictivo de CTR (Title)', 'baloa-structure-auditor-seo'),
            'problem' => $msg,
            'why'     => __('Incluir palabras que generen curiosidad, urgencia o autoridad, así como usar paréntesis o corchetes [ ], incrementa estadísticamente el Click-Through Rate (CTR) en las SERPs.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Prueba a añadir palabras como "Guía", "Definitivo", "Fácil" o encierra el año actual en corchetes [2024].', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_meta_ctr_cta( string $severity, array $context ): array {
        $ctas = $context['ctas'] ?? [];
        return [
            'title'   => __('Llamada a la Acción (Description)', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('La Meta Description incluye un claro CTA.', 'baloa-structure-auditor-seo')
                : __('No se detectaron verbos de acción (CTAs) en la Meta Description.', 'baloa-structure-auditor-seo'),
            'why'     => __('Una descripción pasiva no invita al usuario a hacer clic. Añadir un verbo imperativo mejora la tasa de conversión desde los resultados de búsqueda.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Termina tu descripción con algo como "Descubre cómo...", "Aprende a..." o "Consigue tu plantilla aquí".', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_meta_intent_sync( string $severity, array $context ): array {
        $sim = $context['similarity'] ?? 0;
        $identical = $context['identical'] ?? false;
        
        if ( $identical ) {
            $msg = __('El H1 y el Title son exactamente idénticos (Desperdicio de Oportunidad).', 'baloa-structure-auditor-seo');
        } elseif ( $severity === 'pass' ) {
            $msg = sprintf( __('Sincronización de intención correcta (Similitud: %d%%).', 'baloa-structure-auditor-seo'), $sim );
        } else {
            $msg = sprintf( __('El H1 y el Title tienen muy baja sincronización semántica (Similitud: %d%%).', 'baloa-structure-auditor-seo'), $sim );
        }
        
        return [
            'title'   => __('Sincronización de Intención (Title vs H1)', 'baloa-structure-auditor-seo'),
            'problem' => $msg,
            'why'     => __('El Title atrae el clic (CTR), mientras que el H1 confirma que el usuario llegó al lugar correcto (Bounce Rate). No deben ser 100% idénticos para abarcar más variaciones long-tail, pero deben estar fuertemente alineados.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Usa tu palabra clave principal en ambos, pero varía los modificadores (ej. Title: "Cómo Hacer Pizza Casera Fácil"; H1: "Receta Auténtica de Pizza Casera Paso a Paso").', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_readability_ai_chunking( string $severity, array $context ): array {
        $chunks = $context['chunks'] ?? 0;
        return [
            'title'   => __('Estructuración para Extracción por IA (Chunking)', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Excelente estructuración (%d elementos extraíbles).', 'baloa-structure-auditor-seo'), $chunks )
                : sprintf( __('Falta estructura visual de extracción (Solo %d elementos detectados).', 'baloa-structure-auditor-seo'), $chunks ),
            'why'     => __('Los Modelos de Lenguaje (LLMs) y los Fragmentos Destacados de Google prefieren extraer respuestas de listas con viñetas, tablas estructuradas o textos resaltados en negrita.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Convierte los párrafos largos y enumeraciones separadas por comas en listas (<ul> o <ol>), e inserta tablas de datos reales donde aplique.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_readability_gunning_fog( string $severity, array $context ): array {
        $score = $context['score'] ?? 0;
        
        if ( $severity === 'pass' ) {
            $msg = sprintf( __('Índice Gunning Fog óptimo (Nivel ~%d). Fácil de leer.', 'baloa-structure-auditor-seo'), $score );
        } elseif ( $severity === 'warning' ) {
            $msg = sprintf( __('Índice Gunning Fog alto (Nivel ~%d). Nivel universitario requerido.', 'baloa-structure-auditor-seo'), $score );
        } else {
            $msg = sprintf( __('Índice Gunning Fog severo (Nivel ~%d). Texto de posgrado técnico.', 'baloa-structure-auditor-seo'), $score );
        }
        
        return [
            'title'   => __('Índice de Nebulosidad (Gunning Fog)', 'baloa-structure-auditor-seo'),
            'problem' => $msg,
            'why'     => __('Esta métrica calcula el nivel educativo requerido para entender tu texto. Un número muy alto indica demasiadas palabras complejas (3+ sílabas) y frases largas que espantarán al lector común y dificultarán el procesamiento por IA.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Simplifica tu vocabulario evitando jerga innecesaria. Cambia palabras de más de 3 sílabas por sinónimos más comunes.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_aeo_chunkability_score( string $severity, array $context ): array {
        $ratio = $context['ratio'] ?? 0;
        return [
            'title'   => __('Estructura RAG & Pirámide Invertida', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Excelente chunkability para IA (%d%% de subencabezados con respuesta directa autónoma).', 'baloa-structure-auditor-seo'), $ratio )
                : sprintf( __('Estructura de respuesta difusa (%d%% de ratio). Los primeros párrafos no dan respuestas directas.', 'baloa-structure-auditor-seo'), $ratio ),
            'why'     => __('Los motores como Google AI Overviews y Perplexity buscan fragmentos de 40-80 palabras colocados inmediatamente bajo encabezados temáticos que respondan de forma contundente.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Escribe la respuesta principal en las dos primeras frases tras cada H2/H3 y luego profundiza.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_aeo_unbacked_claims( string $severity, array $context ): array {
        $count = $context['count'] ?? 0;
        return [
            'title'   => __('Afirmaciones Factuales sin Fuente Oficial', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Afirmaciones y estadísticas respaldadas con atribuciones.', 'baloa-structure-auditor-seo')
                : sprintf( __('Se detectaron %d afirmación(es) o datos cuantitativos sin enlaces a fuentes oficiales.', 'baloa-structure-auditor-seo'), $count ),
            'why'     => __('Los LLMs y motores de búsqueda verifican la fiabilidad de las respuestas descartando contenidos con estadísticas no fundamentadas.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Usa el Curador de Fuentes de Baloa para añadir citas directas a Leyes, Gacetas Oficiales o entes reguladores.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_aeo_speakable_schema( string $severity, array $context ): array {
        return [
            'title'   => __('Marcado Speakable para Asistentes de Voz', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Schema SpeakableSpecification configurado.', 'baloa-structure-auditor-seo')
                : __('Sin marcado Speakable para sintetizadores de voz y asistentes IA.', 'baloa-structure-auditor-seo'),
            'why'     => __('Permite a Google Assistant, Siri y Alexa identificar qué fragmentos del artículo deben ser leídos en voz alta como respuesta auditiva.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Añade SpeakableSpecification en tu JSON-LD apuntando a los selectores CSS de tus párrafos clave.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_aeo_fact_tables( string $severity, array $context ): array {
        return [
            'title'   => __('Tablas de Datos Factuales', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Tablas de datos estructurados presentes.', 'baloa-structure-auditor-seo')
                : __('No se encontraron tablas para resumir datos comparativos.', 'baloa-structure-auditor-seo'),
            'why'     => __('Las tablas <table> con <th> facilitan que los LLMs extraigan datos comparativos directos para sus respuestas tabulares.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Si comparas productos, servicios o normativas, organízalos en una tabla clara.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_aeo_smart_sourcing( string $severity, array $context ): array {
        $sources = $context['sources_count'] ?? 0;
        $glossary = $context['glossary_count'] ?? 0;
        return [
            'title'   => __('Curaduría de Fuentes y Glosario', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Curador activo: %d fuentes oficiales y %d términos de glosario identificados.', 'baloa-structure-auditor-seo'), $sources, $glossary )
                : __('Curador de fuentes y glosario disponible.', 'baloa-structure-auditor-seo'),
            'why'     => __('Enlazar tanto a fuentes externas de máxima autoridad como a términos de tu propio glosario interno maximiza el E-E-A-T y la retención del usuario.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Revisa la tabla del Curador Semántico y añade los enlaces sugeridos con un clic.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_content_signals( string $severity, array $context, array $check ): array {
        $signals = $context['signals'] ?? '';
        return [
            'title'   => __('Gobernanza de IA (Content Signals en robots.txt)', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Directivas Content-Signal declaradas correctamente (%s).', 'baloa-structure-auditor-seo'), $signals )
                : __('Sin directivas Content-Signal en robots.txt para gobernanza de agentes de IA.', 'baloa-structure-auditor-seo'),
            'why'     => __('El estándar Content Signals (IETF) permite autorizar citabilidad en buscadores de IA al tiempo que controlas el entrenamiento de modelos.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Configura Content-Signals en los ajustes del plugin o añade en robots.txt: "Content-Signal: ai-train=no, search=yes, ai-input=yes".', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_agent_link_headers( string $severity, array $context, array $check ): array {
        return [
            'title'   => __('Cabeceras HTTP Link para Agentes (RFC 8288)', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? __('Cabeceras HTTP Link (RFC 8288) detectadas anunciando recursos agénticos.', 'baloa-structure-auditor-seo')
                : __('Sin cabeceras HTTP Link (RFC 8288) que apunten a /llms.txt o sitemaps para agentes.', 'baloa-structure-auditor-seo'),
            'why'     => __('Los agentes autónomos leen cabeceras HTTP para descubrir llms.txt (rel="service-doc") y sitemaps sin procesar el HTML completo.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Habilita la emisión automática de cabeceras de enlace agénticas en los ajustes del plugin.', 'baloa-structure-auditor-seo') ],
        ];
    }

    private static function present_markdown_negotiation( string $severity, array $context, array $check ): array {
        $tokens = $context['tokens'] ?? '';
        return [
            'title'   => __('Negociación de Contenido Markdown para Agentes (Accept: text/markdown)', 'baloa-structure-auditor-seo'),
            'problem' => $severity === 'pass'
                ? sprintf( __('Negociación Markdown activa (Tokens: %s).', 'baloa-structure-auditor-seo'), $tokens ?: 'calculados' )
                : __('El sitio no soporta negociación de contenido Markdown para agentes de IA.', 'baloa-structure-auditor-seo'),
            'why'     => __('Los agentes autónomos solicitan Markdown mediante "Accept: text/markdown". Servirles Markdown en lugar de HTML reduce el consumo de contexto en un 90% y acelera la citabilidad.', 'baloa-structure-auditor-seo'),
            'how'     => [ __('Activa la Negociación Markdown en los ajustes del plugin para responder con contenido semántico optimizado al vuelo.', 'baloa-structure-auditor-seo') ],
        ];
    }
}

<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Admin\AdminPage
 * Admin page — analyze any URL or discover URLs from sitemap.
 */

namespace BaloaStructureAuditorSEO\Admin;

use BaloaStructureAuditorSEO\Core\Capabilities;

if ( ! defined( 'ABSPATH' ) ) exit;

class AdminPage {

    public static function register_hooks(): void {
        add_action( 'admin_menu', [ __CLASS__, 'add_menu' ] );
        add_action( 'admin_menu', [ __CLASS__, 'add_dynamic_submenus' ], 20 );
        add_action( 'admin_menu', [ __CLASS__, 'add_readiness_page' ], 999 ); // Add hidden page
        add_action( 'after_plugin_row_baloa-structure-auditor-seo/baloa-structure-auditor-seo.php', [ __CLASS__, 'render_uninstall_warning' ], 10, 3 );
    }

    public static function add_menu(): void {
        add_menu_page(
            'Baloa Structure Auditor for SEO',
            'SEO Auditor',
            Capabilities::analyze(),
            'baloa-structure-auditor-seo',
            [ __CLASS__, 'render' ],
            'dashicons-search',
            30
        );
    }

    public static function add_dynamic_submenus(): void {
        $submenus = [
            'glossary' => [
                'parent_slug' => 'baloa-structure-auditor-seo',
                'page_title'  => __( 'Glosario SEO', 'baloa-structure-auditor-seo' ),
                'menu_title'  => __( 'Glosario', 'baloa-structure-auditor-seo' ),
                'capability'  => Capabilities::analyze(),
                'menu_slug'   => 'baloa-glossary',
                'callback'    => [ __CLASS__, 'render_glossary' ]
            ],
        ];

        if ( \BaloaStructureAuditorSEO\Core\Plugin::get_instance()->get_license()->is_premium() ) {
            $submenus['reversion'] = [
                'parent_slug' => 'baloa-structure-auditor-seo',
                'page_title'  => __( 'Control de Cambios', 'baloa-structure-auditor-seo' ),
                'menu_title'  => __( 'Control de Cambios', 'baloa-structure-auditor-seo' ),
                'capability'  => Capabilities::manage_settings(),
                'menu_slug'   => 'baloa-reversion',
                'callback'    => [ __CLASS__, 'render_reversion_page' ]
            ];
        }

        $submenus = apply_filters( 'baloa_structure_auditor_seo_admin_submenus', $submenus );

        foreach ( $submenus as $submenu ) {
            add_submenu_page(
                $submenu['parent_slug'],
                $submenu['page_title'],
                $submenu['menu_title'],
                $submenu['capability'],
                $submenu['menu_slug'],
                $submenu['callback']
            );
        }
    }

    public static function get_dashboard_navigation(): array {
        $nav_items = [
            'resumen' => [
                'label' => __( 'Resumen', 'baloa-structure-auditor-seo' ),
                'icon'  => 'layout-dashboard',
            ],
            'html' => [
                'label'       => __( 'SEO Estructural', 'baloa-structure-auditor-seo' ),
                'icon'        => 'wrench',
                'has_score'   => true,
                'description' => __( 'Analiza la arquitectura HTML de la página: etiquetas semánticas, jerarquía de headings, presencia de body, main, footer y más. Una estructura HTML correcta es la base de todo SEO técnico.', 'baloa-structure-auditor-seo' ),
            ],
            'aeo' => [
                'label'       => __( 'AEO / Contenido', 'baloa-structure-auditor-seo' ),
                'icon'        => 'file-text',
                'has_score'   => true,
                'description' => __( 'Evalúa la optimización para motores de respuesta: estructura de preguntas y respuestas, FAQs, definiciones, listas y longitud de snippets. Fundamental para aparecer en asistentes de IA.', 'baloa-structure-auditor-seo' ),
            ],
            'llms' => [
                'label'       => __( 'GEO / LLMs', 'baloa-structure-auditor-seo' ),
                'icon'        => 'globe',
                'has_score'   => true,
                'description' => __( 'Audita la visibilidad para modelos de lenguaje: archivos llms.txt y llms-full.txt, robots.txt para crawlers de IA, datos de posición y región GEO. Clave para ser citado por ChatGPT, Gemini y otros.', 'baloa-structure-auditor-seo' ),
            ],
            'cwv' => [
                'label'       => __( 'Core Web Vitals', 'baloa-structure-auditor-seo' ),
                'icon'        => 'zap',
                'has_score'   => true,
                'description' => __( 'Mide las métricas de rendimiento de Google: LCP (carga), CLS (estabilidad visual) y otras señales de experiencia de usuario. Un buen rendimiento mejora el ranking y la retención de visitantes.', 'baloa-structure-auditor-seo' ),
            ],
            'schema' => [
                'label'       => __( 'Schema', 'baloa-structure-auditor-seo' ),
                'icon'        => 'link',
                'has_score'   => true,
                'description' => __( 'Verifica el marcado semántico JSON-LD y Microdata: presencia de schema, validez, campos requeridos y completitud. Un schema bien implementado ayuda a obtener rich snippets en Google.', 'baloa-structure-auditor-seo' ),
            ],
            'metatags' => [
                'label'       => __( 'Metatags', 'baloa-structure-auditor-seo' ),
                'icon'        => 'tag',
                'has_score'   => true,
                'description' => __( 'Revisa las metaetiquetas esenciales: title, description, canonical, robots, Open Graph y Twitter Cards. Unas metatags optimizadas mejoran el CTR en buscadores y la previsualización en redes sociales.', 'baloa-structure-auditor-seo' ),
            ],
            'links' => [
                'label'       => __( 'Enlaces', 'baloa-structure-auditor-seo' ),
                'icon'        => 'anchor',
                'has_score'   => true,
                'description' => __( 'Analiza la estructura de enlaces: enlaces internos, externos y rotos. Una buena arquitectura de enlaces mejora el rastreo, la autoridad y la experiencia de navegación.', 'baloa-structure-auditor-seo' ),
            ],
            'images' => [
                'label'       => __( 'Imágenes', 'baloa-structure-auditor-seo' ),
                'icon'        => 'image',
                'has_score'   => true,
                'description' => __( 'Evalúa la optimización de imágenes: textos alternativos, formatos modernos, nombres de archivo descriptivos. Las imágenes optimizadas mejoran la accesibilidad y el SEO de búsqueda visual.', 'baloa-structure-auditor-seo' ),
            ],
            'readability' => [
                'label'       => __( 'Legibilidad', 'baloa-structure-auditor-seo' ),
                'icon'        => 'book-open',
                'has_score'   => true,
                'description' => __( 'Calcula la legibilidad del contenido: complejidad de texto, longitud de frases y párrafos, uso de voz pasiva. Un contenido fácil de leer retiene mejor a los visitantes y es favorecido por los buscadores.', 'baloa-structure-auditor-seo' ),
            ],
            'eeat' => [
                'label'       => __( 'EEAT', 'baloa-structure-auditor-seo' ),
                'icon'        => 'star',
                'has_score'   => true,
                'description' => __( 'Examina las señales de Experiencia, Expertise, Autoridad y Confianza: datos de autor, fuentes, citas, fechas de publicación y transparencia. Cada vez más relevante para el ranking en Google.', 'baloa-structure-auditor-seo' ),
            ],
            'recommendations' => [
                'label'         => __( 'Recomendaciones IA', 'baloa-structure-auditor-seo' ),
                'icon'          => 'sparkles',
                'has_score'     => true,
                'style'         => 'border-left: 2px dashed var(--accent-purple);',
                'badge_style'   => 'background: var(--accent-purple); color: #fff;',
                'badge_default' => '✨',
            ],
        ];

        return apply_filters( 'baloa_structure_auditor_seo_dashboard_navigation', $nav_items );
    }

    public static function render_glossary(): void {
        if ( ! Capabilities::user_can_analyze() ) {
            wp_die( esc_html__( 'No tienes permisos para ver esta página.', 'baloa-structure-auditor-seo' ) );
        }

        \BaloaStructureAuditorSEO\Core\ViewRenderer::render_echo( 'glossary-page' );
    }

    /**
     * Add hidden readiness checker page
     */
    public static function add_readiness_page(): void {
        add_submenu_page(
            null, // Hidden from menu
            'Baloa Structure Auditor for SEO Readiness',
            'Readiness',
            Capabilities::manage_settings(),
            'baloa-readiness',
            [ __CLASS__, 'render_readiness' ]
        );
    }

    public static function render(): void {
        if ( ! Capabilities::user_can_analyze() ) {
            wp_die(
                esc_html__( 'No tienes permisos para usar Baloa Structure Auditor for SEO. Se requiere poder editar entradas o administrar el sitio.', 'baloa-structure-auditor-seo' ),
                esc_html__( 'Permisos insuficientes', 'baloa-structure-auditor-seo' ),
                [ 'response' => 403 ]
            );
        }

        \BaloaStructureAuditorSEO\Core\ViewRenderer::render_echo( 'admin-page' );
    }

    /**
     * Render readiness checker page
     */
    public static function render_readiness(): void {
        if ( ! Capabilities::user_can_manage_settings() ) {
            wp_die( esc_html__( 'No tienes permisos para ver esta página.', 'baloa-structure-auditor-seo' ) );
        }

        $results = \BaloaStructureAuditorSEO\Core\ReadinessChecker::run();
        ?>
        <div class="wrap">
            <h1>Baloa Structure Auditor for SEO - Readiness Checker</h1>
            <p>System readiness check for plugin deployment.</p>

            <div class="card" style="max-width: 800px; margin-top: 20px;">
                <h2>Check Results</h2>
                <table class="widefat fixed" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Check</th>
                            <th>Status</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $results as $check => $result ) : ?>
                        <tr>
                            <td><?php echo esc_html( ucwords( str_replace( '_', ' ', $check ) ) ); ?></td>
                            <td>
                                <?php
                                $icon = 'pass' === $result['status'] ? '✅' : ( 'warn' === $result['status'] ? '⚠️' : '❌' );
                                echo esc_html( $icon . ' ' . strtoupper( $result['status'] ) );
                                ?>
                            </td>
                            <td><?php echo esc_html( $result['message'] ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p style="margin-top: 20px;">
                <em>Legend: ✅ Pass | ⚠️ Warning | ❌ Fail</em>
            </p>
        </div>
        <?php
    }



    public static function render_reversion_page(): void {
        if ( ! Capabilities::user_can_manage_settings() ) {
            wp_die( esc_html__( 'No tienes permisos para ver esta página.', 'baloa-structure-auditor-seo' ) );
        }

        \BaloaStructureAuditorSEO\Core\ViewRenderer::render_echo( 'reversion-page' );
    }

    /**
     * Renders a warning directly in the Plugins page list warning about data deletion upon uninstallation.
     */
    public static function render_uninstall_warning( string $plugin_file, array $plugin_data, string $status ): void {
        if ( ! Capabilities::user_can_manage_settings() ) {
            return;
        }
        ?>
        <tr class="active plugin-update-tr baloa-plugin-warning-tr" id="baloa-warning-row" data-slug="baloa-structure-auditor-seo">
            <td colspan="4" class="plugin-update colspanchange">
                <div class="notice inline notice-warning notice-alt" style="margin: 5px 20px 15px 20px; display: block; border-left-color: #f59e0b;">
                    <p style="font-size: 13px; font-weight: 500; margin: 0.5em 0;">
                        <span class="dashicons dashicons-warning" style="color: #f59e0b; vertical-align: text-bottom; margin-right: 5px; font-size: 18px; width: 18px; height: 18px;"></span>
                        <strong><?php esc_html_e( 'Atención:', 'baloa-structure-auditor-seo' ); ?></strong> <?php esc_html_e( 'Si desinstalas y eliminas este plugin, todas las optimizaciones aplicadas (como meta descripciones, títulos alternativos, marcado JSON-LD y archivos llms.txt) se purgarán de forma permanente e irreversible de la base de datos.', 'baloa-structure-auditor-seo' ); ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=baloa-reversion' ) ); ?>"><?php esc_html_e( 'Gestionar correcciones y copias de seguridad', 'baloa-structure-auditor-seo' ); ?></a>
                    </p>
                </div>
            </td>
        </tr>
        <?php
    }
}
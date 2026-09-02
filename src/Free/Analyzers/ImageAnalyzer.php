<?php
declare(strict_types=1);

/**
 * BaloaStructureAuditorSEO\Free\Analyzers\ImageAnalyzer
 *
 * Detailed SEO image analyzer.
 * Checks for missing alt text, empty alt text, generic filenames, lazy loading, and WebP format.
 *
 * @package SEO_Structure_Inspector
 * @since   1.0.0
 */

namespace BaloaStructureAuditorSEO\Free\Analyzers;

use BaloaStructureAuditorSEO\Core\ScoringEngine;
use BaloaStructureAuditorSEO\Core\BaseAnalyzer;
use BaloaStructureAuditorSEO\Core\DTO\ModuleResult;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ImageAnalyzer extends BaseAnalyzer {

    /**
     * Main entry point.
     *
     * @param string $html Raw HTML content.
     * @param string $url  Optional URL.
     * @param array  $context Optional context.
     * @return array|ModuleResult
     */
    public static function analyze( string $html, string $url = '', array $context = [] ): array|ModuleResult {
        $dom   = self::load_dom( $html );
        $all           = [];
        $no_alt        = [];
        $empty_alt     = [];
        $generic_names = [];
        $no_lazy       = [];
        $non_webp      = [];
        $images_list   = [];

        $imgs = $dom->getElementsByTagName( 'img' );
        $total = $imgs->length;
        $index = 0;

        foreach ( $imgs as $img ) {
            $src = trim( $img->getAttribute( 'src' ) );
            if ( ! $src ) {
                continue;
            }

            $all[] = $src;
            $alt = $img->hasAttribute( 'alt' ) ? trim( $img->getAttribute( 'alt' ) ) : null;
            $width = $img->getAttribute( 'width' );
            $height = $img->getAttribute( 'height' );
            $loading = strtolower( trim( $img->getAttribute( 'loading' ) ) );
            $ext = strtolower( pathinfo( $src, PATHINFO_EXTENSION ) );
            $is_webp = in_array( $ext, [ 'webp', 'avif', 'svg' ], true );

            // 1. Alt attribute checks
            if ( null === $alt ) {
                $no_alt[] = $src;
            } elseif ( '' === $alt ) {
                $empty_alt[] = $src;
            }

            // 2. Generic filename check
            $filename = basename( $src );
            $is_generic = self::is_generic_filename( $filename );
            if ( $is_generic ) {
                $generic_names[] = $src;
            }

            // 3. Lazy loading check
            $is_lazy = ( 'lazy' === $loading );
            if ( ! $is_lazy ) {
                $no_lazy[] = $src;
            }

            // 4. WebP / modern formats check
            if ( ! $is_webp && in_array( $ext, [ 'jpg', 'jpeg', 'png', 'gif' ], true ) ) {
                $non_webp[] = $src;
            }

            // 5. CLS and LCP flags
            $cls_warning = ( empty( $width ) || empty( $height ) );
            $is_lcp = ( 0 === $index && $is_lazy ); // First image is lazy loading (LCP threat)

            if ( count( $images_list ) < 50 ) {
                $images_list[] = [
                    'src'         => $src,
                    'alt'         => $alt,
                    'width'       => $width,
                    'height'      => $height,
                    'loading'     => $loading,
                    'is_webp'     => $is_webp,
                    'is_generic'  => $is_generic,
                    'cls_warning' => $cls_warning,
                    'is_lcp'      => $is_lcp,
                ];
            }
            $index++;
        }

        $checks = [];

        // Check 1: Images presence
        if ( $total === 0 ) {
            $checks[] = [
                'id'             => 'images_present',
                'severity'       => 'warning',
                'category'       => 'images',
                'message'        => __( 'No se detectaron imágenes en la página', 'baloa-structure-auditor-seo' ),
                'recommendation' => __( 'Asegúrate de agregar imágenes descriptivas para mejorar la experiencia de usuario y capturar tráfico orgánico.', 'baloa-structure-auditor-seo' ),
            ];
        } else {
            // Check 2: Missing Alt
            $missing_alt_count = count( $no_alt );
            if ( $missing_alt_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_missing_alt',
                    'severity'       => 'error',
                    'category'       => 'images',
                    /* translators: %d: number of images without alt attribute */
                    'message'        => sprintf( _n( '%d imagen sin atributo alt', '%d imágenes sin atributo alt', $missing_alt_count, 'baloa-structure-auditor-seo' ), $missing_alt_count ),
                    'recommendation' => __( 'Agrega texto alternativo (alt) descriptivo a todas las imágenes importantes para accesibilidad y SEO.', 'baloa-structure-auditor-seo' ),
                    'context'        => [ 'count' => $missing_alt_count, 'samples' => array_slice( $no_alt, 0, 3 ) ],
                ];
            }

            // Check 3: Empty Alt
            $empty_alt_count = count( $empty_alt );
            if ( $empty_alt_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_empty_alt',
                    'severity'       => 'warning',
                    'category'       => 'images',
                    /* translators: %d: number of images with empty alt attribute */
                    'message'        => sprintf( _n( '%d imagen con alt vacío', '%d imágenes con alt vacío', $empty_alt_count, 'baloa-structure-auditor-seo' ), $empty_alt_count ),
                    'recommendation' => __( 'El alt vacío (alt="") es correcto solo si la imagen es decorativa. Si aporta contexto, añade texto descriptivo.', 'baloa-structure-auditor-seo' ),
                    'context'        => [ 'count' => $empty_alt_count, 'samples' => array_slice( $empty_alt, 0, 3 ) ],
                ];
            }

            // Check 4: Generic filename
            $generic_count = count( $generic_names );
            if ( $generic_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_generic_filename',
                    'severity'       => 'warning',
                    'category'       => 'images',
                    /* translators: %d: number of images with generic filename */
                    'message'        => sprintf( _n( '%d imagen con nombre de archivo genérico', '%d imágenes con nombre de archivo genérico', $generic_count, 'baloa-structure-auditor-seo' ), $generic_count ),
                    'recommendation' => __( 'Usa nombres de archivo descriptivos con palabras clave antes de subir las imágenes.', 'baloa-structure-auditor-seo' ),
                    'context'        => [ 'count' => $generic_count, 'samples' => array_slice( $generic_names, 0, 3 ) ],
                ];
            }

            // Check 5: Missing lazy loading
            $no_lazy_count = count( $no_lazy );
            if ( $no_lazy_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_missing_lazy_loading',
                    'severity'       => 'warning',
                    'category'       => 'images',
                    /* translators: %d: number of images missing lazy loading */
                    'message'        => sprintf( _n( '%d imagen sin carga diferida (lazy loading)', '%d imágenes sin carga diferida (lazy loading)', $no_lazy_count, 'baloa-structure-auditor-seo' ), $no_lazy_count ),
                    'recommendation' => __( 'Agrega el atributo loading="lazy" a las imágenes debajo del pliegue inicial para mejorar la velocidad.', 'baloa-structure-auditor-seo' ),
                    'context'        => [ 'count' => $no_lazy_count, 'samples' => array_slice( $no_lazy, 0, 3 ) ],
                ];
            }

            // Check 6: Non-WebP format
            $non_webp_count = count( $non_webp );
            if ( $non_webp_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_webp_format',
                    'severity'       => 'warning',
                    'category'       => 'images',
                    /* translators: %d: number of images not in WebP/AVIF format */
                    'message'        => sprintf( _n( '%d imagen en formato tradicional (no WebP/AVIF)', '%d imágenes en formato tradicional (no WebP/AVIF)', $non_webp_count, 'baloa-structure-auditor-seo' ), $non_webp_count ),
                    'recommendation' => __( 'Convierte tus imágenes a WebP o AVIF para reducir el peso de carga sin perder calidad visual.', 'baloa-structure-auditor-seo' ),
                    'context'        => [ 'count' => $non_webp_count, 'samples' => array_slice( $non_webp, 0, 3 ) ],
                ];
            }

            // Check 7: LCP lazy-loading error
            $lcp_lazy_count = 0;
            foreach ( $images_list as $img_data ) {
                if ( $img_data['is_lcp'] ) {
                    $lcp_lazy_count++;
                }
            }
            if ( $lcp_lazy_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_lcp_lazy',
                    'severity'       => 'warning',
                    'category'       => 'images',
                    'message'        => __( 'Imagen LCP principal cargada con carga diferida (lazy loading)', 'baloa-structure-auditor-seo' ),
                    'recommendation' => __( 'La primera imagen de la página (LCP) no debe llevar loading="lazy" para evitar retrasos en el renderizado inicial y mejorar el tiempo de despliegue.', 'baloa-structure-auditor-seo' ),
                ];
            }

            // Check 8: CLS missing dimensions warning
            $cls_count = 0;
            foreach ( $images_list as $img_data ) {
                if ( $img_data['cls_warning'] ) {
                    $cls_count++;
                }
            }
            if ( $cls_count > 0 ) {
                $checks[] = [
                    'id'             => 'images_cls_dimensions',
                    'severity'       => 'warning',
                    'category'       => 'images',
                    /* translators: %d: number of images missing dimensions */
                    'message'        => sprintf( _n( '%d imagen sin dimensiones explícitas (Riesgo CLS)', '%d imágenes sin dimensiones explícitas (Riesgo CLS)', $cls_count, 'baloa-structure-auditor-seo' ), $cls_count ),
                    'recommendation' => __( 'Añade dimensiones explícitas o define la propiedad aspect-ratio en CSS para prevenir saltos de diseño (CLS).', 'baloa-structure-auditor-seo' ),
                    'context'        => [ 'count' => $cls_count ],
                ];
            }

            // Check 9: OK check
            $ok_count = $total - $missing_alt_count - $empty_alt_count;
            if ( $ok_count > 0 ) {
                $checks[] = [
                    'id'       => 'images_with_alt',
                    'severity' => 'pass',
                    'category' => 'images',
                    /* translators: 1: number of images with alt, 2: total images count */
                    'message'  => sprintf( __( '%1$d/%2$d imágenes con alt correcto', 'baloa-structure-auditor-seo' ), $ok_count, $total ),
                    'context'  => [ 'ok' => $ok_count, 'total' => $total ],
                ];
            }
        }

        $details = [
            'total'         => $total,
            'noalt_count'   => count( $no_alt ),
            'emptyalt_count'=> count( $empty_alt ),
            'generic_count' => count( $generic_names ),
            'nolazy_count'  => count( $no_lazy ),
            'nonwebp_count' => count( $non_webp ),
            'samples'       => array_slice( $all, 0, 5 ),
            'images_list'   => $images_list
        ];

        return ScoringEngine::build_result( $checks, $details );
    }

    /**
     * Check if a filename is generic.
     *
     * @param string $filename The basename of the file.
     * @return bool
     */
    private static function is_generic_filename( string $filename ): bool {
        $name = pathinfo( $filename, PATHINFO_FILENAME );
        return (bool) preg_match( '/^(image|img|pic|photo|dsc|screenshot|capture|pantalla)[-_]?\d+$/i', $name );
    }
}

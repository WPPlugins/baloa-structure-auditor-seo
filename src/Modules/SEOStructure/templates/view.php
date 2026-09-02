<?php
/**
 * View template for SEO Structure module.
 *
 * @var array $data Context data passed from module.
 */
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="baloa-module-seo-structure" id="baloa-module-seostructure-root">
    
    <!-- Encabezado del Módulo -->
    <div class="baloa-module-header">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <div>
                <h3 class="baloa-module-title">
                    <span class="baloa-module-icon">📐</span>
                    <?php echo esc_html__( 'SEO Estructural & Jerarquía Narrativa', 'baloa-structure-auditor-seo' ); ?>
                </h3>
                <p class="baloa-module-desc">
                    <?php echo esc_html__( 'Inspecciona la arquitectura H1-H6 del documento, localiza fragmentos HTML en el DOM y resuelve rupturas de contexto para motores de IA.', 'baloa-structure-auditor-seo' ); ?>
                </p>
            </div>
            <div class="seostructure-quick-stats">
                <span class="stat-pill"><strong id="seostructure-stat-h1">1</strong> H1</span>
                <span class="stat-pill"><strong id="seostructure-stat-h2">0</strong> H2</span>
                <span class="stat-pill"><strong id="seostructure-stat-h3">0</strong> H3</span>
            </div>
        </div>
    </div>

    <!-- Inspector DOM & Miga de Pan (DOM Breadcrumbs) -->
    <div class="seostructure-inspector-card">
        <div class="seostructure-inspector-topbar">
            <div class="seostructure-breadcrumbs-root" id="seostructure-dom-breadcrumbs">
                <span class="dom-tag font-mono">body</span>
                <span class="dom-sep">›</span>
                <span class="dom-tag font-mono">main</span>
                <span class="dom-sep">›</span>
                <span class="dom-tag font-mono">section.hero</span>
                <span class="dom-sep">›</span>
                <span class="dom-tag font-mono active-tag">h3.subheading</span>
            </div>
            <div class="seostructure-actions-bar">
                <button type="button" class="btn-copy-action" id="btn-copy-xpath" title="Copiar XPath exacto">
                    📋 <?php echo esc_html__( 'Copiar XPath', 'baloa-structure-auditor-seo' ); ?>
                </button>
                <button type="button" class="btn-copy-action" id="btn-copy-css" title="Copiar Selector CSS">
                    🎯 <?php echo esc_html__( 'Copiar Selector CSS', 'baloa-structure-auditor-seo' ); ?>
                </button>
                <button type="button" class="btn-copy-action" id="btn-copy-snippet" title="Copiar Snippet HTML">
                    💻 <?php echo esc_html__( 'Copiar Snippet', 'baloa-structure-auditor-seo' ); ?>
                </button>
            </div>
        </div>

        <!-- Visor de Código Snippet HTML estilo IDE -->
        <div class="seostructure-code-viewer">
            <div class="code-viewer-header">
                <span class="code-lang-label">HTML SOURCE</span>
                <span class="code-location-label" id="seostructure-line-label">Línea 142 • /html/body/main/section[2]/h3[1]</span>
            </div>
            <div class="code-viewer-body" id="seostructure-code-snippet">
                <div class="code-line"><span class="line-num">140</span><span class="line-code">&lt;section class="hero-content"&gt;</span></div>
                <div class="code-line"><span class="line-num">141</span><span class="line-code">&nbsp;&nbsp;&lt;h1 class="main-title"&gt;Auditoría SEO de Estructura&lt;/h1&gt;</span></div>
                <div class="code-line error-line"><span class="line-num">142</span><span class="line-code">&nbsp;&nbsp;&lt;h3 class="subheading"&gt;Soluciones de Inteligencia Artificial&lt;/h3&gt; &lt;!-- ⚠️ SALTO DE H2 --&gt;</span></div>
                <div class="code-line"><span class="line-num">143</span><span class="line-code">&nbsp;&nbsp;&lt;p&gt;Procesamiento sintético de lenguaje...&lt;/p&gt;</span></div>
                <div class="code-line"><span class="line-num">144</span><span class="line-code">&lt;/section&gt;</span></div>
            </div>
        </div>
    </div>

    <!-- Contenedor del Stepper Workflow Interactivo 3-en-1 -->
    <div class="baloa-stepper-container" id="baloa-stepper-interactive-container">
        <!-- Renderizado dinámico vía seostructure.js -->
    </div>
</div>

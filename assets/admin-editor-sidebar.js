/**
 * Baloa Structure Auditor SEO - Gutenberg Editor Sidebar
 * Citations & Bibliography AI Assistant
 *
 * @package BaloaStructureAuditorSEO
 * @since   4.0.0
 */

(function (wp) {
  'use strict';

  if (!wp || !wp.plugins || !wp.editPost || !wp.element || !wp.components || !wp.data) {
    return;
  }

  const { registerPlugin } = wp.plugins;
  const { PluginSidebar, PluginSidebarMoreMenuItem } = wp.editPost;
  const { createElement: el, useState, useEffect, useCallback, Fragment } = wp.element;
  const { Button, Spinner, Notice, TabPanel } = wp.components;
  const { useSelect, useDispatch } = wp.data;
  const { createBlock } = wp.blocks;

  const cfg = window.BALOA_EDITOR || {
    ajax_url: '/wp-admin/admin-ajax.php',
    nonce: '',
    post_id: 0,
    post_url: '',
    post_title: '',
    is_premium: false,
    ai_active: false,
    i18n: {}
  };

  const i18n = cfg.i18n || {};

  // Ícono SVG de Baloa (Estilo Lucide BookMark / Shield)
  const BaloaIcon = el(
    'svg',
    {
      width: 20,
      height: 20,
      viewBox: '0 0 24 24',
      fill: 'none',
      stroke: 'currentColor',
      strokeWidth: 2,
      strokeLinecap: 'round',
      strokeLinejoin: 'round'
    },
    el('path', { d: 'M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z' }),
    el('path', { d: 'M6 6h10' }),
    el('path', { d: 'M6 10h10' }),
    el('path', { d: 'm9 16 2 2 4-4' })
  );

  /**
   * Aplana la estructura anidada de bloques de Gutenberg (Columnas, Grupos, Covers)
   */
  function flattenBlocks(blockList) {
    let result = [];
    if (!Array.isArray(blockList)) return result;
    for (let i = 0; i < blockList.length; i++) {
      const b = blockList[i];
      result.push(b);
      if (b.innerBlocks && b.innerBlocks.length > 0) {
        result = result.concat(flattenBlocks(b.innerBlocks));
      }
    }
    return result;
  }

  /**
   * Limpia etiquetas HTML de un string
   */
  function stripHtml(html) {
    if (!html) return '';
    return String(html).replace(/<[^>]+>/g, '').trim();
  }

  /**
   * Cuenta palabras de forma consistente
   */
  function countWords(text) {
    if (!text) return 0;
    const clean = stripHtml(text).replace(/[^\w\s\u00C0-\u017F]/gi, ' ').trim();
    if (!clean) return 0;
    return clean.split(/\s+/).filter(Boolean).length;
  }

  /**
   * Scroll y foco a un bloque del editor
   */
  function scrollToBlock(clientId, selectBlockFn) {
    if (!clientId) return;
    if (typeof selectBlockFn === 'function') {
      selectBlockFn(clientId);
    }
    setTimeout(() => {
      const domElem = document.getElementById(`block-${clientId}`);
      if (domElem && typeof domElem.scrollIntoView === 'function') {
        domElem.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }, 50);
  }

  /* ── PESTAÑA 1: ESTRUCTURA & JERARQUÍA (OUTLINE EN VIVO) ── */
  function TabOutline({ blocks, selectBlock, updateBlockAttributes, showToast }) {
    const flat = flattenBlocks(blocks);
    const headings = flat.filter((b) => b.name === 'core/heading');

    let h1Count = 0;
    let hasJumps = false;
    let prevLevel = 0;

    const analyzedHeadings = headings.map((h) => {
      const level = (h.attributes && h.attributes.level) || 2;
      const text = stripHtml((h.attributes && h.attributes.content) || '');
      if (level === 1) h1Count++;

      let jump = false;
      let jumpFrom = 0;
      if (prevLevel > 0 && level > prevLevel + 1) {
        jump = true;
        jumpFrom = prevLevel;
        hasJumps = true;
      }
      prevLevel = level;

      return {
        clientId: h.clientId,
        level,
        text,
        jump,
        jumpFrom,
        isEmpty: text.length === 0,
        isLong: text.length > 70
      };
    });

    const normalizeLevels = () => {
      let currentExpected = 1;
      let fixedCount = 0;

      analyzedHeadings.forEach((h, idx) => {
        if (idx === 0) {
          currentExpected = h.level <= 2 ? h.level : 2;
        } else {
          if (h.level > currentExpected + 1) {
            const correctedLevel = currentExpected + 1;
            updateBlockAttributes(h.clientId, { level: correctedLevel });
            currentExpected = correctedLevel;
            fixedCount++;
            return;
          }
          currentExpected = h.level;
        }
      });

      showToast(i18n.hierarchy_normalized || `✓ ${fixedCount} encabezados normalizados con éxito.`);
    };

    return el(
      'div',
      { className: 'baloa-tab-content' },

      el(
        'div',
        { className: 'baloa-outline-summary-card' },
        el(
          'div',
          { className: 'baloa-outline-summary-row' },
          el('strong', {}, i18n.outline_title || 'Árbol de Encabezados'),
          el('span', {}, `${headings.length} encabezados`)
        ),

        el(
          'div',
          { className: 'baloa-outline-alerts' },
          h1Count === 0 &&
            el('div', { className: 'baloa-outline-alert-item' }, '⚠️ ' + (i18n.missing_h1 || 'No hay ningún H1 en el contenido.')),
          h1Count > 1 &&
            el('div', { className: 'baloa-outline-alert-item' }, '⚠️ ' + (i18n.multiple_h1 || `Se detectaron ${h1Count} encabezados H1.`)),
          hasJumps &&
            el('div', { className: 'baloa-outline-alert-item' }, '⚠️ ' + (i18n.jump_detected || 'Existen saltos ilógicos de nivel (ej. H2 a H4).')),
          !hasJumps && h1Count <= 1 && headings.length > 0 &&
            el('div', { className: 'baloa-outline-alert-item baloa-outline-alert-item--ok' }, i18n.hierarchy_ok || '✓ Jerarquía semántica sin saltos.')
        )
      ),

      hasJumps &&
        el(
          'button',
          {
            type: 'button',
            className: 'baloa-sidebar-action-btn',
            style: { margin: '4px 0 10px 0' },
            onClick: normalizeLevels
          },
          '⚡ ' + (i18n.normalize_hierarchy || 'Normalizar niveles de encabezado')
        ),

      headings.length === 0 &&
        el('div', { className: 'baloa-sidebar-empty' }, i18n.no_headings || 'Aún no se han insertado encabezados en este post.'),

      headings.length > 0 &&
        el(
          'div',
          { className: 'baloa-outline-tree' },
          analyzedHeadings.map((h, i) =>
            el(
              'button',
              {
                key: `heading-${h.clientId}-${i}`,
                type: 'button',
                className: `baloa-outline-item baloa-outline-item--h${h.level}`,
                onClick: () => {
                  scrollToBlock(h.clientId, selectBlock);
                  showToast('✓ ' + (i18n.locate_heading || 'Encabezado enfocado en el editor'));
                }
              },
              el('span', { className: `baloa-heading-badge baloa-heading-badge--h${h.level}` }, `H${h.level}`),
              el('span', { className: 'baloa-heading-text' }, h.isEmpty ? `(${i18n.empty_heading || 'vacío'})` : h.text),
              h.jump && el('span', { className: 'baloa-heading-warning-pill' }, `Salto: H${h.jumpFrom}→H${h.level}`),
              h.isLong && el('span', { className: 'baloa-heading-warning-pill' }, '>70 car.')
            )
          )
        )
    );
  }

  /* ── PESTAÑA 2: AUDITOR DE IMÁGENES & ALT TEXT ── */
  function TabMedia({ blocks, selectBlock, updateBlockAttributes, showToast }) {
    const flat = flattenBlocks(blocks);
    const images = flat.filter((b) => b.name === 'core/image');

    const missingAltCount = images.filter((b) => {
      const alt = (b.attributes && b.attributes.alt) || '';
      return alt.trim().length === 0;
    }).length;

    return el(
      'div',
      { className: 'baloa-tab-content' },

      el(
        'div',
        { className: 'baloa-sidebar-stats-card' },
        el(
          'div',
          { className: 'baloa-sidebar-stats-row' },
          el('span', { className: 'baloa-sidebar-stats-title' }, i18n.total_images || 'Imágenes detectadas'),
          el('span', { className: 'baloa-sidebar-coverage-val' }, `${images.length}`)
        ),
        el(
          'div',
          { className: 'baloa-sidebar-stats-chips' },
          el('span', { className: 'baloa-stat-chip baloa-stat-chip--backed' }, `✓ ${images.length - missingAltCount} con ALT`),
          missingAltCount > 0 &&
            el('span', { className: 'baloa-stat-chip baloa-stat-chip--unbacked' }, `⚠️ ${missingAltCount} sin texto ALT`)
        )
      ),

      images.length === 0 &&
        el('div', { className: 'baloa-sidebar-empty' }, i18n.no_images || 'No se han insertado bloques de imagen.'),

      images.length > 0 &&
        el(
          'div',
          { className: 'baloa-sidebar-claims-list' },
          images.map((img, idx) => {
            const url = (img.attributes && img.attributes.url) || '';
            const alt = (img.attributes && img.attributes.alt) || '';
            const hasAlt = alt.trim().length > 0;
            const filename = url.split('/').pop() || `Imagen #${idx + 1}`;

            return el(
              'div',
              { key: `img-${img.clientId}-${idx}`, className: 'baloa-media-card' },
              el(
                'div',
                { className: 'baloa-media-card-top' },
                el(
                  'div',
                  { className: 'baloa-media-thumb-wrap' },
                  url
                    ? el('img', { src: url, alt: alt, className: 'baloa-media-thumb' })
                    : el('span', { style: { fontSize: '20px' } }, '🖼️')
                ),
                el(
                  'div',
                  { className: 'baloa-media-meta' },
                  el('div', { className: 'baloa-media-filename', title: filename }, filename),
                  el(
                    'span',
                    {
                      className: `baloa-media-status-badge ${
                        hasAlt ? 'baloa-media-status-badge--ok' : 'baloa-media-status-badge--warn'
                      }`
                    },
                    hasAlt ? '✓ ' + (i18n.has_alt || 'Con ALT') : '⚠️ ' + (i18n.missing_alt || 'Falta ALT')
                  )
                )
              ),

              el(
                'div',
                { className: 'baloa-media-input-group' },
                el('label', { className: 'baloa-media-input-label' }, 'Texto Alternativo (ALT):'),
                el('input', {
                  type: 'text',
                  className: 'baloa-media-alt-input',
                  placeholder: i18n.alt_placeholder || 'Describe la imagen para accesibilidad y SEO...',
                  value: alt,
                  onChange: (e) => {
                    updateBlockAttributes(img.clientId, { alt: e.target.value });
                  }
                })
              ),

              el(
                'div',
                { className: 'baloa-claim-actions' },
                el(
                  'button',
                  {
                    type: 'button',
                    className: 'baloa-claim-btn',
                    onClick: () => {
                      scrollToBlock(img.clientId, selectBlock);
                      showToast('✓ ' + (i18n.locate_image || 'Imagen localizada en el editor'));
                    }
                  },
                  '🎯 ' + (i18n.locate_image || 'Localizar en editor')
                )
              )
            );
          })
        )
    );
  }

  /* ── PESTAÑA 3: AEO & SNIPPETS ── */
  function TabAEO({ blocks, selectBlock, insertBlocks, showToast }) {
    const flat = flattenBlocks(blocks);

    const questions = [];
    for (let i = 0; i < flat.length; i++) {
      const b = flat[i];
      if (b.name === 'core/heading') {
        const text = stripHtml((b.attributes && b.attributes.content) || '');
        const isQuestion =
          /[?¿]/.test(text) ||
          /^(qué|cómo|cuándo|dónde|por qué|cuál|cuáles|quién|quiénes)\b/i.test(text.toLowerCase());

        if (isQuestion) {
          const nextBlock = flat[i + 1] || null;
          let answerSnippet = '';
          let words = 0;
          let isParagraph = false;

          if (nextBlock && nextBlock.name === 'core/paragraph') {
            isParagraph = true;
            answerSnippet = stripHtml((nextBlock.attributes && nextBlock.attributes.content) || '');
            words = countWords(answerSnippet);
          }

          questions.push({
            headingClientId: b.clientId,
            questionText: text,
            nextBlockClientId: nextBlock ? nextBlock.clientId : null,
            isParagraph,
            answerSnippet,
            words
          });
        }
      }
    }

    const insertFAQSection = () => {
      const faqHeading = createBlock('core/heading', {
        level: 2,
        content: 'Preguntas Frecuentes (FAQ)'
      });

      const q1 = createBlock('core/heading', {
        level: 3,
        content: '¿Qué es y cómo funciona este servicio?'
      });

      const a1 = createBlock('core/paragraph', {
        content:
          'Aquí redactas la respuesta directa en 40 a 60 palabras, definiendo claramente el concepto para capturar el fragmento destacado de Google y los resúmenes de inteligencia artificial.'
      });

      insertBlocks([faqHeading, q1, a1]);
      showToast(i18n.faq_inserted || '✓ Sección FAQ insertada al final del contenido.');
    };

    return el(
      'div',
      { className: 'baloa-tab-content' },

      el(
        'div',
        { className: 'baloa-sidebar-stats-card' },
        el(
          'div',
          { className: 'baloa-sidebar-stats-row' },
          el('span', { className: 'baloa-sidebar-stats-title' }, i18n.aeo_title || 'Preguntas AEO'),
          el('span', { className: 'baloa-sidebar-coverage-val' }, `${questions.length}`)
        ),
        el(
          'p',
          { className: 'baloa-sidebar-header-desc', style: { marginTop: '4px' } },
          i18n.answer_target || 'Objetivo de respuesta directa: entre 40 y 60 palabras bajo cada pregunta.'
        )
      ),

      el(
        'button',
        {
          type: 'button',
          className: 'baloa-sidebar-action-btn',
          onClick: insertFAQSection
        },
        '➕ ' + (i18n.insert_faq_section || 'Insertar Sección FAQ Estructurada')
      ),

      questions.length === 0 &&
        el(
          'div',
          { className: 'baloa-sidebar-empty' },
          i18n.no_questions ||
            'No se han detectado encabezados en forma de pregunta (¿Qué...?, ¿Cómo...?). Añade preguntas directas para capturar fragmentos en AI Overviews.'
        ),

      questions.length > 0 &&
        el(
          'div',
          { className: 'baloa-sidebar-claims-list' },
          questions.map((q, idx) => {
            const isOptimal = q.words >= 35 && q.words <= 65;
            const isShort = q.words > 0 && q.words < 35;
            const isLong = q.words > 65;

            return el(
              'div',
              { key: `aeo-${q.headingClientId}-${idx}`, className: 'baloa-aeo-card' },
              el(
                'div',
                { className: 'baloa-aeo-card-top' },
                el('h4', { className: 'baloa-aeo-question' }, q.questionText)
              ),

              q.isParagraph && q.answerSnippet &&
                el('div', { className: 'baloa-aeo-answer-box' }, `“${q.answerSnippet.slice(0, 120)}${q.answerSnippet.length > 120 ? '...' : ''}”`),

              el(
                'div',
                { className: 'baloa-aeo-metric-row' },
                el('span', {}, 'Longitud de respuesta:'),
                el(
                  'span',
                  {
                    className: `baloa-aeo-count-chip ${
                      isOptimal ? 'baloa-aeo-count-chip--optimal' : 'baloa-aeo-count-chip--warn'
                    }`
                  },
                  `${q.words} ${i18n.words_label || 'palabras'}`
                )
              ),

              isOptimal && el('p', { className: 'baloa-aeo-advice', style: { color: '#1e4620' } }, i18n.answer_optimal || '✓ Longitud ideal para AI Overviews y Perplexity.'),
              isShort && el('p', { className: 'baloa-aeo-advice', style: { color: '#856404' } }, i18n.answer_short || '⚠️ Respuesta algo breve (<35 palabras). Amplía con detalles concisos.'),
              isLong && el('p', { className: 'baloa-aeo-advice', style: { color: '#856404' } }, i18n.answer_long || '⚠️ Respuesta extensa (>65 palabras). Procura ser más directo.'),
              !q.isParagraph && el('p', { className: 'baloa-aeo-advice', style: { color: '#856404' } }, i18n.no_answer_block || '⚠️ No hay un párrafo directamente bajo este encabezado.'),

              el(
                'div',
                { className: 'baloa-claim-actions' },
                el(
                  'button',
                  {
                    type: 'button',
                    className: 'baloa-claim-btn',
                    onClick: () => {
                      scrollToBlock(q.headingClientId, selectBlock);
                      showToast('✓ Pregunta localizada en el editor');
                    }
                  },
                  '🎯 Localizar pregunta'
                )
              )
            );
          })
        )
    );
  }

  /* ── PESTAÑA 4: CITAS & FUENTES (SMART SOURCING AI) ── */
  function TabCitations({ liveContent, blocks, selectBlock, insertBlocks, showToast }) {
    const [loading, setLoading] = useState(false);
    const [sourcingData, setSourcingData] = useState(null);
    const [error, setError] = useState(null);

    const analyzeClaims = useCallback((force = true) => {
      setLoading(true);
      setError(null);

      const postUrl = cfg.post_url || window.location.href;

      jQuery.ajax({
        url: cfg.ajax_url,
        type: 'POST',
        dataType: 'json',
        data: {
          action: 'baloa_structure_auditor_seo_get_smart_sourcing',
          nonce: cfg.nonce,
          url: postUrl,
          html: liveContent,
          force_refresh: force ? 'true' : 'false'
        },
        success: (res) => {
          setLoading(false);
          if (res && res.success && res.data) {
            setSourcingData(res.data);
          } else {
            setError((res && res.data && res.data.message) || 'Error al analizar afirmaciones.');
          }
        },
        error: () => {
          setLoading(false);
          setError('Error de comunicación con el servidor al consultar el servicio de citas.');
        }
      });
    }, [liveContent]);

    const locateBlockForClaim = (claim) => {
      const phrase = (claim.text || '').toLowerCase().trim();
      const snippet = phrase.slice(0, 35);

      function searchBlock(blockList) {
        for (const b of blockList) {
          const text = (b.attributes && (b.attributes.content || b.attributes.value || '')) || '';
          if (typeof text === 'string' && text.toLowerCase().includes(snippet)) {
            return b;
          }
          if (b.innerBlocks && b.innerBlocks.length > 0) {
            const found = searchBlock(b.innerBlocks);
            if (found) return found;
          }
        }
        return null;
      }

      const match = searchBlock(blocks);
      if (match) {
        scrollToBlock(match.clientId, selectBlock);
        showToast('✓ Bloque seleccionado en el editor');
      } else {
        showToast('No se encontró el bloque exacto en pantalla.');
      }
    };

    const copyCitation = (claim, source) => {
      const phrase = (claim.text || '').replace(/[.]$/, '');
      const srcName = source.source_name || 'Fuente Oficial';
      const srcUrl = source.source_url || '';
      const text = `${phrase} [${srcName}] (${srcUrl}).`;

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
          showToast(i18n.citation_copied || '✓ Cita copiada al portapapeles.');
        });
      }
    };

    const insertBibliographyBlock = () => {
      if (!sourcingData || !sourcingData.sources || sourcingData.sources.length === 0) {
        showToast('No hay fuentes primarias sugeridas para insertar.');
        return;
      }

      const headingBlock = createBlock('core/heading', {
        level: 3,
        content: i18n.biblio_heading || 'Referencias y Fuentes Consultadas'
      });

      const listItemsHtml = sourcingData.sources
        .map((src) => {
          const title = src.source_name || 'Fuente Oficial';
          const url = src.source_url || '#';
          const anchor = src.suggested_anchor ? ` - <em>${src.suggested_anchor}</em>` : '';
          const tier = src.tier_label ? ` [${src.tier_label}]` : '';
          return `<li><a href="${url}" target="_blank" rel="noopener noreferrer">${title}</a>${tier}${anchor}</li>`;
        })
        .join('');

      const listBlock = createBlock('core/list', {
        ordered: true,
        values: `<ol>${listItemsHtml}</ol>`
      });

      insertBlocks([headingBlock, listBlock]);
      showToast(i18n.biblio_success || '✓ Bloque de referencias insertado al pie del post.');
    };

    const claims = (sourcingData && sourcingData.claims) || [];
    const coverage = (sourcingData && typeof sourcingData.coverage_ratio !== 'undefined') ? sourcingData.coverage_ratio : null;
    const backedCount = (sourcingData && sourcingData.backed_count) || 0;
    const unbackedCount = (sourcingData && sourcingData.unbacked_count) || 0;

    return el(
      'div',
      { className: 'baloa-tab-content' },

      el(
        'button',
        {
          type: 'button',
          className: 'baloa-sidebar-action-btn',
          disabled: loading,
          onClick: () => analyzeClaims(true)
        },
        loading ? el(Spinner, {}) : '🔍 ' + (sourcingData ? (i18n.reanalyze_btn || 'Reanalizar texto en vivo') : (i18n.analyze_btn || 'Analizar respaldo con IA'))
      ),

      error && el(Notice, { status: 'error', isDismissible: true, onDismiss: () => setError(null) }, error),

      sourcingData && el(
        'div',
        { className: 'baloa-sidebar-stats-card' },
        el(
          'div',
          { className: 'baloa-sidebar-stats-row' },
          el('span', { className: 'baloa-sidebar-stats-title' }, 'Cobertura Factual'),
          el('span', { className: 'baloa-sidebar-coverage-val' }, `${coverage}%`)
        ),
        el(
          'div',
          { className: 'baloa-sidebar-stats-chips' },
          el('span', { className: 'baloa-stat-chip baloa-stat-chip--backed' }, `✓ ${backedCount} respaldadas`),
          el('span', { className: 'baloa-stat-chip baloa-stat-chip--unbacked' }, `⚠️ ${unbackedCount} sin fuente`)
        )
      ),

      sourcingData && claims.length > 0 && el(
        'div',
        { className: 'baloa-sidebar-claims-list' },
        claims.map((claim, idx) => {
          const isBacked = claim.verification_status === 'backed';
          const primarySource = (claim.sources && claim.sources[0]) || null;

          return el(
            'div',
            { key: `claim-${idx}`, className: 'baloa-claim-card' },
            el(
              'div',
              { className: 'baloa-claim-card-top' },
              el('span', { className: 'baloa-claim-type' }, claim.type_label || 'Afirmación'),
              el(
                'span',
                { className: `baloa-claim-status-badge ${isBacked ? 'baloa-claim-status-badge--backed' : 'baloa-claim-status-badge--unbacked'}` },
                isBacked ? (i18n.backed_badge || 'Respaldada') : (i18n.unbacked_badge || 'Sin Fuente')
              )
            ),
            el('p', { className: 'baloa-claim-phrase' }, `“${claim.text}”`),

            primarySource && el(
              'div',
              { className: 'baloa-suggested-source-box' },
              el(
                'div',
                { className: 'baloa-source-title-row' },
                el('span', { className: 'baloa-source-name' }, primarySource.source_name),
                primarySource.tier_label && el('span', { className: 'baloa-source-tier-pill' }, primarySource.tier_label)
              ),
              primarySource.suggested_anchor && el(
                'div',
                { className: 'baloa-source-anchor-wrap' },
                'Anchor sugerido: ',
                el('span', { className: 'baloa-source-anchor-val' }, primarySource.suggested_anchor)
              ),
              primarySource.source_url && el(
                'a',
                {
                  href: primarySource.source_url,
                  target: '_blank',
                  rel: 'noopener noreferrer',
                  className: 'baloa-source-link-out'
                },
                'Visitar fuente oficial ↗'
              )
            ),

            el(
              'div',
              { className: 'baloa-claim-actions' },
              el(
                'button',
                {
                  type: 'button',
                  className: 'baloa-claim-btn',
                  onClick: () => locateBlockForClaim(claim),
                  title: i18n.locate_block || 'Localizar bloque en el editor'
                },
                '🎯 Localizar'
              ),
              primarySource && el(
                'button',
                {
                  type: 'button',
                  className: 'baloa-claim-btn',
                  onClick: () => copyCitation(claim, primarySource),
                  title: i18n.copy_citation || 'Copiar cita formateada'
                },
                '📋 Copiar Cita'
              )
            )
          );
        })
      ),

      sourcingData && sourcingData.sources && sourcingData.sources.length > 0 && el(
        'button',
        {
          type: 'button',
          className: 'baloa-sidebar-biblio-btn',
          onClick: insertBibliographyBlock
        },
        '📚 ' + (i18n.insert_biblio || 'Insertar Bibliografía al final')
      ),

      !sourcingData && !loading && el(
        'div',
        { className: 'baloa-sidebar-empty' },
        el('p', {}, i18n.no_claims || 'Haz clic en "Analizar respaldo con IA" para examinar las afirmaciones factuales y sugerir fuentes oficiales.')
      )
    );
  }

  /* ── COMPONENTE PRINCIPAL: BALOA EDITOR ASSISTANT ── */
  function BaloaAssistantSidebar() {
    const [toast, setToast] = useState(null);

    const liveContent = useSelect((select) => {
      const editor = select('core/editor');
      return editor ? editor.getEditedPostContent() : '';
    }, []);

    const blocks = useSelect((select) => {
      const blockEditor = select('core/block-editor');
      return blockEditor ? blockEditor.getBlocks() : [];
    }, []);

    const { selectBlock, insertBlocks, updateBlockAttributes } = useDispatch('core/block-editor');

    const showToast = (msg) => {
      setToast(msg);
      setTimeout(() => setToast(null), 3500);
    };

    const tabs = [
      {
        name: 'outline',
        title: '📑 ' + (i18n.tab_outline || 'Estructura'),
        className: 'baloa-tab-btn-outline'
      },
      {
        name: 'media',
        title: '🖼️ ' + (i18n.tab_media || 'Imágenes'),
        className: 'baloa-tab-btn-media'
      },
      {
        name: 'aeo',
        title: '💡 ' + (i18n.tab_aeo || 'AEO'),
        className: 'baloa-tab-btn-aeo'
      },
      {
        name: 'citations',
        title: '📚 ' + (i18n.tab_citations || 'Citas'),
        className: 'baloa-tab-btn-citations'
      }
    ];

    return el(
      'div',
      { className: 'baloa-editor-sidebar-wrap' },

      toast && el('div', { className: 'baloa-sidebar-toast' }, toast),

      el(
        'div',
        { className: 'baloa-sidebar-header' },
        el('h3', { className: 'baloa-sidebar-header-title' }, BaloaIcon, i18n.assistant_title || 'Baloa Editor Assistant'),
        el('p', { className: 'baloa-sidebar-header-desc' }, i18n.assistant_subtitle || 'Copiloto de estructura, medios, AEO y citas en tiempo real.')
      ),

      el(
        TabPanel,
        {
          className: 'baloa-tab-panel',
          activeClass: 'is-active',
          tabs: tabs
        },
        (tab) => {
          if (tab.name === 'outline') {
            return el(TabOutline, {
              blocks,
              selectBlock,
              updateBlockAttributes,
              showToast
            });
          }
          if (tab.name === 'media') {
            return el(TabMedia, {
              blocks,
              selectBlock,
              updateBlockAttributes,
              showToast
            });
          }
          if (tab.name === 'aeo') {
            return el(TabAEO, {
              blocks,
              selectBlock,
              insertBlocks,
              showToast
            });
          }
          if (tab.name === 'citations') {
            return el(TabCitations, {
              liveContent,
              blocks,
              selectBlock,
              insertBlocks,
              showToast
            });
          }
          return null;
        }
      )
    );
  }

  // Registro del plugin en Gutenberg con compatibilidad hacia atrás
  registerPlugin('baloa-citations-sidebar', {
    render: function () {
      return el(
        Fragment,
        {},
        el(PluginSidebarMoreMenuItem, {
          target: 'baloa-citations',
          icon: BaloaIcon
        }, i18n.assistant_title || 'Baloa Editor Assistant'),
        el(PluginSidebar, {
          name: 'baloa-citations',
          title: i18n.assistant_title || 'Baloa Editor Assistant',
          icon: BaloaIcon
        }, el(BaloaAssistantSidebar, {}))
      );
    }
  });

  // Auto-apertura si se pasa #baloa-sidebar=citations en la URL
  window.addEventListener('load', () => {
    if (window.location.hash.includes('baloa-sidebar=citations')) {
      setTimeout(() => {
        const editPost = wp.data.dispatch('core/edit-post');
        if (editPost && typeof editPost.openGeneralSidebar === 'function') {
          editPost.openGeneralSidebar('baloa-citations-sidebar/baloa-citations');
        }
      }, 700);
    }
  });

})(window.wp);

window.BALOA_Admin = window.BALOA_Admin || {};
/* global BALOA, jQuery */
jQuery(function ($) {
  

  const admin = window.BALOA_Admin;

  let dropdownLoaded = false;

  admin.updateReadabilityPreview = function () {
    const $panel = $('#baloa-readability-preview-panel');
    if (!$panel.length) return;

    if (admin.state.activeModule !== 'readability' || !admin.state.lastDashboardResult) {
      $panel.hide();
      return;
    }

    $panel.fadeIn('fast');

    // Cargar selector de posts una sola vez
    if (!dropdownLoaded) {
      loadLatestPostsDropdown();
    }

    const d = admin.state.lastDashboardResult;
    const readability = d.readability || {};
    const details = readability.details || {};
    const samples = details.samples || {};
    const longSentences = samples.long_sentences || [];

    // 1. Ejecutar y renderizar auditoría ortográfica (LanguageTool)
    const $suggestionsList = $('#baloa-spelling-suggestions-list');
    $suggestionsList.html('<div style="color:var(--text-muted); font-size:12px; font-style:italic;">Analizando texto en vivo...</div>');

    // Combinar las oraciones largas complejas para buscar errores gramaticales u ortográficos en ellas
    const textToCheck = longSentences.join(' ');
    
    if (textToCheck.trim() === '') {
      $suggestionsList.html('<div style="color:var(--green); font-size:12px; font-weight:bold;">✓ No se encontraron oraciones complejas ni problemas ortográficos iniciales.</div>');
    } else {
      $.ajax({
        url: BALOA.ajax_url,
        method: 'POST',
        data: {
          action: 'baloa_structure_auditor_seo_check_grammar',
          nonce: BALOA.nonce,
          text: textToCheck
        },
        success: function(res) {
          if (res.success && res.data.suggestions && res.data.suggestions.length > 0) {
            $suggestionsList.empty();
            res.data.suggestions.forEach(function(s) {
              const badgeCls = s.type === 'TYPOS' ? 'background:rgba(239, 68, 68, 0.15); color:#ef4444; border:1px solid rgba(239, 68, 68, 0.25);' : 'background:rgba(245, 158, 11, 0.15); color:#f59e0b; border:1px solid rgba(245, 158, 11, 0.25);';
              const badgeLabel = s.type === 'TYPOS' ? 'Ortografía' : 'Estilo/Gramática';
              
              let html = '<div style="background:var(--bg-primary); border:1px solid var(--border); border-radius:6px; padding:10px 12px; display:flex; flex-direction:column; gap:4px;">' +
                '<div style="display:flex; justify-content:space-between; align-items:center;">' +
                  '<span style="font-size:10px; font-weight:700; text-transform:uppercase; padding:2px 6px; border-radius:4px; ' + badgeCls + '">' + badgeLabel + '</span>' +
                  (s.replacements.length > 0 ? '<span style="font-size:11px; color:var(--text-muted);">Sugerido: <strong style="color:var(--green);">' + admin.escHtml(s.replacements.join(', ')) + '</strong></span>' : '') +
                '</div>' +
                '<div style="font-size:12px; color:var(--text-primary); font-family:monospace; margin-top:4px;">"...' + admin.escHtml(s.context) + '..."</div>' +
                '<div style="font-size:11px; color:var(--text-secondary); margin-top:2px;">' + admin.escHtml(s.message) + '</div>' +
              '</div>';
              $suggestionsList.append(html);
            });
          } else {
            $suggestionsList.html('<div style="color:var(--green); font-size:12px; font-weight:bold;">✓ El texto no contiene faltas de ortografía o gramática según LanguageTool.</div>');
          }
        },
        error: function() {
          $suggestionsList.html('<div style="color:var(--text-muted); font-size:12px; font-style:italic;">No se pudo conectar con el auditor de LanguageTool.</div>');
        }
      });
    }
  };

  // Cargar posts locales en el dropdown
  function loadLatestPostsDropdown() {
    const $select = $('#baloa-readability-post-select');
    $.ajax({
      url: BALOA.ajax_url,
      method: 'POST',
      data: {
        action: 'baloa_structure_auditor_seo_get_latest_posts',
        nonce: BALOA.nonce
      },
      success: function(res) {
        if (res.success && res.data.posts) {
          dropdownLoaded = true;
          $select.empty().append('<option value="">-- Selecciona una entrada o página --</option>');
          res.data.posts.forEach(function(p) {
            $select.append('<option value="' + admin.escHtml(p.url) + '">' + admin.escHtml(p.title) + '</option>');
          });
        }
      }
    });
  }

  // Lanzar análisis al cambiar el selector
  $(document).on('change', '#baloa-readability-post-select', function() {
    const url = $(this).val();
    if (url) {
      $('#baloa-url-input').val(url);
      $('#baloa-analyze-btn-dash').trigger('click');
    }
  });

  // Asistente Improver de Párrafos con IA
  $(document).on('click', '#baloa-ai-readability-btn', function () {
    const text = $('#baloa-ai-readability-input').val().trim();
    const $status = $('#baloa-ai-readability-status');
    const $resultBox = $('#baloa-ai-readability-result-box');
    const $resultText = $('#baloa-ai-readability-result-text');

    if (!text) {
      alert('Introduce un párrafo para reescribir.');
      return;
    }

    $status.text('Reescribiendo con IA...');
    $resultBox.hide();

    $.ajax({
      url: BALOA.ajax_url,
      method: 'POST',
      data: {
        action: 'baloa_structure_auditor_seo_improve_readability',
        nonce: BALOA.nonce,
        text: text
      },
      success: function(res) {
        $status.text('');
        if (res.success) {
          $resultText.text(res.data.rewritten);
          $resultBox.fadeIn('fast');
        } else {
          alert('Error: ' + res.data.message);
        }
      },
      error: function(err) {
        $status.text('');
        alert('Esta característica requiere una clave API configurada de Gemini o OpenAI en Ajustes.');
      }
    });
  });
});

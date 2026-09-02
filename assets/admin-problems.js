(function () {
  const admin = window.BALOA_Admin;

  admin.applyProblemsFilters = function () {
    if ( typeof BALOA !== 'undefined' && ! BALOA.is_premium && ['llms', 'aeo', 'cwv'].includes(admin.state.activeModule) ) {
      return;
    }

    if ( typeof admin.updateSocialPreview === 'function' ) {
      admin.updateSocialPreview();
    }
    if ( typeof admin.updateStructuralPreview === 'function' ) {
      admin.updateStructuralPreview();
    }
    if ( typeof admin.updateSerpPreview === 'function' ) {
      admin.updateSerpPreview();
    }
    if ( typeof admin.updateSchemaPreview === 'function' ) {
      admin.updateSchemaPreview();
    }
    if ( typeof admin.updateReadabilityPreview === 'function' ) {
      admin.updateReadabilityPreview();
    }
    if ( typeof admin.updateLinksPreview === 'function' ) {
      admin.updateLinksPreview();
    }
    if ( typeof admin.updateImagesPreview === 'function' ) {
      admin.updateImagesPreview();
    }
    if ( typeof admin.updateKeywordPreview === 'function' ) {
      admin.updateKeywordPreview();
    }
    if ( typeof admin.updateAeoPreview === 'function' ) {
      admin.updateAeoPreview();
    }
    if ( typeof admin.updateCwvPreview === 'function' ) {
      admin.updateCwvPreview();
    }
    if ( typeof admin.updateLlmsPreview === 'function' ) {
      admin.updateLlmsPreview();
    }
  };

  admin.updateFilterChipCounts = function () {
    // Reactively managed by Alpine
  };

  admin.renderProblemsAccordion = function (problemsList) {
    // Reactively managed by Alpine
  };

  admin.renderQuickWinsAndCorrectos = function (problems, correctos) {
    // Reactively managed by Alpine
  };

  // La búsqueda y el borrado del filtro se manejan reactivamente por Alpine.js

  document.addEventListener('click', function(e) {
    const autofixAllBtn = e.target.closest('#btn-autofix-all-problems');
    if (!autofixAllBtn) return;
    e.preventDefault();
    
    const fixableProblems = admin.state.globalProblems.filter(p => p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present');
    if (fixableProblems.length === 0) return;

    autofixAllBtn.disabled = true;
    autofixAllBtn.style.opacity = '0.7';

    const urlInput = document.getElementById('baloa-url-input');
    const analyzedUrl = ((urlInput ? urlInput.value : '') || BALOA.post_url || '').replace(/\/$/, '');
    
    const fixesData = fixableProblems.map(p => ({
      id: p.id,
      module: p.module,
      url: analyzedUrl
    }));

    if (typeof admin.executeSequentialAutofixes === 'function') {
      admin.executeSequentialAutofixes(
        fixesData,
        function(current, total) {
          autofixAllBtn.textContent = '⏳ Aplicando (' + current + '/' + total + ')...';
        },
        function(result) {
          autofixAllBtn.textContent = '✨ Aplicar todos los Auto-fixes';
          autofixAllBtn.style.opacity = '1';
          autofixAllBtn.disabled = false;
          autofixAllBtn.style.display = 'none';
          
          const analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
          if (analyzeBtnDash) {
            analyzeBtnDash.click();
          }
        }
      );
    }
  });

  document.addEventListener('click', function(e) {
    const qwApplyBtn = e.target.closest('#btn-qw-apply');
    if (!qwApplyBtn) return;
    e.preventDefault();
    
    const isWp = admin.state.lastDashboardResult && admin.state.lastDashboardResult.wordpress_data && admin.state.lastDashboardResult.wordpress_data.is_wordpress;
    
    if (isWp) {
      const items = admin.state.wpActiveTab === 'posts' ? admin.state.wpPosts : admin.state.wpPages;
      const allFixes = [];

      items.forEach(item => {
        const problems = item.problems || [];
        problems.forEach(p => {
          if (p.supports_autofix === true && p.id !== 'llms_txt_present' && p.id !== 'llms_full_txt_present') {
            allFixes.push({
              id: p.id,
              module: p.module,
              url: item.url,
              postTitle: item.title
            });
          }
        });
      });

      if (allFixes.length === 0) {
        alert('No hay sugerencias automáticas para aplicar en este lote.');
        return;
      }

      qwApplyBtn.disabled = true;
      qwApplyBtn.style.opacity = '0.7';

      if (typeof admin.executeSequentialAutofixes === 'function') {
        admin.executeSequentialAutofixes(
          allFixes,
          function(current, total, currentFix) {
            qwApplyBtn.textContent = '⏳ Aplicando (' + current + '/' + total + ') - ' + (currentFix.postTitle || '');
          },
          function(result) {
            qwApplyBtn.textContent = '🌟 Aplicar todas las sugerencias';
            qwApplyBtn.style.opacity = '1';
            qwApplyBtn.disabled = false;
            
            items.forEach(item => {
              const cacheKey = 'baloa_structure_auditor_seo_wp_cache_' + encodeURIComponent(item.url);
              localStorage.removeItem(cacheKey);
              item.score = null;
              item.problems = null;
              item.results = null;
            });

            if (typeof admin.renderWpPostsList === 'function') admin.renderWpPostsList(admin.state.wpIsLocal);
            if (typeof admin.updateWpSummaryKpi === 'function') admin.updateWpSummaryKpi();
            if (typeof admin.lazyAnalyzeWpContent === 'function') admin.lazyAnalyzeWpContent(admin.state.wpIsLocal);
          }
        );
      }
    } else {
      if (!admin.state.globalProblems || admin.state.globalProblems.length === 0) return;
      
      const qws = admin.state.globalProblems.slice(0, 3);
      const fixableQws = qws.filter(q => q.supports_autofix === true && q.id !== 'llms_txt_present' && q.id !== 'llms_full_txt_present');
      
      if (fixableQws.length === 0) {
        alert('Las sugerencias sugeridas actualmente requieren acción manual (puedes hacer click en "Auto-fix" en cada problema para ver los detalles).');
        return;
      }

      qwApplyBtn.disabled = true;
      qwApplyBtn.style.opacity = '0.7';

      const urlInput = document.getElementById('baloa-url-input');
      const analyzedUrl = ((urlInput ? urlInput.value : '') || BALOA.post_url || '').replace(/\/$/, '');
      
      const fixesData = fixableQws.map(q => ({
        id: q.id,
        module: q.module,
        url: analyzedUrl
      }));

      if (typeof admin.executeSequentialAutofixes === 'function') {
        admin.executeSequentialAutofixes(
          fixesData,
          function(current, total) {
            qwApplyBtn.textContent = '⏳ Aplicando (' + current + '/' + total + ')...';
          },
          function(result) {
            qwApplyBtn.textContent = '🌟 Aplicar todas las sugerencias';
            qwApplyBtn.style.opacity = '1';
            qwApplyBtn.disabled = false;
            
            const analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
            if (analyzeBtnDash) {
              analyzeBtnDash.click();
            }
          }
        );
      }
    }
  });
})();

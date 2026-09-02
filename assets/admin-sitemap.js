(function () {
  const admin = window.BALOA_Admin;
  let isBatchRunning = false;

  admin.saveSitemapState = function () {
    try {
      localStorage.setItem('baloa_structure_auditor_seo_sitemap_state', JSON.stringify(admin.state.sitemapState));
    } catch (e) {
      console.error('[BALOA] Error al guardar sitemap en localStorage:', e);
    }
  };

  admin.restoreSitemapState = function () {
    try {
      const stateStr = localStorage.getItem('baloa_structure_auditor_seo_sitemap_state');
      if (stateStr) {
        const state = JSON.parse(stateStr);
        if (state && Array.isArray(state.urls)) {
          admin.state.sitemapState = state;
          const sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
          if (sitemapUrlInput) {
            sitemapUrlInput.value = admin.state.sitemapState.sitemap_url || BALOA.home_url || '';
          }
          admin.renderSitemapTable();
          admin.updateSelectAllCheckbox();
          return true;
        }
      }
    } catch (e) {
      console.error('[BALOA] Error al restaurar sitemap de localStorage:', e);
    }
    return false;
  };

  admin.updateSelectAllCheckbox = function () {
    // Reactively managed by Alpine
  };

  admin.renderSitemapTable = function () {
    // Reactively managed by Alpine
  };

  admin.updateRowUI = function (idx) {
    // Reactively managed by Alpine
  };

  admin.resetBatchUI = function () {
    isBatchRunning = false;
    if (window.baloaDashboardState) {
      window.baloaDashboardState.isSitemapBatchRunning = false;
      setTimeout(function() {
        window.baloaDashboardState.sitemapProgressVisible = false;
      }, 3000);
    }
  };

  admin.analyzeUrlsInBatch = function (indices, keyword) {
    if (isBatchRunning || indices.length === 0) return;
    isBatchRunning = true;

    if (window.baloaDashboardState) {
      window.baloaDashboardState.isSitemapBatchRunning = true;
      window.baloaDashboardState.sitemapProgressVisible = true;
      window.baloaDashboardState.sitemapProgressCount = '0/' + indices.length;
      window.baloaDashboardState.sitemapProgressPercent = '0%';
      window.baloaDashboardState.sitemapProgressBarWidth = '0%';
    }

    const total = indices.length;
    let completed = 0;

    const urlsToAnalyze = indices.map(idx => admin.state.sitemapState.urls[idx].url);

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_batch_create');
    params.append('nonce', BALOA.nonce);
    urlsToAnalyze.forEach(u => params.append('urls[]', u));
    params.append('keyword', keyword);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      if (!res.success) {
        alert('Error al iniciar el lote: ' + (res.data?.message || 'Desconocido'));
        admin.resetBatchUI();
        return;
      }

      const jobId = res.data.job_id;
      admin.state.sitemapState.job_id = jobId;
      admin.saveSitemapState();
      let currentIndex = 0;

      function processNext() {
        if (currentIndex >= total) {
          admin.resetBatchUI();
          return;
        }

        const targetIndex = indices[currentIndex];
        const item = admin.state.sitemapState.urls[targetIndex];
        
        item.loading = true;

        const paramsUrl = new URLSearchParams();
        paramsUrl.append('action', 'baloa_structure_auditor_seo_batch_analyze_url');
        paramsUrl.append('nonce', BALOA.nonce);
        paramsUrl.append('job_id', jobId);
        paramsUrl.append('url', item.url);
        paramsUrl.append('keyword', keyword);

        fetch(BALOA.ajax_url, {
          method: 'POST',
          body: paramsUrl,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        })
        .then(r => r.json())
        .then(analysisRes => {
          item.loading = false;
          if (analysisRes.success && analysisRes.data.status === 'ok') {
            const summary = analysisRes.data.summary;
            item.score = summary.global;
            item.issues = summary.issues || [];
          } else {
            item.score = 0;
            item.issues = [analysisRes.data?.message || analysisRes.data?.error || 'Error al analizar la página.'];
          }
          admin.saveSitemapState();
        })
        .catch(() => {
          item.loading = false;
          item.score = 0;
          item.issues = ['Error de red al conectar con el servidor.'];
          admin.saveSitemapState();
        })
        .finally(() => {
          completed++;
          currentIndex++;
          
          const percent = Math.round((completed / total) * 100);
          if (window.baloaDashboardState) {
            window.baloaDashboardState.sitemapProgressCount = completed + '/' + total;
            window.baloaDashboardState.sitemapProgressPercent = percent + '%';
            window.baloaDashboardState.sitemapProgressBarWidth = percent + '%';
          }

          setTimeout(processNext, 500);
        });
      }

      processNext();
    })
    .catch(() => {
      alert('Error al conectar con el servidor para crear el lote.');
      admin.resetBatchUI();
    });
  };

  admin.initSitemapExplorer = function () {
    const discoverBtn = document.getElementById('baloa-sitemap-discover-btn');
    if (discoverBtn) {
      discoverBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
        const sitemapUrl = sitemapUrlInput ? sitemapUrlInput.value.trim() : '';
        if (!sitemapUrl) {
          alert('Por favor, ingresa una URL válida.');
          return;
        }

        discoverBtn.disabled = true;
        const scanStatus = document.getElementById('baloa-sitemap-scan-status');
        if (scanStatus) {
          scanStatus.textContent = '⏳ Descubriendo páginas del sitio...';
          scanStatus.style.display = 'block';
        }

        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_fetch_sitemap');
        params.append('nonce', BALOA.nonce);
        params.append('url', sitemapUrl);

        fetch(BALOA.ajax_url, {
          method: 'POST',
          body: params,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        })
        .then(r => r.json())
        .then(res => {
          if (res.success && res.data && Array.isArray(res.data.urls)) {
            admin.state.sitemapState.sitemap_url = sitemapUrl;
            admin.state.sitemapState.urls = res.data.urls.map(item => ({
              url: item.url,
              lastmod: item.lastmod || '—',
              score: null,
              issues: null
            }));
            admin.saveSitemapState();
            admin.renderSitemapTable();
            if (scanStatus) {
              scanStatus.textContent = '✓ Páginas descubiertas con éxito.';
              setTimeout(() => {
                scanStatus.style.display = 'none';
              }, 3000);
            }
          } else {
            if (scanStatus) {
              scanStatus.innerHTML = '<span style="color:var(--red)">✗ ' + admin.escHtml(res.data?.message || 'No se pudo leer el sitemap.') + '</span>';
            }
          }
        })
        .catch(() => {
          if (scanStatus) {
            scanStatus.innerHTML = '<span style="color:var(--red)">✗ Error de conexión al escanear sitemap.</span>';
          }
        })
        .finally(() => {
          discoverBtn.disabled = false;
        });
      });
    }

    document.addEventListener('change', function(e) {
      const selectAll = e.target.closest('#baloa-sitemap-select-all');
      if (selectAll) {
        const isChecked = selectAll.checked;
        document.querySelectorAll('.sitemap-row-checkbox').forEach(el => el.checked = isChecked);
        admin.state.sitemapState.urls.forEach(item => {
          item.selected = isChecked;
        });
        admin.saveSitemapState();
      }
    });

    document.addEventListener('change', function(e) {
      const rowCheckbox = e.target.closest('.sitemap-row-checkbox');
      if (rowCheckbox) {
        const tr = rowCheckbox.closest('tr');
        if (tr) {
          const index = parseInt(tr.getAttribute('data-index'));
          admin.state.sitemapState.urls[index].selected = rowCheckbox.checked;
          admin.saveSitemapState();
          admin.updateSelectAllCheckbox();
        }
      }
    });

    const batchBtn = document.getElementById('baloa-sitemap-batch-btn');
    if (batchBtn) {
      batchBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const batchKeywordInput = document.getElementById('baloa-sitemap-batch-keyword');
        const keyword = batchKeywordInput ? batchKeywordInput.value.trim() : '';
        
        const selectedIndices = [];
        admin.state.sitemapState.urls.forEach((item, index) => {
          if (item.selected !== false) {
            selectedIndices.push(index);
          }
        });

        if (selectedIndices.length === 0) {
          alert('Por favor, selecciona al menos una página para analizar.');
          return;
        }

        admin.analyzeUrlsInBatch(selectedIndices, keyword);
      });
    }

    document.addEventListener('click', function(e) {
      const sitemapQuickBtn = e.target.closest('.btn-sitemap-quick');
      if (sitemapQuickBtn) {
        e.preventDefault();
        const index = parseInt(sitemapQuickBtn.getAttribute('data-index'));
        admin.analyzeUrlsInBatch([index], '');
      }
    });

    const clearBtn = document.getElementById('baloa-sitemap-clear-btn');
    if (clearBtn) {
      clearBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (confirm('¿Estás seguro de que deseas limpiar la lista de páginas descubiertas?')) {
          admin.state.sitemapState = { sitemap_url: '', urls: [] };
          admin.saveSitemapState();
          admin.renderSitemapTable();
        }
      });
    }

    document.addEventListener('click', function(e) {
      const sitemapDetailBtn = e.target.closest('.btn-sitemap-detail');
      if (sitemapDetailBtn) {
        e.preventDefault();
        const url = sitemapDetailBtn.getAttribute('data-url');
        if (!url) return;

        const urlInput = document.getElementById('baloa-url-input');
        if (urlInput) urlInput.value = url;

        document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
        const resumenNav = document.querySelector('.nav-item[data-module="resumen"]');
        if (resumenNav) resumenNav.classList.add('active');

        const viewSitemap = document.getElementById('view-sitemap');
        if (viewSitemap) viewSitemap.style.display = 'none';
        const viewResumen = document.getElementById('view-resumen');
        if (viewResumen) viewResumen.style.display = 'block';

        const analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
        if (analyzeBtnDash) analyzeBtnDash.click();
      }
    });

    const sitemapExportBtn = document.getElementById('baloa-sitemap-export-btn');
    if (sitemapExportBtn) {
      sitemapExportBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const jobId = admin.state.sitemapState.job_id;
        if (!jobId) {
          alert('No hay un identificador de lote disponible para exportar.');
          return;
        }
        const downloadUrl = BALOA.ajax_url + '?action=bsa_export_batch_csv&nonce=' + BALOA.nonce + '&job_id=' + jobId;
        window.location.href = downloadUrl;
      });
    }

    const hasState = admin.restoreSitemapState();
    if (!hasState && BALOA.home_url) {
      const defaultSitemap = BALOA.home_url.replace(/\/$/, '') + '/wp-sitemap.xml';
      const sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
      if (sitemapUrlInput) sitemapUrlInput.value = defaultSitemap;
      setTimeout(function() {
        const discoverBtn = document.getElementById('baloa-sitemap-discover-btn');
        if (discoverBtn) discoverBtn.click();
      }, 500);
    }
  };

  admin.initSitemapExplorer();
})();

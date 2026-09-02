 (function () {
  var adminTarget = window.BALOA_Admin || window.admin || {};

  if (adminTarget.registerView) {
    adminTarget.registerView('sitemap', {
      initialized: false,
      loaded: false,
      rendered: false,
      healthy: true,
      error: null,

      init: function() {
        var self = this;

        var discoverBtn = document.getElementById('baloa-sitemap-discover-btn');
        if (discoverBtn) {
          discoverBtn.addEventListener('click', function(e) {
            e.preventDefault();
            var sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
            var sitemapUrl = sitemapUrlInput ? sitemapUrlInput.value.trim() : '';
            if (!sitemapUrl) {
              alert('Por favor, ingresa una URL válida.');
              return;
            }

            discoverBtn.disabled = true;
            var scanStatus = document.getElementById('baloa-sitemap-scan-status');
            if (scanStatus) {
              scanStatus.textContent = '⏳ Descubriendo páginas del sitio...';
              scanStatus.style.display = 'block';
            }

            self.load(sitemapUrl).then(function() {
              if (scanStatus) {
                scanStatus.textContent = '✓ Páginas descubiertas con éxito.';
                setTimeout(function() { scanStatus.style.display = 'none'; }, 3000);
              }
            }).catch(function(err) {
              if (scanStatus) {
                scanStatus.innerHTML = '<span style="color:var(--red)">✗ Error de conexión al escanear sitemap.</span>';
              }
            }).finally(function(){ discoverBtn.disabled = false; });
          });
        }

        document.addEventListener('change', function(e) {
          var selectAll = e.target && e.target.closest && e.target.closest('#baloa-sitemap-select-all');
          if (selectAll) {
            var isChecked = selectAll.checked;
            document.querySelectorAll('.sitemap-row-checkbox').forEach(function(el){ el.checked = isChecked; });
            (adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.urls || []).forEach(function(item){ item.selected = isChecked; });
            self.saveSitemapState();
          }
        });

        document.addEventListener('change', function(e) {
          var rowCheckbox = e.target && e.target.closest && e.target.closest('.sitemap-row-checkbox');
          if (rowCheckbox) {
            var tr = rowCheckbox.closest('tr');
            if (tr) {
              var index = parseInt(tr.getAttribute('data-index'));
              if (adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.urls && adminTarget.state.sitemapState.urls[index]) {
                adminTarget.state.sitemapState.urls[index].selected = rowCheckbox.checked;
                self.saveSitemapState();
                self.updateSelectAllCheckbox();
              }
            }
          }
        });

        var batchBtn = document.getElementById('baloa-sitemap-batch-btn');
        if (batchBtn) {
          batchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            var batchKeywordInput = document.getElementById('baloa-sitemap-batch-keyword');
            var keyword = batchKeywordInput ? batchKeywordInput.value.trim() : '';

            var selectedIndices = [];
            (adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.urls || []).forEach(function(item, index) {
              if (item.selected !== false) selectedIndices.push(index);
            });

            if (selectedIndices.length === 0) {
              alert('Por favor, selecciona al menos una página para analizar.');
              return;
            }

            self.analyzeUrlsInBatch(selectedIndices, keyword);
          });
        }

        document.addEventListener('click', function(e) {
          var sitemapQuickBtn = e.target && e.target.closest && e.target.closest('.btn-sitemap-quick');
          if (sitemapQuickBtn) {
            e.preventDefault();
            var index = parseInt(sitemapQuickBtn.getAttribute('data-index'));
            self.analyzeUrlsInBatch([index], '');
          }
        });

        var clearBtn = document.getElementById('baloa-sitemap-clear-btn');
        if (clearBtn) {
          clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('¿Estás seguro de que deseas limpiar la lista de páginas descubiertas?')) {
              if (adminTarget.state) adminTarget.state.sitemapState = { sitemap_url: '', urls: [] };
              self.saveSitemapState();
              self.render();
            }
          });
        }

        document.addEventListener('click', function(e) {
          var sitemapDetailBtn = e.target && e.target.closest && e.target.closest('.btn-sitemap-detail');
          if (sitemapDetailBtn) {
            e.preventDefault();
            var url = sitemapDetailBtn.getAttribute('data-url');
            if (!url) return;

            var urlInput = document.getElementById('baloa-url-input');
            if (urlInput) urlInput.value = url;
            if (window.baloaDashboardState) {
              window.baloaDashboardState.url = url;
            }
            if (adminTarget.state) {
              adminTarget.state.url = url;
              adminTarget.state.analyzedUrl = url;
            }

            document.querySelectorAll('.nav-item').forEach(function(el){ el.classList.remove('active'); });
            var resumenNav = document.querySelector('.nav-item[data-module="resumen"]');
            if (resumenNav) resumenNav.classList.add('active');

            var viewSitemap = document.getElementById('view-sitemap');
            if (viewSitemap) viewSitemap.style.display = 'none';
            var viewResumen = document.getElementById('view-resumen');
            if (viewResumen) viewResumen.style.display = 'block';

            var analyzeBtnDash = document.getElementById('baloa-analyze-btn-dash');
            if (analyzeBtnDash) analyzeBtnDash.click();
          }
        });

        var sitemapExportBtn = document.getElementById('baloa-sitemap-export-btn');
        if (sitemapExportBtn) {
          sitemapExportBtn.addEventListener('click', function(e) {
            e.preventDefault();
            var jobId = adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.job_id;
            if (!jobId) {
              alert('No hay un identificador de lote disponible para exportar.');
              return;
            }
            var downloadUrl = BALOA.ajax_url + '?action=bsa_export_batch_csv&nonce=' + BALOA.nonce + '&job_id=' + jobId;
            window.location.href = downloadUrl;
          });
        }

        // set defaults if no saved state
        var hasState = self.restoreSitemapState();
        if (!hasState && BALOA && BALOA.home_url) {
          var defaultSitemap = BALOA.home_url.replace(/\/$/, '') + '/wp-sitemap.xml';
          var sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
          if (sitemapUrlInput) sitemapUrlInput.value = defaultSitemap;
          setTimeout(function() {
            var discoverBtn2 = document.getElementById('baloa-sitemap-discover-btn');
            if (discoverBtn2) discoverBtn2.click();
          }, 500);
        }

        this.initialized = true;
      },

      validateDependencies: function() {
        // basic checks: state container and sitemap input/button
        var ok = true;
        if (!adminTarget.state || !adminTarget.state.sitemapState) ok = false;
        if (!document.getElementById('baloa-sitemap-url-input')) ok = false;
        if (!document.getElementById('baloa-sitemap-discover-btn')) ok = false;
        return ok;
      },

      saveSitemapState: function() {
        try {
          if (adminTarget && adminTarget.state) {
            localStorage.setItem('baloa_structure_auditor_seo_sitemap_state', JSON.stringify(adminTarget.state.sitemapState));
          }
        } catch (e) {
          console.error('[BALOA] Error al guardar sitemap en localStorage:', e);
        }
      },

      restoreSitemapState: function() {
        try {
          var stateStr = localStorage.getItem('baloa_structure_auditor_seo_sitemap_state');
          if (stateStr) {
            var state = JSON.parse(stateStr);
            if (state && Array.isArray(state.urls)) {
              if (!adminTarget.state) adminTarget.state = {};
              adminTarget.state.sitemapState = state;
              var sitemapUrlInput = document.getElementById('baloa-sitemap-url-input');
              if (sitemapUrlInput) sitemapUrlInput.value = adminTarget.state.sitemapState.sitemap_url || (BALOA && BALOA.home_url) || '';
              this.render();
              this.updateSelectAllCheckbox();
              return true;
            }
          }
        } catch (e) {
          console.error('[BALOA] Error al restaurar sitemap de localStorage:', e);
        }
        return false;
      },

      updateSelectAllCheckbox: function() {
        var urls = (adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.urls) || [];
        if (urls.length === 0) return;
        var allSelected = true;
        for (var i = 0; i < urls.length; i++) {
          if (urls[i].selected === false) {
            allSelected = false;
            break;
          }
        }
        var selectAllCheckbox = document.getElementById('baloa-sitemap-select-all');
        if (selectAllCheckbox) {
          selectAllCheckbox.checked = allSelected;
        }
      },

      render: function() {
        try {
          var tbody = document.getElementById('baloa-sitemap-table-body');
          if (!tbody) {
            this.rendered = false;
            return;
          }
          tbody.innerHTML = '';

          var urls = (adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.urls) || [];

          if (urls.length === 0) {
            this.rendered = true;
            return;
          }

          var self = this;
          var escHtml = adminTarget.escHtml || function(str) {
            if (!str) return '';
            return String(str)
              .replace(/&/g, '&amp;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;')
              .replace(/"/g, '&quot;')
              .replace(/'/g, '&#039;');
          };

          urls.forEach(function(item, index) {
            var isSelected = item.selected !== false;
            var score = item.score;
            var issues = item.issues || [];
            var isLoading = item.loading || false;

            // Score Pill
            var scoreHtml = '<span class="sitemap-score-pill score-none">—</span>';
            if (isLoading) {
              scoreHtml = '<span class="sitemap-score-pill score-none">⏳</span>';
            } else if (score !== null && score !== undefined) {
              var scoreClass = 'score-bad';
              if (score >= 80) scoreClass = 'score-good';
              else if (score >= 40) scoreClass = 'score-mid';
              scoreHtml = '<span class="sitemap-score-pill ' + scoreClass + '">' + score + '</span>';
            }

            // Diagnostics / Issues
            var diagHtml = '<span style="color:var(--text-muted)">Pendiente</span>';
            if (isLoading) {
              diagHtml = '<span style="color:var(--text-muted)">Analizando...</span>';
            } else if (score !== null && score !== undefined) {
              if (issues.length === 0) {
                diagHtml = '<span style="color:var(--green); font-weight: 600;">✓ Sin problemas</span>';
              } else {
                diagHtml = '<div style="display:flex; flex-direction:column; gap:4px; font-size:11px;">';
                issues.forEach(function(iss) {
                  var cleanIss = iss.replace(/^\[.*?\]\s*/, '');
                  var isCritical = iss.toLowerCase().indexOf('crítico') !== -1 || 
                                   iss.toLowerCase().indexOf('critical') !== -1 || 
                                   iss.toLowerCase().indexOf('h1') !== -1 || 
                                   iss.toLowerCase().indexOf('meta title') !== -1 || 
                                   iss.toLowerCase().indexOf('robots') !== -1;
                  var badgeClass = isCritical ? 'crit' : 'warn';
                  diagHtml += '<span class="sitemap-issue-indicator ' + badgeClass + '">' + escHtml(cleanIss) + '</span>';
                });
                diagHtml += '</div>';
              }
            }

            // Actions
            var actionHtml = '';
            if (isLoading) {
              actionHtml = '<button type="button" class="btn btn-secondary" disabled>⏳ Analizando</button>';
            } else if (score !== null && score !== undefined) {
              actionHtml = '<button type="button" class="btn-sitemap-detail" data-url="' + escHtml(item.url) + '">Detalle & Corregir 🛠️</button>';
            } else {
              actionHtml = '<button type="button" class="btn-sitemap-quick" data-url="' + escHtml(item.url) + '" data-index="' + index + '">Analizar</button>';
            }

            var rowClass = isLoading ? ' class="sitemap-loading-row"' : '';

            var rowHtml = '<tr data-index="' + index + '"' + rowClass + '>' +
              '<td style="text-align:center; padding: 12px;"><input type="checkbox" class="sitemap-row-checkbox" ' + (isSelected ? 'checked' : '') + ' style="cursor:pointer;" /></td>' +
              '<td style="padding: 12px;"><a href="' + escHtml(item.url) + '" target="_blank" class="sitemap-url-link">' + escHtml(item.url) + '</a></td>' +
              '<td style="padding: 12px; font-size:12px; color:var(--text-muted);">' + escHtml(item.lastmod) + '</td>' +
              '<td class="sitemap-score-badge-cell" style="padding: 12px;">' + scoreHtml + '</td>' +
              '<td class="sitemap-diagnostics-cell" style="padding: 12px;">' + diagHtml + '</td>' +
              '<td style="text-align:right; padding: 12px;">' + actionHtml + '</td>' +
            '</tr>';

            tbody.insertAdjacentHTML('beforeend', rowHtml);
          });

          this.rendered = true;
        } catch (error) {
          this.error = error;
          this.healthy = false;
          if (adminTarget.logger && typeof adminTarget.logger.error === 'function') adminTarget.logger.error('sitemap', error);
          var container = document.getElementById('view-sitemap');
          if (container) {
            container.innerHTML = '<div class="baloa-sitemap-error">Error cargando sitemap. <button id="baloa-sitemap-recover-btn">Reintentar</button></div>';
            var btn = document.getElementById('baloa-sitemap-recover-btn');
            if (btn) {
              btn.addEventListener('click', function() {
                try {
                  var v = adminTarget.viewRegistry && adminTarget.viewRegistry['sitemap'];
                  if (v && typeof v.recover === 'function') v.recover();
                } catch(e){ console.error(e); }
              });
            }
          }
        }
      },

      updateRowUI: function (idx) {
        var urls = (adminTarget.state && adminTarget.state.sitemapState && adminTarget.state.sitemapState.urls) || [];
        var item = urls[idx];
        if (!item) return;

        var tr = document.querySelector('#baloa-sitemap-table-body tr[data-index="' + idx + '"]');
        if (!tr) return;

        var score = item.score;
        var issues = item.issues || [];
        var isLoading = item.loading || false;

        var escHtml = adminTarget.escHtml || function(str) {
          if (!str) return '';
          return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
        };

        if (isLoading) {
          tr.classList.add('sitemap-loading-row');
          var scoreCell = tr.querySelector('.sitemap-score-badge-cell');
          if (scoreCell) scoreCell.innerHTML = '<span class="sitemap-score-pill score-none">⏳</span>';
          var diagCell = tr.querySelector('.sitemap-diagnostics-cell');
          if (diagCell) diagCell.innerHTML = '<span style="color:var(--text-muted)">Analizando...</span>';
          var actionCell = tr.querySelector('td:last-child');
          if (actionCell) actionCell.innerHTML = '<button type="button" class="btn btn-secondary" disabled>⏳ Analizando</button>';
        } else {
          tr.classList.remove('sitemap-loading-row');
          
          var scoreHtml = '<span class="sitemap-score-pill score-none">—</span>';
          if (score !== null && score !== undefined) {
            var scoreClass = 'score-bad';
            if (score >= 80) scoreClass = 'score-good';
            else if (score >= 40) scoreClass = 'score-mid';
            scoreHtml = '<span class="sitemap-score-pill ' + scoreClass + '">' + score + '</span>';
          }
          var scoreCell = tr.querySelector('.sitemap-score-badge-cell');
          if (scoreCell) scoreCell.innerHTML = scoreHtml;

          var diagHtml = '<span style="color:var(--text-muted)">Pendiente</span>';
          if (score !== null && score !== undefined) {
            if (issues.length === 0) {
              diagHtml = '<span style="color:var(--green); font-weight: 600;">✓ Sin problemas</span>';
            } else {
              diagHtml = '<div style="display:flex; flex-direction:column; gap:4px; font-size:11px;">';
              issues.forEach(function(iss) {
                var cleanIss = iss.replace(/^\[.*?\]\s*/, '');
                var isCritical = iss.toLowerCase().indexOf('crítico') !== -1 || 
                                 iss.toLowerCase().indexOf('critical') !== -1 || 
                                 iss.toLowerCase().indexOf('h1') !== -1 || 
                                 iss.toLowerCase().indexOf('meta title') !== -1 || 
                                 iss.toLowerCase().indexOf('robots') !== -1;
                var badgeClass = isCritical ? 'crit' : 'warn';
                diagHtml += '<span class="sitemap-issue-indicator ' + badgeClass + '">' + escHtml(cleanIss) + '</span>';
              });
              diagHtml += '</div>';
            }
          }
          var diagCell = tr.querySelector('.sitemap-diagnostics-cell');
          if (diagCell) diagCell.innerHTML = diagHtml;

          var actionHtml = '';
          if (score !== null && score !== undefined) {
            actionHtml = '<button type="button" class="btn-sitemap-detail" data-url="' + escHtml(item.url) + '">Detalle & Corregir 🛠️</button>';
          } else {
            actionHtml = '<button type="button" class="btn-sitemap-quick" data-url="' + escHtml(item.url) + '" data-index="' + idx + '">Analizar</button>';
          }
          var actionCell = tr.querySelector('td:last-child');
          if (actionCell) actionCell.innerHTML = actionHtml;
        }
      },

      analyzeUrlsInBatch: function (indices, keyword) {
        var self = this;
        if (self._isBatchRunning || !indices || indices.length === 0) return;
        self._isBatchRunning = true;

        if (window.baloaDashboardState) {
          window.baloaDashboardState.isSitemapBatchRunning = true;
          window.baloaDashboardState.sitemapProgressVisible = true;
          window.baloaDashboardState.sitemapProgressCount = '0/' + indices.length;
          window.baloaDashboardState.sitemapProgressPercent = '0%';
          window.baloaDashboardState.sitemapProgressBarWidth = '0%';
        }

        var total = indices.length;
        var completed = 0;

        var urlsToAnalyze = indices.map(function(idx){ return adminTarget.state.sitemapState.urls[idx].url; });

        var params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_batch_create');
        params.append('nonce', BALOA.nonce);
        urlsToAnalyze.forEach(function(u){ params.append('urls[]', u); });
        params.append('keyword', keyword);

        fetch(BALOA.ajax_url, { method: 'POST', body: params, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
        .then(function(r){ return r.json(); })
        .then(function(res){
          if (!res.success) {
            alert('Error al iniciar el lote: ' + (res.data && res.data.message || 'Desconocido'));
            self.resetBatchUI();
            return;
          }

          var jobId = res.data.job_id;
          if (!adminTarget.state) adminTarget.state = adminTarget.state || {};
          adminTarget.state.sitemapState.job_id = jobId;
          self.saveSitemapState();
          var currentIndex = 0;

          function processNext() {
            if (currentIndex >= total) { self.resetBatchUI(); return; }

            var targetIndex = indices[currentIndex];
            var item = adminTarget.state.sitemapState.urls[targetIndex];
            item.loading = true;
            self.updateRowUI(targetIndex);

            var paramsUrl = new URLSearchParams();
            paramsUrl.append('action', 'baloa_structure_auditor_seo_batch_analyze_url');
            paramsUrl.append('nonce', BALOA.nonce);
            paramsUrl.append('job_id', jobId);
            paramsUrl.append('url', item.url);
            paramsUrl.append('keyword', keyword);

            fetch(BALOA.ajax_url, { method: 'POST', body: paramsUrl, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
            .then(function(r){ return r.json(); })
            .then(function(analysisRes){
              item.loading = false;
              if (analysisRes.success && analysisRes.data && analysisRes.data.status === 'ok') {
                var summary = analysisRes.data.summary;
                item.score = summary.global;
                item.issues = summary.issues || [];
              } else {
                item.score = 0;
                item.issues = [ (analysisRes.data && (analysisRes.data.message || analysisRes.data.error)) || 'Error al analizar la página.' ];
              }
              self.saveSitemapState();
              self.updateRowUI(targetIndex);
            })
            .catch(function(){
              item.loading = false;
              item.score = 0;
              item.issues = ['Error de red al conectar con el servidor.'];
              self.saveSitemapState();
              self.updateRowUI(targetIndex);
            })
            .finally(function(){
              completed++;
              currentIndex++;
              var percent = Math.round((completed / total) * 100);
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
        .catch(function(){
          alert('Error al conectar con el servidor para crear el lote.');
          self.resetBatchUI();
        });
      },

      resetBatchUI: function() {
        this._isBatchRunning = false;
        if (window.baloaDashboardState) {
          window.baloaDashboardState.isSitemapBatchRunning = false;
          setTimeout(function(){ window.baloaDashboardState.sitemapProgressVisible = false; }, 3000);
        }
      },

      load: function(optionalUrl) {
        var self = this;
        return new Promise(function(resolve, reject) {
          try {
            var sitemapUrl = optionalUrl || (document.getElementById('baloa-sitemap-url-input') && document.getElementById('baloa-sitemap-url-input').value.trim()) || '';
            if (!sitemapUrl) { reject(new Error('No sitemap URL')); return; }

            var params = new URLSearchParams();
            params.append('action', 'baloa_structure_auditor_seo_fetch_sitemap');
            params.append('nonce', BALOA.nonce);
            params.append('url', sitemapUrl);

            fetch(BALOA.ajax_url, { method: 'POST', body: params, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
            .then(function(r){ return r.json(); })
            .then(function(res){
              if (res.success && res.data && Array.isArray(res.data.urls)) {
                if (!adminTarget.state) adminTarget.state = {};
                adminTarget.state.sitemapState = adminTarget.state.sitemapState || {};
                adminTarget.state.sitemapState.sitemap_url = sitemapUrl;
                adminTarget.state.sitemapState.urls = res.data.urls.map(function(item){ return { url: item.url, lastmod: item.lastmod || '—', score: null, issues: null }; });
                self.saveSitemapState();
                self.render();
                resolve();
              } else {
                var msg = (res.data && res.data.message) || 'No se pudo leer el sitemap.';
                var scanStatus = document.getElementById('baloa-sitemap-scan-status');
                if (scanStatus) scanStatus.innerHTML = '<span style="color:var(--red)">✗ ' + (adminTarget.escHtml ? adminTarget.escHtml(msg) : msg) + '</span>';
                reject(new Error(msg));
              }
            })
            .catch(function(err){
              var scanStatus = document.getElementById('baloa-sitemap-scan-status');
              if (scanStatus) scanStatus.innerHTML = '<span style="color:var(--red)">✗ Error de conexión al escanear sitemap.</span>';
              reject(err);
            });
          } catch (e) { reject(e); }
        });
      },

      destroy: function() {
        // if any listeners or state need explicit cleanup, do it here
      },

      recover: function() {
        this.error = null; this.healthy = true;
        try { this.init(); this.load(); this.render(); } catch(e) { console.error(e); }
      }
    });

    // maintain backward-compatible delegators on adminTarget
    var view = adminTarget.viewRegistry && adminTarget.viewRegistry['sitemap'];
    if (view) {
      adminTarget.saveSitemapState = function() { return view.saveSitemapState(); };
      adminTarget.restoreSitemapState = function() { return view.restoreSitemapState(); };
      adminTarget.updateSelectAllCheckbox = function() { return view.updateSelectAllCheckbox(); };
      adminTarget.renderSitemapTable = function() { return view.render(); };
      adminTarget.updateRowUI = function(idx) { return view.updateRowUI && view.updateRowUI(idx); };
      adminTarget.resetBatchUI = function() { return view.resetBatchUI(); };
      adminTarget.analyzeUrlsInBatch = function(indices, keyword) { return view.analyzeUrlsInBatch(indices, keyword); };
      adminTarget.initSitemapExplorer = function() { return view.init && view.init(); };
    }
  }
})();

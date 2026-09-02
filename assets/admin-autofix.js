(function () {
  const admin = window.BALOA_Admin;

  admin.executeSequentialAutofixes = function (fixes, progressCallback, completionCallback) {
    if (!fixes || fixes.length === 0) {
      completionCallback({ successCount: 0, totalCount: 0 });
      return;
    }

    let currentIndex = 0;
    let successCount = 0;
    const totalCount = fixes.length;

    function processNext() {
      if (currentIndex >= totalCount) {
        completionCallback({ successCount: successCount, totalCount: totalCount });
        return;
      }

      const fix = fixes[currentIndex];
      progressCallback(currentIndex, totalCount, fix);

      const params = new URLSearchParams();
      params.append('action', 'baloa_structure_auditor_seo_execute_autofix');
      params.append('nonce', BALOA.nonce);
      params.append('check_id', fix.id);
      params.append('module', fix.module);
      params.append('url', fix.url);
      params.append('input_data', JSON.stringify({ autogenerate: 'true' }));

      fetch(BALOA.ajax_url, {
        method: 'POST',
        body: params,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
      })
      .then(r => r.json())
      .then(res => {
        if (res && res.success) {
          successCount++;
        }
      })
      .catch(err => {
        console.error('[BALOA] Sequential autofix failed for', fix.id, err);
      })
      .finally(() => {
        currentIndex++;
        setTimeout(processNext, 200);
      });
    }

    processNext();
  };

  admin.openWpManualFixesModal = function (item, manualProblems, afterAutomatic) {
    const modalTitle = document.getElementById('baloa-modal-title');
    if (modalTitle) modalTitle.textContent = 'Acción requerida: ' + item.title;
    const actionBtn = document.getElementById('baloa-modal-action-btn');
    if (actionBtn) actionBtn.style.display = 'none';

    let html = '<div class="wp-modal-autofix-list" style="display:flex; flex-direction:column; gap:12px;">';
    if (afterAutomatic) {
      html += '<p style="font-size:13px; color:var(--text-secondary); margin-bottom:8px;">Se completaron los auto-fixes automáticos. Los siguientes checks requieren que ingreses información personalizada:</p>';
    } else {
      html += '<p style="font-size:13px; color:var(--text-secondary); margin-bottom:8px;">Los siguientes checks requieren que ingreses información personalizada para aplicarse:</p>';
    }
    
    manualProblems.forEach(p => {
      const isCrit = p.severity === 'critical';
      const label = isCrit ? 'Crítico' : 'Advertencia';
      const badgeClass = isCrit ? 'crit' : 'warn';
      
      html += '<div class="wp-modal-autofix-item" style="display:flex; justify-content:space-between; align-items:center; background:var(--bg-secondary); border:1px solid var(--border); border-radius:6px; padding:12px 16px; gap:16px;">' +
                '<div style="flex:1;">' +
                  '<div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">' +
                    '<span class="sitemap-issue-indicator ' + badgeClass + '">' + label + '</span>' +
                    '<strong style="font-size:13px; color:var(--text-primary);">' + admin.escHtml(p.title || p.id) + '</strong>' +
                  '</div>' +
                  '<div style="font-size:12px; color:var(--text-secondary);">' + admin.escHtml(p.recommendation || p.why || '') + '</div>' +
                '</div>' +
                '<div>' +
                  '<button type="button" class="btn-autofix wp-post-btn-autofix" data-id="' + p.id + '" data-module="' + p.module + '" data-url="' + admin.escHtml(item.url) + '">Auto-fix</button>' +
                '</div>' +
              '</div>';
    });
    html += '</div>';

    const modalBody = document.getElementById('baloa-modal-body');
    if (modalBody) modalBody.innerHTML = html;
    const overlay = document.getElementById('baloa-modal-overlay');
    if (overlay) overlay.style.display = 'block';
  };

  admin.recalculateModuleScore = function (d, moduleKey) {
    let earned = 0, total = 0;
    d[moduleKey].checks.forEach(c => {
      if (c.severity === 'info') return;
      const weight = (c.severity === 'pass') ? 1 : (c.severity === 'critical' || c.severity === 'error' ? 2 : 1);
      total += weight;
      if (c.severity === 'pass') earned += weight;
    });
    d[moduleKey].score = total === 0 ? 0 : Math.round((earned / total) * 100);
  };

  admin.recalculateWeightedGlobalScore = function (d) {
    const weights = BALOA.module_weights || {
      html: 1.0, keyword: 1.0, schema: 1.2, readability: 0.8,
      metatags: 1.0, llms: 2.0, aeo: 2.0, cwv: 1.5, links: 1.0, geo: 1.5
    };
    let weightedSum = 0, totalWeight = 0;
    for (const [name, mod] of Object.entries(d)) {
      if (!mod || typeof mod !== 'object' || mod.skipped || mod.error !== null ||
          ['cwvMobile', 'cwvDesktop', 'global_score', 'wordpress_data'].includes(name)) continue;
      weightedSum += (mod.score ?? 0) * (weights[name] || 1.0);
      totalWeight += weights[name] || 1.0;
    }
    if (d.cwvMobile && !d.cwvMobile.skipped && !d.cwvMobile.error &&
        d.cwvDesktop && !d.cwvDesktop.skipped && !d.cwvDesktop.error) {
      weightedSum += ((d.cwvMobile.score + d.cwvDesktop.score) / 2) * (weights['cwv'] || 1.5);
      totalWeight += weights['cwv'] || 1.5;
    }
    d.global_score = totalWeight === 0 ? 0 : Math.round(weightedSum / totalWeight);
  };

  admin.syncAutofixUI = function (d) {
    const state = window.baloaDashboardState;
    if (state) {
      state.lastDashboardResult = Object.assign({}, d);
      state.globalProblems = [...state.globalProblems];
      state.globalCorrectos = [...state.globalCorrectos];
    }
  };

  admin.recalculateScoresAfterFix = function(checkId, moduleKey) {
    const d = admin.state.lastDashboardResult;
    if (!d || !d[moduleKey] || !Array.isArray(d[moduleKey].checks)) return;

    const check = d[moduleKey].checks.find(c => c.id === checkId);
    if (check) {
      check.severity = 'pass';
      check.passed = true;
    }

    admin.recalculateModuleScore(d, moduleKey);
    admin.recalculateWeightedGlobalScore(d);
    admin.syncAutofixUI(d);

    localStorage.setItem('baloa_structure_auditor_seo_last_result', JSON.stringify(d));
  };

  admin.handleSuccessfulAutoFix = function (id) {
    const actionBtn = document.getElementById('baloa-modal-action-btn');
    const currentUrl = actionBtn ? actionBtn.getAttribute('data-url') : '';
    if (currentUrl) {
      const isWpItem = admin.state.wpPosts.concat(admin.state.wpPages).some(p => p.url === currentUrl);
      if (isWpItem && typeof admin.refreshWpItem === 'function') {
        admin.refreshWpItem(currentUrl);
      }
    }

    const modalBtn = document.querySelector('#baloa-modal-body button[data-id="' + id + '"]');
    if (modalBtn) {
      const parentDiv = modalBtn.closest('div');
      if (parentDiv) {
        parentDiv.style.opacity = '0.5';
        const buttons = parentDiv.querySelectorAll('button');
        buttons.forEach(btn => {
          btn.disabled = true;
          btn.textContent = '✓ Resuelto';
        });
      }
    }

    const fixedCheck = admin.state.globalProblems.find(function(p) { return p.id === id; });
    admin.state.globalProblems = admin.state.globalProblems.filter(function(p) { return p.id !== id; });
    
    if (fixedCheck) {
      fixedCheck.passed = true;
      fixedCheck.severity = 'pass';
      admin.state.globalCorrectos.unshift(fixedCheck);
      admin.recalculateScoresAfterFix(id, fixedCheck.module);
    }
  };

  // Initialize Modal structure if not present
  if (!document.getElementById('baloa-modal-overlay')) {
    const overlay = document.createElement('div');
    overlay.id = 'baloa-modal-overlay';
    overlay.className = 'baloa-modal-overlay';
    overlay.style.display = 'none';
    overlay.innerHTML = 
      '<div class="baloa-modal">' +
        '<div class="baloa-modal-header">' +
          '<h3 id="baloa-modal-title">Título</h3>' +
          '<button type="button" id="baloa-modal-close">&times;</button>' +
        '</div>' +
        '<div id="baloa-modal-body" class="baloa-modal-body"></div>' +
        '<div class="baloa-modal-footer">' +
          '<button type="button" id="baloa-modal-action-btn" class="btn-autofix" style="display:none;">Aplicar</button>' +
        '</div>' +
      '</div>';
    document.body.appendChild(overlay);
  }

  // Bind modal close event
  const modalClose = document.getElementById('baloa-modal-close');
  if (modalClose) {
    modalClose.addEventListener('click', function() {
      const overlay = document.getElementById('baloa-modal-overlay');
      if (overlay) overlay.style.display = 'none';
    });
  }

  document.addEventListener('click', function(e) {
    const btnSol = e.target.closest('.btn-sol');
    if (!btnSol) return;
    e.preventDefault();

    const id = btnSol.getAttribute('data-id');
    const module = btnSol.getAttribute('data-module');
    const desc = btnSol.getAttribute('data-desc');
    const url = btnSol.getAttribute('data-url');
    
    const modalTitle = document.getElementById('baloa-modal-title');
    if (modalTitle) modalTitle.textContent = 'Solución Sugerida';
    const modalBody = document.getElementById('baloa-modal-body');
    if (modalBody) modalBody.innerHTML = '<div style="text-align:center;">Cargando solución...</div>';
    const actionBtn = document.getElementById('baloa-modal-action-btn');
    if (actionBtn) actionBtn.style.display = 'none';
    const overlay = document.getElementById('baloa-modal-overlay');
    if (overlay) overlay.style.display = 'block';

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_get_solution');
    params.append('nonce', BALOA.nonce);
    params.append('check_id', id);
    params.append('module', module);
    params.append('desc', desc);
    params.append('url', url);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        if (modalBody) modalBody.innerHTML = res.data.solution_html;
      } else {
        if (modalBody) modalBody.innerHTML = '<p style="color:red;">Error: ' + res.data.message + '</p>';
      }
    })
    .catch(() => {
      if (modalBody) modalBody.innerHTML = '<p style="color:red;">Error de conexión.</p>';
    });
  });

  document.addEventListener('click', function(e) {
    const btnAutofix = e.target.closest('.btn-autofix');
    if (!btnAutofix) return;
    if (btnAutofix.id === 'baloa-modal-action-btn') return; 
    
    e.preventDefault();
    const id = btnAutofix.getAttribute('data-id');
    const module = btnAutofix.getAttribute('data-module');
    const url = btnAutofix.getAttribute('data-url');
    
    const modalTitle = document.getElementById('baloa-modal-title');
    if (modalTitle) modalTitle.textContent = 'Auto-Fix';
    const modalBody = document.getElementById('baloa-modal-body');
    if (modalBody) modalBody.innerHTML = '<div style="text-align:center;">Analizando requerimientos para fix...</div>';
    
    const actionBtn = document.getElementById('baloa-modal-action-btn');
    if (actionBtn) {
      actionBtn.style.display = 'none';
      actionBtn.setAttribute('data-id', id);
      actionBtn.setAttribute('data-module', module);
      actionBtn.setAttribute('data-url', url);
    }
    const overlay = document.getElementById('baloa-modal-overlay');
    if (overlay) overlay.style.display = 'block';

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_autofix_info');
    params.append('nonce', BALOA.nonce);
    params.append('check_id', id);
    params.append('module', module);
    params.append('url', url);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        let html = '<p>' + admin.escHtml(res.data.description) + '</p>';
        if (res.data.requires_input) {
          res.data.fields.forEach(function(f) {
            html += '<div style="margin-top:10px;">';
            html += '<label style="display:block;margin-bottom:5px;font-weight:bold;">' + admin.escHtml(f.label) + '</label>';
            const val = admin.escHtml(f.value || '');
            if (f.type === 'textarea') {
              html += '<textarea id="af-input-' + admin.escHtml(f.name) + '" class="baloa-af-input" style="width:100%;height:150px;padding:8px;border:1px solid var(--border);border-radius:4px;font-family:monospace;resize:vertical;" placeholder="' + admin.escHtml(f.placeholder || '') + '">' + val + '</textarea>';
            } else {
              html += '<input type="text" id="af-input-' + admin.escHtml(f.name) + '" class="baloa-af-input" style="width:100%;padding:8px;border:1px solid var(--border);border-radius:4px;" placeholder="' + admin.escHtml(f.placeholder || '') + '" value="' + val + '">';
            }
            html += '</div>';
          });
        }
        if (modalBody) modalBody.innerHTML = html;
        if (actionBtn) {
          actionBtn.style.display = 'inline-block';
          actionBtn.textContent = res.data.requires_input ? 'Aplicar con Datos' : 'Ejecutar Auto-Fix';
        }
        
        let autogenBtn = document.getElementById('baloa-modal-autogen-btn');
        if (res.data.supports_autogen) {
          if (!autogenBtn) {
            autogenBtn = document.createElement('button');
            autogenBtn.type = 'button';
            autogenBtn.id = 'baloa-modal-autogen-btn';
            autogenBtn.className = 'btn-autofix';
            autogenBtn.style.cssText = 'margin-right:10px; background-color: #3b82f6; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-weight: bold;';
            autogenBtn.textContent = 'Auto-Generar (Recomendado)';
            if (actionBtn) {
              actionBtn.parentNode.insertBefore(autogenBtn, actionBtn);
            }
          }
          autogenBtn.style.display = 'inline-block';
          autogenBtn.setAttribute('data-id', id);
          autogenBtn.setAttribute('data-module', module);
          autogenBtn.setAttribute('data-url', url);
        } else {
          if (autogenBtn) autogenBtn.style.display = 'none';
        }
      } else {
        if (modalBody) modalBody.innerHTML = '<p style="color:red;">' + (res.data.message || 'Error desconocido') + '</p>';
      }
    })
    .catch(() => {
      if (modalBody) modalBody.innerHTML = '<p style="color:red;">Error de conexión.</p>';
    });
  });

  const modalActionBtn = document.getElementById('baloa-modal-action-btn');
  if (modalActionBtn) {
    modalActionBtn.addEventListener('click', function() {
      const id = modalActionBtn.getAttribute('data-id');
      const module = modalActionBtn.getAttribute('data-module');
      const url = modalActionBtn.getAttribute('data-url');
      
      let inputData = {};
      const inputs = document.querySelectorAll('.baloa-af-input');
      inputs.forEach(el => {
        const name = el.id.replace('af-input-', '');
        inputData[name] = el.value;
      });

      modalActionBtn.disabled = true;
      modalActionBtn.textContent = 'Ejecutando...';

      const params = new URLSearchParams();
      params.append('action', 'baloa_structure_auditor_seo_execute_autofix');
      params.append('nonce', BALOA.nonce);
      params.append('check_id', id);
      params.append('module', module);
      params.append('url', url);
      params.append('input_data', JSON.stringify(inputData));

      fetch(BALOA.ajax_url, {
        method: 'POST',
        body: params,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
      })
      .then(r => r.json())
      .then(res => {
        const modalBody = document.getElementById('baloa-modal-body');
        if (res.success) {
          if (modalBody) modalBody.innerHTML = '<p style="color:var(--green);font-weight:bold;">✓ ' + admin.escHtml(res.data.message) + '</p>';
          modalActionBtn.style.display = 'none';
          const autogenBtn = document.getElementById('baloa-modal-autogen-btn');
          if (autogenBtn) {
            autogenBtn.style.display = 'none';
          }
          admin.handleSuccessfulAutoFix(id);
        } else {
          if (modalBody) {
            const errP = document.createElement('p');
            errP.style.cssText = 'color:var(--red);margin-top:10px;';
            errP.textContent = 'Error: ' + res.data.message;
            modalBody.appendChild(errP);
          }
        }
      })
      .catch(() => {
        const modalBody = document.getElementById('baloa-modal-body');
        if (modalBody) {
          const errP = document.createElement('p');
          errP.style.cssText = 'color:var(--red);margin-top:10px;';
          errP.textContent = 'Error de conexión.';
          modalBody.appendChild(errP);
        }
      })
      .finally(() => {
        modalActionBtn.disabled = false;
        modalActionBtn.textContent = 'Aplicar con Datos';
      });
    });
  }

  document.addEventListener('click', function(e) {
    const autogenBtn = e.target.closest('#baloa-modal-autogen-btn');
    if (!autogenBtn) return;
    
    const id = autogenBtn.getAttribute('data-id');
    const module = autogenBtn.getAttribute('data-module');
    const url = autogenBtn.getAttribute('data-url');
    
    autogenBtn.disabled = true;
    autogenBtn.textContent = 'Generando...';
    if (modalActionBtn) modalActionBtn.disabled = true;

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_execute_autofix');
    params.append('nonce', BALOA.nonce);
    params.append('check_id', id);
    params.append('module', module);
    params.append('url', url);
    params.append('input_data', JSON.stringify({ autogenerate: 'true' }));

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      const modalBody = document.getElementById('baloa-modal-body');
      if (res.success) {
        if (modalBody) modalBody.innerHTML = '<p style="color:var(--green);font-weight:bold;">✓ ' + admin.escHtml(res.data.message) + '</p>';
        autogenBtn.style.display = 'none';
        if (modalActionBtn) modalActionBtn.style.display = 'none';
        admin.handleSuccessfulAutoFix(id);
      } else {
        if (modalBody) {
          const errP = document.createElement('p');
          errP.style.cssText = 'color:var(--red);margin-top:10px;';
          errP.textContent = 'Error: ' + res.data.message;
          modalBody.appendChild(errP);
        }
      }
    })
    .catch(() => {
      const modalBody = document.getElementById('baloa-modal-body');
      if (modalBody) {
        const errP = document.createElement('p');
        errP.style.cssText = 'color:var(--red);margin-top:10px;';
        errP.textContent = 'Error de conexión.';
        modalBody.appendChild(errP);
      }
    })
    .finally(() => {
      autogenBtn.disabled = false;
      autogenBtn.textContent = 'Auto-Generar (Recomendado)';
      if (modalActionBtn) modalActionBtn.disabled = false;
    });
  });
})();

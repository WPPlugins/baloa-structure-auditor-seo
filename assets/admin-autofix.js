/* global BALOA */
if (typeof window.BALOA_Admin !== 'undefined') {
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

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_execute_autofix',
          nonce: BALOA.nonce,
          check_id: fix.id,
          module: fix.module,
          url: fix.url,
          input_data: JSON.stringify({ autogenerate: 'true' })
        })
      })
      .then(res => res.json())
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
    const titleEl = document.getElementById('baloa-modal-title');
    if (titleEl) titleEl.textContent = 'Acción requerida: ' + item.title;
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

    const bodyEl = document.getElementById('baloa-modal-body');
    if (bodyEl) bodyEl.innerHTML = html;
    const overlay = document.getElementById('baloa-modal-overlay');
    if (overlay) {
      overlay.style.display = 'flex';
      overlay.style.opacity = '1';
    }
  };

  admin.handleSuccessfulAutoFix = function (id) {
    const actionBtn = document.getElementById('baloa-modal-action-btn');
    const currentUrl = actionBtn ? actionBtn.getAttribute('data-url') : null;
    if (currentUrl) {
      const isWpItem = admin.state.wpPosts.concat(admin.state.wpPages).some(p => p.url === currentUrl);
      if (isWpItem && typeof admin.refreshWpItem === 'function') {
        admin.refreshWpItem(currentUrl);
      }
    }

    const modalBtn = document.querySelector('#baloa-modal-body button[data-id="' + id + '"]');
    if (modalBtn) {
      const wrapper = modalBtn.closest('.wp-modal-autofix-item');
      if (wrapper) {
        wrapper.style.opacity = '0.5';
      }
      modalBtn.disabled = true;
      modalBtn.textContent = '✓ Resuelto';
    }

    // Find card and animate removal
    let card = null;
    document.querySelectorAll('.problem-card').forEach(c => {
      if (c.querySelector('button[data-id="' + id + '"]')) {
        card = c;
      }
    });

    if (card) {
      const isCrit = card.classList.contains('prob-card-crit');
      card.style.transition = 'opacity 0.4s ease';
      card.style.opacity = '0';
      setTimeout(() => {
        card.remove();
        if (document.querySelectorAll('.problem-card').length === 0) {
          const probList = document.getElementById('baloa-problems-list');
          if (probList) {
            probList.innerHTML = '<div style="text-align:center;color:var(--green);padding:40px; background:var(--bg-card); border-radius:12px; border:1px solid var(--border);">🚀 ¡Felicidades! Tu estructura es perfecta y no hay problemas.</div>';
          }
        }
      }, 400);

      const fixedCheck = admin.state.globalProblems.find(p => p.id === id);
      admin.state.globalProblems = admin.state.globalProblems.filter(p => p.id !== id);
      if (fixedCheck) {
        fixedCheck.passed = true;
        fixedCheck.severity = 'pass';
        admin.state.globalCorrectos.unshift(fixedCheck);
      }

      if (isCrit) {
        const critCount = document.getElementById('baloa-count-crit');
        if (critCount) {
          let val = parseInt(critCount.textContent) || 0;
          critCount.textContent = Math.max(0, val - 1);
        }
      } else {
        const warnCount = document.getElementById('baloa-count-warn');
        if (warnCount) {
          let val = parseInt(warnCount.textContent) || 0;
          warnCount.textContent = Math.max(0, val - 1);
        }
      }
      const passCount = document.getElementById('baloa-count-pass');
      if (passCount) {
        let passVal = parseInt(passCount.textContent) || 0;
        passCount.textContent = passVal + 1;
      }

      const minsToSubtract = isCrit ? 10 : 5;
      const timeVal = document.getElementById('baloa-time-est');
      if (timeVal) {
        let currentMins = parseInt(timeVal.textContent) || 0;
        let newMins = Math.max(0, currentMins - minsToSubtract);
        timeVal.innerHTML = newMins + ' <span>min</span>';
      }

      if (typeof admin.renderQuickWinsAndCorrectos === 'function') {
        admin.renderQuickWinsAndCorrectos(admin.state.globalProblems, admin.state.globalCorrectos);
      }
      if (typeof admin.updateFilterChipCounts === 'function') {
        admin.updateFilterChipCounts();
      }
    }
  };

  // Initialize Modal structure if not present
  document.addEventListener('DOMContentLoaded', () => {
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

      document.getElementById('baloa-modal-close').addEventListener('click', () => {
        overlay.style.display = 'none';
      });
    }
  });

  // Bind modal events
  document.addEventListener('click', (e) => {
    const btnSol = e.target.closest('.btn-sol');
    if (btnSol) {
      const id = btnSol.getAttribute('data-id');
      const module = btnSol.getAttribute('data-module');
      const desc = btnSol.getAttribute('data-desc');
      
      const title = document.getElementById('baloa-modal-title');
      if (title) title.textContent = 'Solución Sugerida';
      const body = document.getElementById('baloa-modal-body');
      if (body) body.innerHTML = '<div style="text-align:center;">Cargando solución...</div>';
      const actionBtn = document.getElementById('baloa-modal-action-btn');
      if (actionBtn) actionBtn.style.display = 'none';

      const overlay = document.getElementById('baloa-modal-overlay');
      if (overlay) overlay.style.display = 'flex';

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_get_solution',
          nonce: BALOA.nonce,
          check_id: id,
          module: module,
          desc: desc
        })
      })
      .then(res => res.json())
      .then(res => {
        if (res.success && body) {
          body.innerHTML = res.data.solution_html;
        } else if (body) {
          body.innerHTML = '<p style="color:red;">Error: ' + res.data.message + '</p>';
        }
      });
    }

    const btnAutofix = e.target.closest('.btn-autofix');
    if (btnAutofix && btnAutofix.id !== 'baloa-modal-action-btn') {
      const id = btnAutofix.getAttribute('data-id');
      const module = btnAutofix.getAttribute('data-module');
      const url = btnAutofix.getAttribute('data-url');
      
      const title = document.getElementById('baloa-modal-title');
      if (title) title.textContent = 'Auto-Fix';
      const body = document.getElementById('baloa-modal-body');
      if (body) body.innerHTML = '<div style="text-align:center;">Analizando requerimientos para fix...</div>';

      const actionBtn = document.getElementById('baloa-modal-action-btn');
      if (actionBtn) {
        actionBtn.style.display = 'none';
        actionBtn.setAttribute('data-id', id);
        actionBtn.setAttribute('data-module', module);
        actionBtn.setAttribute('data-url', url);
      }

      const overlay = document.getElementById('baloa-modal-overlay');
      if (overlay) overlay.style.display = 'flex';

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_autofix_info',
          nonce: BALOA.nonce,
          check_id: id,
          module: module,
          url: url
        })
      })
      .then(res => res.json())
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
          if (body) body.innerHTML = html;
          if (actionBtn) {
            actionBtn.style.display = 'inline-block';
            actionBtn.textContent = res.data.requires_input ? 'Aplicar con Datos' : 'Ejecutar Auto-Fix';
          }
          
          let autogenBtn = document.getElementById('baloa-modal-autogen-btn');
          if (res.data.supports_autogen) {
            if (!autogenBtn && actionBtn) {
              autogenBtn = document.createElement('button');
              autogenBtn.type = 'button';
              autogenBtn.id = 'baloa-modal-autogen-btn';
              autogenBtn.className = 'btn-autofix';
              autogenBtn.style.marginRight = '10px';
              autogenBtn.style.backgroundColor = '#3b82f6';
              autogenBtn.style.color = 'white';
              autogenBtn.style.border = 'none';
              autogenBtn.style.padding = '8px 16px';
              autogenBtn.style.borderRadius = '4px';
              autogenBtn.style.cursor = 'pointer';
              autogenBtn.style.fontWeight = 'bold';
              autogenBtn.textContent = 'Auto-Generar (Recomendado)';
              actionBtn.parentNode.insertBefore(autogenBtn, actionBtn);
            }
            if (autogenBtn) {
              autogenBtn.style.display = 'inline-block';
              autogenBtn.setAttribute('data-id', id);
              autogenBtn.setAttribute('data-module', module);
              autogenBtn.setAttribute('data-url', url);
            }
          } else if (autogenBtn) {
            autogenBtn.style.display = 'none';
          }
        } else if (body) {
          body.innerHTML = '<p style="color:red;">' + (res.data.message || 'Error desconocido') + '</p>';
        }
      });
    }
  });

  document.addEventListener('click', (e) => {
    const actionBtn = e.target.closest('#baloa-modal-action-btn');
    if (actionBtn) {
      const id = actionBtn.getAttribute('data-id');
      const module = actionBtn.getAttribute('data-module');
      const url = actionBtn.getAttribute('data-url');
      
      let inputData = {};
      document.querySelectorAll('.baloa-af-input').forEach(el => {
        const name = el.id.replace('af-input-', '');
        inputData[name] = el.value;
      });

      actionBtn.disabled = true;
      actionBtn.textContent = 'Ejecutando...';

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_execute_autofix',
          nonce: BALOA.nonce,
          check_id: id,
          module: module,
          url: url,
          input_data: JSON.stringify(inputData)
        })
      })
      .then(res => res.json())
      .then(res => {
        const body = document.getElementById('baloa-modal-body');
        if (res.success) {
          if (body) body.innerHTML = '<p style="color:var(--green);font-weight:bold;">✓ ' + admin.escHtml(res.data.message) + '</p>';
          actionBtn.style.display = 'none';
          const autogenBtn = document.getElementById('baloa-modal-autogen-btn');
          if (autogenBtn) autogenBtn.style.display = 'none';
          admin.handleSuccessfulAutoFix(id);
        } else if (body) {
          const errP = document.createElement('p');
          errP.style.color = 'var(--red)';
          errP.style.marginTop = '10px';
          errP.textContent = 'Error: ' + res.data.message;
          body.appendChild(errP);
        }
      })
      .finally(() => {
        actionBtn.disabled = false;
        actionBtn.textContent = 'Aplicar con Datos';
      });
    }

    const autogenBtn = e.target.closest('#baloa-modal-autogen-btn');
    if (autogenBtn) {
      const id = autogenBtn.getAttribute('data-id');
      const module = autogenBtn.getAttribute('data-module');
      const url = autogenBtn.getAttribute('data-url');
      
      autogenBtn.disabled = true;
      autogenBtn.textContent = 'Generando...';
      const actionBtn = document.getElementById('baloa-modal-action-btn');
      if (actionBtn) actionBtn.disabled = true;

      fetch(BALOA.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          action: 'baloa_structure_auditor_seo_execute_autofix',
          nonce: BALOA.nonce,
          check_id: id,
          module: module,
          url: url,
          input_data: JSON.stringify({ autogenerate: 'true' })
        })
      })
      .then(res => res.json())
      .then(res => {
        const body = document.getElementById('baloa-modal-body');
        if (res.success) {
          if (body) body.innerHTML = '<p style="color:var(--green);font-weight:bold;">✓ ' + admin.escHtml(res.data.message) + '</p>';
          autogenBtn.style.display = 'none';
          if (actionBtn) actionBtn.style.display = 'none';
          admin.handleSuccessfulAutoFix(id);
        } else if (body) {
          const errP = document.createElement('p');
          errP.style.color = 'var(--red)';
          errP.style.marginTop = '10px';
          errP.textContent = 'Error: ' + res.data.message;
          body.appendChild(errP);
        }
      })
      .finally(() => {
        autogenBtn.disabled = false;
        autogenBtn.textContent = 'Auto-Generar (Recomendado)';
        if (actionBtn) actionBtn.disabled = false;
      });
    }
  });
}

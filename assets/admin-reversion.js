document.addEventListener('DOMContentLoaded', () => {
    var nonce = BALOA.nonce;
    var strings = BALOA.reversion || {
        scanning_fixes: 'Escaneando cambios activos...',
        structural_active: 'Activo (Frontend)',
        structural_inactive: 'Inactivo',
        no_fixes: 'No hay correcciones o anulaciones activas en la base de datos.',
        url_override: 'URL Override',
        post_meta: 'Post Meta',
        undo: 'Deshacer',
        communication_error: 'Error de comunicación con el servidor.',
        confirm_single_revert: '¿Estás seguro de que deseas eliminar permanentemente todas las mejoras de SEO inyectadas en "',
        deleting: 'Eliminando...',
        connection_error: 'Error de conexión.',
        confirm_bulk_purge: '¡ADVERTENCIA CRÍTICA!\n\nEstás a punto de eliminar de forma masiva y definitiva ABSOLUTAMENTE TODAS las correcciones de SEO aplicadas en este sitio.\n\nEsta acción no se puede deshacer y devolverá la base de datos a su estado original predeterminado. ¿Deseas continuar?',
        purging_db: 'Purgando base de datos...',
        purge_all_btn: 'Purgar Todas las Correcciones'
    };

    function loadFixes() {
        const tableBodyFixes = document.getElementById('table-body-fixes');
        if (tableBodyFixes) {
            tableBodyFixes.innerHTML = '<tr><td colspan="4" style="padding: 24px; text-align: center; color: var(--text-muted); font-size: 13px;">🔄 ' + strings.scanning_fixes + '</td></tr>';
        }
        
        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_get_applied_fixes');
        params.append('nonce', nonce);

        fetch(window.ajaxurl || ajaxurl, {
            method: 'POST',
            body: params,
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                var summary = res.data.summary;
                var details = res.data.details;

                // Update Overview counters
                const statPosts = document.getElementById('stat-posts');
                if (statPosts) statPosts.textContent = summary.posts_modified;
                
                const statUrls = document.getElementById('stat-urls');
                if (statUrls) statUrls.textContent = summary.url_overrides;
                
                const statStructural = document.getElementById('stat-structural');
                if (statStructural) {
                    if (summary.structural_active) {
                        statStructural.textContent = strings.structural_active;
                        statStructural.style.color = 'var(--accent-green)';
                    } else {
                        statStructural.textContent = strings.structural_inactive;
                        statStructural.style.color = 'var(--text-muted)';
                    }
                }

                // Render detail table content
                if (details.length === 0) {
                    if (tableBodyFixes) {
                        tableBodyFixes.innerHTML = '<tr><td colspan="4" style="padding: 32px; text-align: center; color: var(--text-muted); font-size: 13px;">🎉 ' + strings.no_fixes + '</td></tr>';
                    }
                    return;
                }

                var html = '';
                details.forEach(function(item) {
                    var typeLabel = item.type === 'url_override' ? strings.url_override : strings.post_meta;
                    var typeBadgeClass = item.type === 'url_override' ? 'background: rgba(155, 114, 232, 0.12); color: var(--accent-purple); border: 1px solid rgba(155, 114, 232, 0.2);' : 'background: rgba(79, 142, 247, 0.12); color: var(--accent-blue); border: 1px solid rgba(79, 142, 247, 0.2);';
                    
                    // Format active key details recursively
                    var keysFormatted = item.details.map(function(k) {
                        var cleanKey = k.replace('_bsa_', '');
                        return '<code style="font-size: 11px; margin-right: 4px; margin-bottom: 4px; display: inline-block; background: rgba(255,255,255,0.06); border: 1px solid var(--border-color); padding: 1px 5px; border-radius: 4px; color: var(--text-secondary);">' + cleanKey + '</code>';
                    }).join(' ');

                    html += '<tr style="border-bottom: 1px solid var(--border-color);">';
                    html += '<td style="padding: 12px 8px;"><span style="display: inline-block; padding: 2px 7px; border-radius: 4px; font-size: 10px; font-weight: 700; text-transform: uppercase; ' + typeBadgeClass + '">' + typeLabel + '</span></td>';
                    html += '<td style="padding: 12px 8px; font-weight: 600; color: var(--text-primary); font-size: 13px; word-break: break-all;">' + item.target + '</td>';
                    html += '<td style="padding: 12px 8px; line-height: 1.6;">' + keysFormatted + '</td>';
                    html += '<td style="padding: 12px 8px; text-align: right;">';
                    html += '<button type="button" class="btn btn-secondary btn-sm btn-revert" data-type="' + item.type + '" data-target="' + item.target + '" data-postid="' + item.post_id + '" style="cursor: pointer; padding: 4px 10px; font-size: 11px; font-family: var(--font-main); background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: var(--radius-xs); transition: all 0.2s;">' + strings.undo + '</button>';
                    html += '</td>';
                    html += '</tr>';
                });

                if (tableBodyFixes) tableBodyFixes.innerHTML = html;
            } else {
                if (tableBodyFixes) {
                    tableBodyFixes.innerHTML = '<tr><td colspan="4" style="padding: 24px; text-align: center; color: var(--accent-red); font-size: 13px;">❌ ' + res.data.message + '</td></tr>';
                }
            }
        })
        .catch(() => {
            if (tableBodyFixes) {
                tableBodyFixes.innerHTML = '<tr><td colspan="4" style="padding: 24px; text-align: center; color: var(--accent-red); font-size: 13px;">❌ ' + strings.communication_error + '</td></tr>';
            }
        });
    }

    // Load initial data list
    loadFixes();

    const refreshBtn = document.getElementById('btn-refresh');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            loadFixes();
        });
    }

    // Revert single page/URL optimization
    document.addEventListener('click', function(e) {
        const revertBtn = e.target.closest('.btn-revert');
        if (!revertBtn) return;
        e.preventDefault();

        var type = revertBtn.getAttribute('data-type');
        var target = revertBtn.getAttribute('data-target');
        var postid = revertBtn.getAttribute('data-postid');

        if (!confirm(strings.confirm_single_revert + target + '"?')) {
            return;
        }

        revertBtn.textContent = strings.deleting;
        revertBtn.disabled = true;

        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_revert_single_fix');
        params.append('type', type);
        params.append('target', target);
        params.append('post_id', postid);
        params.append('nonce', nonce);

        fetch(window.ajaxurl || ajaxurl, {
            method: 'POST',
            body: params,
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                loadFixes();
            } else {
                alert('Error: ' + res.data.message);
                revertBtn.textContent = strings.undo;
                revertBtn.disabled = false;
            }
        })
        .catch(() => {
            alert(strings.connection_error);
            revertBtn.textContent = strings.undo;
            revertBtn.disabled = false;
        });
    });

    // Enable/Disable bulk purge button based on confirm code text match
    const confirmPurgeInput = document.getElementById('input-confirm-purge');
    const purgeAllBtn = document.getElementById('btn-purge-all');

    if (confirmPurgeInput && purgeAllBtn) {
        confirmPurgeInput.addEventListener('input', function() {
            var val = confirmPurgeInput.value.trim().toLowerCase();
            if (val === 'purgar') {
                purgeAllBtn.disabled = false;
                purgeAllBtn.style.cursor = 'pointer';
                purgeAllBtn.style.opacity = '1';
            } else {
                purgeAllBtn.disabled = true;
                purgeAllBtn.style.cursor = 'not-allowed';
                purgeAllBtn.style.opacity = '0.4';
            }
        });
    }

    // Execute Bulk Reset / Recovery operation
    if (purgeAllBtn) {
        purgeAllBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const confirmPurgeInput = document.getElementById('input-confirm-purge');
            var confirmText = confirmPurgeInput ? confirmPurgeInput.value.trim() : '';
            const checkPurgeHistory = document.getElementById('check-purge-history');
            var purgeHistory = checkPurgeHistory ? checkPurgeHistory.checked : false;

            if (confirmText.toLowerCase() !== 'purgar') {
                return;
            }

            if (!confirm(strings.confirm_bulk_purge)) {
                return;
            }

            purgeAllBtn.textContent = strings.purging_db;
            purgeAllBtn.disabled = true;

            const params = new URLSearchParams();
            params.append('action', 'baloa_structure_auditor_seo_revert_all_fixes');
            params.append('confirm_code', confirmText);
            params.append('purge_history', purgeHistory ? 'true' : 'false');
            params.append('nonce', nonce);

            fetch(window.ajaxurl || ajaxurl, {
                method: 'POST',
                body: params,
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    alert(res.data.message);
                    if (confirmPurgeInput) confirmPurgeInput.value = '';
                    purgeAllBtn.textContent = strings.purge_all_btn;
                    purgeAllBtn.disabled = true;
                    purgeAllBtn.style.opacity = '0.5';
                    loadFixes();
                } else {
                    alert('Error: ' + res.data.message);
                    purgeAllBtn.textContent = strings.purge_all_btn;
                    purgeAllBtn.disabled = false;
                }
            })
            .catch(() => {
                alert(strings.connection_error);
                purgeAllBtn.textContent = strings.purge_all_btn;
                purgeAllBtn.disabled = false;
            });
        });
    }
});

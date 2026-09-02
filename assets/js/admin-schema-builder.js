document.addEventListener('DOMContentLoaded', () => {
    if (typeof bsaSchemaBuilder === 'undefined') return;

    console.log('Baloa Schema Builder Initialized for post: ' + bsaSchemaBuilder.post_id);

    /**
     * Sends schema nodes to the backend via fetch for validation and persistence.
     *
     * @param {Array} nodes Schema.org structured data nodes.
     * @returns {Promise} Fetch response json promise.
     */
    window.bsaSaveSchema = function(nodes) {
        const params = new URLSearchParams();
        params.append('action', 'baloa_structure_auditor_seo_save_schema');
        params.append('nonce', bsaSchemaBuilder.nonce);
        params.append('post_id', bsaSchemaBuilder.post_id);
        params.append('schema_nodes', JSON.stringify(nodes));

        return fetch(window.ajaxurl || ajaxurl, {
            method: 'POST',
            body: params,
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
        }).then(r => {
            if (!r.ok) {
                return r.json().then(err => { throw err; });
            }
            return r.json();
        });
    };

    const saveSchemaBtn = document.getElementById('baloa-save-schema-btn');
    if (saveSchemaBtn) {
        saveSchemaBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const schemaJsonInput = document.getElementById('baloa-schema-json');
            var val = schemaJsonInput ? schemaJsonInput.value.trim() : '';
            if (val === '') {
                val = '[]';
            }
            var nodes;
            const feedback = document.getElementById('baloa-schema-feedback');
            try {
                nodes = JSON.parse(val);
            } catch (err) {
                if (feedback) feedback.innerHTML = '<span style="color:#ef4444;">Error: JSON inválido. Revisa la sintaxis.</span>';
                return;
            }

            if (!Array.isArray(nodes)) {
                nodes = [nodes];
            }

            if (feedback) feedback.innerHTML = '<span style="color:#3b82f6;">Validando y guardando esquema...</span>';
            
            window.bsaSaveSchema(nodes)
            .then(function(res) {
                if (res.success) {
                    if (feedback) feedback.innerHTML = '<span style="color:#22c55e;">✓ Esquema guardado y validado correctamente.</span>';
                } else {
                    var msg = res.data && res.data.message ? res.data.message : 'Error al validar el esquema.';
                    if (feedback) feedback.innerHTML = '<span style="color:#ef4444;">✗ ' + msg + '</span>';
                }
            })
            .catch(function(errObj) {
                var msg = errObj && errObj.data && errObj.data.message ? errObj.data.message : 'Error de comunicación con el servidor.';
                if (feedback) feedback.innerHTML = '<span style="color:#ef4444;">✗ ' + msg + '</span>';
            });
        });
    }
});

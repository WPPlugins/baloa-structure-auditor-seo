(function () {
  const admin = window.BALOA_Admin;

  admin.updateReadabilityPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'readability' || !admin.state.lastDashboardResult) return;
    
    if (state.readabilityPosts.length === 0) {
      admin.loadLatestPostsDropdown(state);
    }
    
    const details = admin.state.lastDashboardResult.readability?.details || {};
    const longSentences = details.samples?.long_sentences || [];
    const text = longSentences.join(' ');
    
    if (!text.trim()) {
      state.spellingSuggestions = [];
      return;
    }
    admin.runLanguageToolSpellcheck(state, text);
  };

  admin.runLanguageToolSpellcheck = function (state, text) {
    state.spellingLoading = true;

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_check_grammar');
    params.append('nonce', BALOA.nonce);
    params.append('text', text);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      state.spellingLoading = false;
      state.spellingSuggestions = res.success ? (res.data.suggestions || []) : [];
    })
    .catch(() => {
      state.spellingLoading = false;
      state.spellingSuggestions = [];
    });
  };

  admin.loadLatestPostsDropdown = function (state) {
    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_get_latest_posts');
    params.append('nonce', BALOA.nonce);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      if (res.success && res.data.posts) {
        state.readabilityPosts = res.data.posts;
      }
    })
    .catch(() => {});
  };

  admin.improveReadabilityWithAI = function () {
    const state = window.baloaDashboardState;
    if (!state || !state.aiReadabilityInput.trim()) return;
    state.aiReadabilityStatus = 'Reescribiendo con IA...';
    state.aiReadabilityVisible = false;

    const params = new URLSearchParams();
    params.append('action', 'baloa_structure_auditor_seo_improve_readability');
    params.append('nonce', BALOA.nonce);
    params.append('text', state.aiReadabilityInput);

    fetch(BALOA.ajax_url, {
      method: 'POST',
      body: params,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      state.aiReadabilityStatus = '';
      state.aiReadabilityResult = res.success ? res.data.rewritten : '';
      state.aiReadabilityVisible = res.success;
    })
    .catch(() => {
      state.aiReadabilityStatus = '';
      alert('Esta característica requiere una clave API de Gemini o OpenAI.');
    });
  };
})();

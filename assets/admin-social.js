(function () {
  const admin = window.BALOA_Admin;

  admin.updateSocialPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'metatags' || !admin.state.lastDashboardResult) return;

    const d = admin.state.lastDashboardResult;
    const details = d.metatags?.details || {};
    const ogTitle = details['og:title'] || details['title'] || '';
    const ogDesc = details['og:description'] || details['desc'] || '';
    const twTitle = details['twitter:title'] || ogTitle || '';
    const twDesc = details['twitter:description'] || ogDesc || '';

    state.socialOgTitle = ogTitle;
    state.socialOgDesc = ogDesc;
    state.socialOgImg = details['og:image'] || '';
    state.socialTwTitle = twTitle;
    state.socialTwDesc = twDesc;
    state.socialTwImg = details['twitter:image'] || details['og:image'] || '';
    state.socialDomain = d.url ? admin.getDomainFromUrl(d.url) : 'TUDOMINIO.COM';
  };

  admin.getDomainFromUrl = function (url) {
    try {
      return new URL(url).hostname.toUpperCase();
    } catch (e) {
      return 'TUDOMINIO.COM';
    }
  };
})();

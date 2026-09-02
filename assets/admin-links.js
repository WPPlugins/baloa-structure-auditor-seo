(function () {
  const admin = window.BALOA_Admin;

  admin.updateLinksPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'links' || !admin.state.lastDashboardResult) return;

    const details = admin.state.lastDashboardResult.links?.details || {};
    const linkDetails = details.links || {};
    const internal = linkDetails.internal_sample || [];
    const external = linkDetails.external_sample || [];

    const total = (linkDetails.internal_count || 0) + (linkDetails.external_count || 0);
    state.linksTotalSummary = `${total} enlace(s) detectado(s) (${linkDetails.internal_count || 0} internos, ${linkDetails.external_count || 0} externos)`;

    const allLinks = [
      ...internal.map(l => ({ ...l, origin: 'interno' })),
      ...external.map(l => ({ ...l, origin: 'externo' }))
    ];

    state.linksInventory = admin.mapLinksInventory(allLinks, details.broken_links?.results || {});
    state.linksHealth = admin.mapLinksHealth(allLinks);
  };

  admin.mapLinksInventory = function (allLinks, brokenResults) {
    return allLinks.map(link => {
      const status = brokenResults[link.href];
      const code = status ? parseInt(status) : null;
      return {
        text: link.text || '',
        origin: link.origin,
        href: link.href,
        truncatedHref: link.href.length > 40 ? link.href.substring(0, 37) + '...' : link.href,
        statusVal: code,
        statusText: code ? (code >= 200 && code < 300 ? `${code} OK` : `${code}`) : '—'
      };
    });
  };

  admin.mapLinksHealth = function (allLinks) {
    const generics = [
      'click', 'clic', 'aquí', 'aqui', 'leer más', 'leer mas', 'enlace', 'link', 
      'ir', 'ver', 'más', 'mas', 'here', 'click here', 'read more', 'saber más', 
      'saber mas', 'info', 'información', 'informacion', 'este artículo', 'este articulo'
    ];
    const weak = [];
    allLinks.forEach(link => {
      const clean = (link.text || '').trim().toLowerCase();
      const isGeneric = generics.some(kw => clean === kw || clean.replace(/[^a-z0-9áéíóúñ]/g, '') === kw);
      if (!clean) {
        weak.push({ href: link.href, text: '', reason: 'Falta texto ancla (el enlace está vacío o contiene solo una imagen sin alt).' });
      } else if (isGeneric) {
        weak.push({ href: link.href, text: link.text, reason: `Usa un texto de anclaje muy genérico ("${link.text}") que no aporta contexto semántico.` });
      }
    });
    return weak;
  };
})();

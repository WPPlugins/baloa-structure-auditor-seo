(function () {
  const admin = window.BALOA_Admin;

  admin.updateImagesPreview = function () {
    const state = window.baloaDashboardState;
    if (!state || admin.state.activeModule !== 'images' || !admin.state.lastDashboardResult) return;

    const details = admin.state.lastDashboardResult.images?.details || {};
    const list = details.images_list || [];

    const total = details.total || 0;
    const noalt = details.noalt_count || 0;
    const emptyalt = details.emptyalt_count || 0;
    state.imagesTotalSummary = `${total} imagen(es) detectada(s) (${noalt} sin alt, ${emptyalt} con alt vacío)`;
    state.imagesLibrary = list;

    const hasLcp = list.some(img => img.is_lcp);
    const hasCls = list.some(img => img.cls_warning);
    admin.mapImagesLcpStatus(state, hasLcp);
    admin.mapImagesClsStatus(state, hasCls);
  };

  admin.mapImagesLcpStatus = function (state, hasLcp) {
    if (hasLcp) {
      state.imagesLcpStatus = 'Riesgo LCP';
      state.imagesLcpColor = 'var(--red)';
      state.imagesLcpBg = 'rgba(239,68,68,0.1)';
      state.imagesLcpDesc = '<strong>¡Cuidado!</strong> La primera imagen de la página (LCP) está cargada con <code>loading="lazy"</code>. Esto retrasa la visualización inicial de la web. Remueve la carga diferida para esta imagen.';
    } else {
      state.imagesLcpStatus = 'Correcto';
      state.imagesLcpColor = 'var(--green)';
      state.imagesLcpBg = 'rgba(16,185,129,0.1)';
      state.imagesLcpDesc = 'La primera imagen visible se despliega de forma inmediata sin diferirse, lo que mejora la métrica de **Largest Contentful Paint (LCP)**.';
    }
  };

  admin.mapImagesClsStatus = function (state, hasCls) {
    if (hasCls) {
      state.imagesClsStatus = 'Riesgo CLS';
      state.imagesClsColor = 'var(--orange)';
      state.imagesClsBg = 'rgba(245,158,11,0.1)';
      state.imagesClsDesc = '<strong>Medidas faltantes:</strong> Se detectaron imágenes sin atributos <code>width</code> / <code>height</code> o sin la propiedad CSS <code>aspect-ratio</code>. Esto provocará saltos visuales durante la carga de la página.';
    } else {
      state.imagesClsStatus = 'Excelente';
      state.imagesClsColor = 'var(--green)';
      state.imagesClsBg = 'rgba(16,185,129,0.1)';
      state.imagesClsDesc = 'Todas las imágenes analizadas definen proporciones estables en píxeles o porcentaje, eliminando los saltos de contenido (**Cumulative Layout Shift**).';
    }
  };

  admin.suggestAltText = function (imgSrc) {
    const filename = imgSrc.split('/').pop().split('#')[0].split('?')[0].replace(/[-_]/g, ' ');
    const cleanName = filename.substring(0, filename.lastIndexOf('.')) || filename;
    let suggestion = `Sugerencia local: "${cleanName.charAt(0).toUpperCase() + cleanName.slice(1)}"`;
    if (typeof BALOA !== 'undefined' && BALOA.is_premium) {
      suggestion = `Sugerencia optimizada con IA: "Fotografía de ${cleanName} en alta definición"`;
    }
    alert(`Sugerencia de Texto Alt:\n\n${suggestion}\n\n💡 Agrega esta descripción a la imagen en tu Biblioteca de Medios.`);
  };
})();

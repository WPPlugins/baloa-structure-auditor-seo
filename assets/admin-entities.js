(function () {
  const admin = window.BALOA_Admin;

  /**
   * Maps present/missing entity arrays into the Alpine bricks state.
   * Each brick: { name: string, isPresent: boolean, tip: string }
   * @param {Object} state - window.baloaDashboardState reference
   * @param {Object} details - entities.details from analysis result
   */
  admin.mapEntitiesBricks = function (state, details) {
    const present = details.present || [];
    const missing = details.missing || [];
    const owlTips = details.all_owl_tips || {};
    const defaultTip = 'Integra este concept en tu post para mejorar la relevancia temática general.';

    const presentBricks = present.map(function (name) {
      return { name: name, isPresent: true, tip: owlTips[name] || defaultTip };
    });
    const missingBricks = missing.map(function (name) {
      return { name: name, isPresent: false, tip: owlTips[name] || defaultTip };
    });

    state.bricks = presentBricks.concat(missingBricks);
    state.selectedBrick = null;
  };

  /**
   * Maps coverage percentage into stability gauge state.
   * Thresholds: >=80 green/solid, >=40 orange/acceptable, else red/critical
   * @param {Object} state - window.baloaDashboardState reference
   * @param {number} coveragePct - coverage percentage 0-100
   */
  admin.mapEntitiesStability = function (state, coveragePct) {
    state.entitiesStability = coveragePct;

    if (coveragePct >= 80) {
      state.entitiesStabilityStatus = 'Muro Sólido & Estable ✓';
      state.entitiesStabilityColor = 'var(--green)';
    } else if (coveragePct >= 40) {
      state.entitiesStabilityStatus = 'Estabilidad Aceptable (Mejorable)';
      state.entitiesStabilityColor = 'var(--orange)';
    } else {
      state.entitiesStabilityStatus = 'Muro Críticamente Inestable ⚠️';
      state.entitiesStabilityColor = 'var(--red)';
    }
  };

  /**
   * Renders the Entities Semantic Authority Map by assigning
   * reactive data to window.baloaDashboardState (Alpine picks it up).
   * No jQuery DOM manipulation — all rendering delegated to Alpine template.
   */
  admin.renderEntitiesMap = function () {
    const state = window.baloaDashboardState;
    if (!state) return;

    const res = admin.state.lastDashboardResult;
    if (!res) {
      state.bricks = [];
      state.selectedBrick = null;
      state.entitiesNiche = 'Detectando...';
      state.entitiesStability = 0;
      state.entitiesStabilityStatus = 'Muro Inestable';
      state.entitiesStabilityColor = 'var(--red)';
      return;
    }

    const details = (res.entities || {}).details || {};

    if (!details.niche) {
      state.entitiesNiche = 'Nicho: No detectado';
      state.bricks = [];
      state.selectedBrick = null;
      admin.mapEntitiesStability(state, 0);
      state.entitiesStabilityStatus = 'Faltan Datos de Entidades';
      state.entitiesStabilityColor = 'var(--text-muted)';
      return;
    }

    state.entitiesNiche = 'Nicho: ' + (details.niche_name || 'Nicho General');
    admin.mapEntitiesStability(state, Math.round((details.coverage || 0) * 100));
    admin.mapEntitiesBricks(state, details);
  };
})();

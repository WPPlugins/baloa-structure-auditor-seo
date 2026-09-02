(function () {
  var adminTarget = window.BALOA_Admin || window.admin || {};

  if (adminTarget.registerView) {
    adminTarget.registerView('entities', {
      initialized: false,
      loaded: false,
      rendered: false,
      healthy: true,
      error: null,

      mapEntitiesBricks: function (state, details) {
        var present = (details && details.present) || [];
        var missing = (details && details.missing) || [];
        var owlTips = (details && details.all_owl_tips) || {};
        var defaultTip = 'Integra este concept en tu post para mejorar la relevancia temática general.';

        var presentBricks = present.map(function (name) {
          return { name: name, isPresent: true, tip: owlTips[name] || defaultTip };
        });
        var missingBricks = missing.map(function (name) {
          return { name: name, isPresent: false, tip: owlTips[name] || defaultTip };
        });

        state.bricks = presentBricks.concat(missingBricks);
        state.selectedBrick = null;
      },

      mapEntitiesStability: function (state, coveragePct) {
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
      },

      render: function () {
        try {
          var state = window.baloaDashboardState;
          if (!state) return;

          var res = adminTarget.state && adminTarget.state.lastDashboardResult;
          if (!res) {
            state.bricks = [];
            state.selectedBrick = null;
            state.entitiesNiche = 'Detectando...';
            state.entitiesStability = 0;
            state.entitiesStabilityStatus = 'Muro Inestable';
            state.entitiesStabilityColor = 'var(--red)';
            return;
          }

          var details = (res.entities || {}).details || {};

          if (!details.niche) {
            state.entitiesNiche = 'Nicho: No detectado';
            state.bricks = [];
            state.selectedBrick = null;
            this.mapEntitiesStability(state, 0);
            state.entitiesStabilityStatus = 'Faltan Datos de Entidades';
            state.entitiesStabilityColor = 'var(--text-muted)';
            return;
          }

          state.entitiesNiche = 'Nicho: ' + (details.niche_name || 'Nicho General');
          this.mapEntitiesStability(state, Math.round((details.coverage || 0) * 100));
          this.mapEntitiesBricks(state, details);
          
          this.rendered = true;
        } catch (error) {
          this.error = error;
          this.healthy = false;
          if (adminTarget.logger && typeof adminTarget.logger.error === 'function') {
            adminTarget.logger.error('entities', error);
          }
          // Si el estado reactivo falla, al menos dejamos rastro en consola y marcamos unhealthy
        }
      },

      init: function () {
        // No specific DOM listeners required beyond Alpine reactive bindings
        this.initialized = true;
      },

      validateDependencies: function () {
        var ok = true;
        if (!adminTarget.state) ok = false;
        if (!document.querySelector('.seoi-dashboard-root')) ok = false;
        return ok;
      },

      load: function () {
        // No network load for entities view; it relies on admin.state.lastDashboardResult
        this.loaded = true;
      },

      refresh: function () { this.load(); this.render(); },

      destroy: function () {},

      recover: function () { this.error = null; this.healthy = true; try { this.init(); this.load(); this.render(); } catch(e){ console.error(e); } }
    });

    // backward-compatible delegators
    var view = adminTarget.viewRegistry && adminTarget.viewRegistry['entities'];
    if (view) {
      adminTarget.mapEntitiesBricks = function(state, details) { return view.mapEntitiesBricks(state, details); };
      adminTarget.mapEntitiesStability = function(state, pct) { return view.mapEntitiesStability(state, pct); };
      adminTarget.renderEntitiesMap = function() { return view.render(); };
    }
  }
})();

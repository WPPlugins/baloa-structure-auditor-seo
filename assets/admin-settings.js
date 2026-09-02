document.addEventListener('DOMContentLoaded', () => {
    var sections = ['license', 'api', 'analysis', 'ui'];
    var form = document.querySelector('.baloa-settings-form');
    if (!form) return;
    
    // Obtener los elementos hijos del formulario (excepto inputs ocultos de settings_fields y el submit)
    var children = Array.from(form.children);
    
    // Agrupar dinámicamente los H2 y sus tablas/párrafos asociados en divs de contenido de pestaña
    var currentGroup = null;
    var groupIndex = 0;
    
    children.forEach(function(el) {
        if (el.tagName.toLowerCase() === 'input' && el.getAttribute('type') === 'hidden') {
            return;
        }
        if (el.tagName.toLowerCase() === 'p' && el.classList.contains('submit')) {
            return;
        }

        if (el.tagName.toLowerCase() === 'h2') {
            var sectionKey = sections[groupIndex] || 'section-' + groupIndex;
            currentGroup = document.createElement('div');
            currentGroup.className = 'baloa-tab-content';
            currentGroup.id = 'tab-baloa-settings-' + sectionKey;
            // Insertar el contenedor antes del H2 actual
            el.parentNode.insertBefore(currentGroup, el);
            groupIndex++;
        }
        if (currentGroup) {
            currentGroup.appendChild(el);
        }
    });
    
    // Inicializar el estado de visibilidad
    document.querySelectorAll('.baloa-tab-content').forEach(function(tab) {
        tab.style.display = 'none';
    });
    var defaultTab = document.getElementById('tab-baloa-settings-license');
    if (defaultTab) {
        defaultTab.style.display = 'block';
    }
    
    // Manejador del click de pestañas
    document.querySelectorAll('.baloa-tab-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var tabKey = btn.getAttribute('data-tab');
            
            // Alternar clases activas
            document.querySelectorAll('.baloa-tab-btn').forEach(function(b) {
                b.classList.remove('active');
            });
            btn.classList.add('active');
            
            // Ocultar y mostrar con transición de opacidad simple
            document.querySelectorAll('.baloa-tab-content').forEach(function(tab) {
                tab.style.display = 'none';
            });
            var targetTab = document.getElementById('tab-baloa-settings-' + tabKey);
            if (targetTab) {
                targetTab.style.display = 'block';
                targetTab.style.opacity = '0';
                let op = 0;
                const timer = setInterval(() => {
                    if (op >= 1) clearInterval(timer);
                    targetTab.style.opacity = op;
                    op += 0.15;
                }, 15);
            }
        });
    });
});

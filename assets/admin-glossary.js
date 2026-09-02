document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('baloa-glossary-search');
    const cards = document.querySelectorAll('.glossary-card');
    const noResults = document.getElementById('glossary-no-results');
    let currentCategory = 'all';

    // 1. FILTER BY SEARCH & CATEGORY
    function filterGlossary() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        cards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            const searchContent = card.getAttribute('data-search-content') || '';
            
            const matchesCat = (currentCategory === 'all' || cardCategory === currentCategory);
            const matchesSearch = (!query || searchContent.includes(query));

            if (matchesCat && matchesSearch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    // 2. SEARCH INPUT EVENT
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterGlossary();
        });
    }

    // 3. CATEGORY SWITCHING
    document.querySelectorAll('[data-glossary-cat]').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('[data-glossary-cat]').forEach(btn => btn.classList.remove('active'));
            el.classList.add('active');

            currentCategory = el.getAttribute('data-glossary-cat');
            filterGlossary();
        });
    });

    // 4. COLLAPSIBLE EXAMPLES
    document.querySelectorAll('.btn-toggle-examples').forEach(btn => {
        btn.addEventListener('click', function() {
            const panel = btn.nextElementSibling;
            if (!panel || !panel.classList.contains('examples-panel')) return;
            
            const isHidden = panel.style.display === 'none' || getComputedStyle(panel).display === 'none';
            if (isHidden) {
                panel.style.display = 'block';
                const span = btn.querySelector('span');
                if (span) span.textContent = '👁️ Ocultar Ejemplos';
                btn.classList.add('active');
                btn.style.borderColor = 'rgba(79, 142, 247, 0.4)';
            } else {
                panel.style.display = 'none';
                const span = btn.querySelector('span');
                if (span) span.textContent = '👁️ Ver Ejemplos Código (Paso vs Fallo)';
                btn.classList.remove('active');
                btn.style.borderColor = 'rgba(255,255,255,0.1)';
            }
        });
    });

    // 5. HASHTAG NAVIGATION (DEEP LINK ROUTER)
    function checkHashLink() {
        const hash = window.location.hash;
        if (hash && hash.startsWith('#term-')) {
            const targetId = hash.substring(1);
            const targetCard = document.getElementById(targetId);
            
            if (targetCard) {
                // Remove all filtering so target is visible
                document.querySelectorAll('[data-glossary-cat]').forEach(btn => btn.classList.remove('active'));
                const allBtn = document.querySelector('[data-glossary-cat="all"]');
                if (allBtn) allBtn.classList.add('active');
                currentCategory = 'all';
                if (searchInput) searchInput.value = '';
                filterGlossary();

                // Smooth scroll to target card
                const topbar = document.querySelector('.topbar');
                const topbarHeight = topbar ? topbar.offsetHeight : 0;
                const targetY = targetCard.getBoundingClientRect().top + window.scrollY - topbarHeight - 40;
                
                window.scrollTo({
                    top: targetY,
                    behavior: 'smooth'
                });

                // Highlight animation
                targetCard.style.borderColor = '#4f8ef7';
                targetCard.style.boxShadow = '0 0 16px rgba(79, 142, 247, 0.2)';
                targetCard.style.transform = 'translateY(-2px)';

                // Auto expand examples panel
                const panel = targetCard.querySelector('.examples-panel');
                if (panel) panel.style.display = 'block';
                const toggleSpan = targetCard.querySelector('.btn-toggle-examples span');
                if (toggleSpan) toggleSpan.textContent = '👁️ Ocultar Ejemplos';
                
                // Dim down after a few seconds
                setTimeout(function() {
                    targetCard.style.borderColor = 'rgba(255,255,255,0.05)';
                    targetCard.style.boxShadow = 'none';
                    targetCard.style.transform = 'none';
                }, 3000);
            }
        }
    }

    // Run on startup
    setTimeout(checkHashLink, 200);

    // Also run if hash changes without reloading
    window.addEventListener('hashchange', function() {
        checkHashLink();
    });
});

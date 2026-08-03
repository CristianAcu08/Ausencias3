// Password Visibility Toggle Listener
document.addEventListener('click', function(e) {
    const button = e.target.closest('.btn-toggle-password');
    if (!button) return;
    
    let input = null;
    if (button.dataset.target) {
        input = document.getElementById(button.dataset.target);
    } else {
        const container = button.closest('.input-icon-wrapper') || button.closest('.input-password-container') || button.parentElement;
        if (container) {
            input = container.querySelector('input[type="password"]') || container.querySelector('input[type="text"]');
        }
    }
    
    if (input) {
        const eyeIcon = button.querySelector('.eye-icon');
        const eyeIconOff = button.querySelector('.eye-icon-off');
        
        if (input.type === 'password') {
            input.type = 'text';
            if (eyeIcon) eyeIcon.style.display = 'none';
            if (eyeIconOff) eyeIconOff.style.display = 'block';
        } else {
            input.type = 'password';
            if (eyeIcon) eyeIcon.style.display = 'block';
            if (eyeIconOff) eyeIconOff.style.display = 'none';
        }
    }
});

// Mobile Sidebar Menu Toggler
document.addEventListener('DOMContentLoaded', function() {
    const btnHamburger = document.getElementById('btnHamburger');
    const btnCloseSidebar = document.getElementById('btnCloseSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const appSidebar = document.getElementById('appSidebar');

    if (btnHamburger && appSidebar && sidebarOverlay) {
        // Abrir menú lateral
        btnHamburger.addEventListener('click', function() {
            appSidebar.classList.add('open');
            sidebarOverlay.classList.add('active');
        });

        // Función para cerrar menú
        function closeMenu() {
            appSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
        }

        // Cerrar al hacer clic en el overlay
        sidebarOverlay.addEventListener('click', closeMenu);

        // Cerrar al hacer clic en el botón de cerrar interno
        if (btnCloseSidebar) {
            btnCloseSidebar.addEventListener('click', closeMenu);
        }

        // Cerrar al navegar en móviles (clic en un enlace del sidebar)
        const navItems = appSidebar.querySelectorAll('.nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth <= 991) {
                    closeMenu();
                }
            });
        });
    }
});

// Auto-generate data-label attributes for mobile stacked card tables
function initResponsiveTables() {
    function processTable(table) {
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
        if (headers.length === 0) return;
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (headers[index] && !cell.hasAttribute('data-label') && !cell.hasAttribute('colspan')) {
                    cell.setAttribute('data-label', headers[index]);
                }
            });
        });
    }

    // Process initially loaded tables
    document.querySelectorAll('.custom-table, .report-table').forEach(processTable);

    // MutationObserver to watch for dynamically loaded or modified tables
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === Node.ELEMENT_NODE) {
                    if (node.classList && (node.classList.contains('custom-table') || node.classList.contains('report-table'))) {
                        processTable(node);
                    }
                    node.querySelectorAll('.custom-table, .report-table').forEach(processTable);
                }
            });
            if (mutation.target.nodeType === Node.ELEMENT_NODE && mutation.target.tagName === 'TBODY') {
                const table = mutation.target.closest('.custom-table, .report-table');
                if (table) {
                    processTable(table);
                }
            }
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initResponsiveTables);
} else {
    initResponsiveTables();
}




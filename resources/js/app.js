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


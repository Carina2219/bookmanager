/* ============================================================
   BookManager · Interacciones del dashboard
   ============================================================ */
(function () {
    'use strict';

    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle = document.getElementById('sidebarToggle');

    function abrirSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('is-open');
        backdrop.classList.add('is-visible');
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function cerrarSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-visible');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            if (sidebar && sidebar.classList.contains('is-open')) {
                cerrarSidebar();
            } else {
                abrirSidebar();
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', cerrarSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') cerrarSidebar();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 991.98) cerrarSidebar();
    });

    // Cierra automáticamente las alertas después de unos segundos.
    document.querySelectorAll('.alert-auto').forEach(function (alerta) {
        window.setTimeout(function () {
            if (window.bootstrap && bootstrap.Alert) {
                bootstrap.Alert.getOrCreateInstance(alerta).close();
            } else {
                alerta.remove();
            }
        }, 5500);
    });

    // Validación visual con Bootstrap.
    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Confirmación para acciones destructivas.
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const mensaje = form.getAttribute('data-confirm') || '¿Seguro que deseas continuar?';
            if (!window.confirm(mensaje)) {
                event.preventDefault();
            }
        });
    });
})();

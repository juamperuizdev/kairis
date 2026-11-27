/* ==========================================================================
   Kairis backend — interacciones del layout Horizon sobre Bulma
   Se carga además de backend.js, que conserva la lógica existente del CRM.
   ========================================================================== */

(function () {
    'use strict';

    /**
     * Devuelve todos los elementos que coinciden con el selector.
     * @param {string} selector
     * @param {ParentNode} root
     * @returns {HTMLElement[]}
     */
    function all(selector, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(selector));
    }

    /** Abre o cierra el sidebar en pantallas pequeñas. */
    function toggleSidebar() {
        var sidebar = document.querySelector('.hz-sidebar');
        if (sidebar) {
            sidebar.classList.toggle('is-open');
        }
    }

    /** Cierra el sidebar y los dropdowns abiertos. */
    function closeOverlays() {
        var sidebar = document.querySelector('.hz-sidebar');
        if (sidebar) {
            sidebar.classList.remove('is-open');
        }
        all('.hz-dropdown.is-open').forEach(function (dropdown) {
            dropdown.classList.remove('is-open');
        });
        all('[data-dropdown-toggle][aria-expanded="true"]').forEach(function (button) {
            button.setAttribute('aria-expanded', 'false');
        });
    }

    /**
     * Inicializa los gráficos declarados con data-chart y data-options.
     * Cada vista aporta únicamente el JSON de opciones de ECharts.
     */
    function initCharts() {
        if (typeof window.echarts === 'undefined') {
            return;
        }
        all('[data-chart]').forEach(function (element) {
            try {
                var options = JSON.parse(element.getAttribute('data-options') || '{}');
                var chart = window.echarts.init(element);
                chart.setOption(options);
                window.addEventListener('resize', function () {
                    chart.resize();
                });
            } catch (error) {
                console.warn('Kairis: no se pudo inicializar un gráfico.', error);
            }
        });
    }

    /**
     * Marca o desmarca todos los checkboxes de una tabla.
     * @param {HTMLInputElement} checkbox
     * @param {string} selector
     */
    function toggleAll(checkbox, selector) {
        all(selector).forEach(function (item) {
            item.checked = checkbox.checked;
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        all('[data-action="toggle-sidebar"]').forEach(function (button) {
            button.addEventListener('click', toggleSidebar);
        });

        var overlay = document.querySelector('.hz-overlay');
        if (overlay) {
            overlay.addEventListener('click', closeOverlays);
        }

        all('[data-dropdown-toggle]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.stopPropagation();
                var target = document.querySelector(button.getAttribute('data-dropdown-toggle'));
                var wasOpen = target && target.classList.contains('is-open');
                closeOverlays();
                if (target && !wasOpen) {
                    target.classList.add('is-open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.hz-dropdown, [data-dropdown-toggle], [data-action="toggle-sidebar"]')) {
                closeOverlays();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeOverlays();
            }
        });

        initCharts();
    });

    window.hzInitCharts = initCharts;
    window.hzToggleAll = toggleAll;
})();

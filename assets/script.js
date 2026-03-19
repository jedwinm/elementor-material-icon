/**
 * Material Icons for Elementor — Editor Script v2.0
 * Funcionalidades: API pública Google, virtual scroll, variantes, favoritos
 */
(function ($) {
    'use strict';

    /* ── Constantes ────────────────────────────────────────────────────────── */
    const ITEM_HEIGHT    = 96;   // px por fila
    const COLS_DEFAULT   = 9;    // columnas aproximadas (se recalcula)
    const BUFFER_ROWS    = 3;    // filas extra arriba/abajo para scroll suave
    const CACHE_KEY      = 'mie_icons_cache_v2';
    const CACHE_TTL_MS   = 24 * 60 * 60 * 1000; // 24 horas

    /* ── Estado global del picker ──────────────────────────────────────────── */
    const state = {
        allIcons:        [],     // [{name, categories}] cargados de la API
        filtered:        [],     // iconos visibles tras filtro/búsqueda
        favorites:       (window.MIE_DATA && window.MIE_DATA.favorites) || [],
        activeVariant:   'outlined',
        activeTab:       'all',  // 'all' | 'favorites'
        searchQuery:     '',
        selectedIcon:    null,
        inputField:      null,   // referencia al input de Elementor
        scrollTop:       0,
        cols:            COLS_DEFAULT,
        isOpen:          false,
    };

    /* ── Construir HTML del modal ──────────────────────────────────────────── */
    function buildModal() {
        if ($('#mie-overlay').length) return;

        const overlay = $('<div id="mie-overlay" class="mie-overlay"></div>');

        const modal = $(`
            <div id="mie-modal" class="mie-modal" role="dialog" aria-modal="true" aria-label="Selector de Material Icons">

                <div class="mie-modal__header">
                    <h2 class="mie-modal__title">Material Icons</h2>
                    <input type="text" class="mie-modal__search" placeholder="Buscar icono... (ej: home, arrow, star)" autocomplete="off" spellcheck="false">
                    <button class="mie-modal__close" title="Cerrar" aria-label="Cerrar selector">✕</button>
                </div>

                <div class="mie-modal__filters">
                    <span class="mie-filter-label">Variante</span>
                    <button class="mie-filter-btn is-active" data-variant="outlined">Outlined</button>
                    <button class="mie-filter-btn" data-variant="rounded">Rounded</button>
                    <button class="mie-filter-btn" data-variant="sharp">Sharp</button>
                </div>

                <div class="mie-modal__tabs">
                    <button class="mie-tab is-active" data-tab="all">
                        Todos los iconos <span class="mie-tab-count" id="mie-count-all">…</span>
                    </button>
                    <button class="mie-tab" data-tab="favorites">
                        ⭐ Favoritos <span class="mie-tab-count" id="mie-count-favs">0</span>
                    </button>
                </div>

                <div class="mie-results-count" id="mie-results-count"></div>

                <div class="mie-modal__body">
                    <div class="mie-scroll-container" id="mie-scroll">
                        <div class="mie-virtual-spacer" id="mie-spacer">
                            <div class="mie-grid" id="mie-grid"></div>
                        </div>
                        <div class="mie-state" id="mie-state">
                            <div class="mie-spinner"></div>
                            <span>Cargando iconos…</span>
                        </div>
                    </div>
                </div>

                <div class="mie-modal__footer">
                    <div class="mie-footer__preview">
                        <span class="material-symbols-outlined mie-footer__icon-preview" id="mie-preview-icon">touch_app</span>
                        <div>
                            <div class="mie-footer__icon-name" id="mie-preview-name">Ningún icono seleccionado</div>
                            <div class="mie-footer__icon-hint">Haz clic en un icono para seleccionarlo</div>
                        </div>
                    </div>
                    <button class="mie-btn-confirm" id="mie-btn-confirm" disabled>Usar este icono</button>
                </div>
            </div>
        `);

        $('body').append(overlay).append(modal);
    }

    /* ── Cargar iconos via proxy PHP (evita CORS) con caché localStorage ───── */
    async function loadIcons() {
        // 1. Intentar caché local primero (evita petición si ya tenemos datos recientes)
        try {
            const cached = localStorage.getItem(CACHE_KEY);
            if (cached) {
                const { ts, data } = JSON.parse(cached);
                if (Date.now() - ts < CACHE_TTL_MS && Array.isArray(data) && data.length > 0) {
                    state.allIcons = data;
                    onIconsLoaded();
                    return;
                }
            }
        } catch (_) {}

        // 2. Pedir los iconos al proxy PHP de WordPress.
        //    El navegador no puede hacer fetch directo a fonts.google.com (CORS),
        //    pero WordPress sí puede hacerlo server-side sin restricciones.
        try {
            const res = await fetch(MIE_DATA.api_url);
            if (!res.ok) throw new Error('HTTP ' + res.status);

            const json = await res.json();
            if (!json.success || !Array.isArray(json.data)) {
                throw new Error('Respuesta inesperada del proxy');
            }

            state.allIcons = json.data; // ya normalizados y sanitizados por PHP

            // 3. Guardar en caché localStorage por 24 h
            try {
                localStorage.setItem(CACHE_KEY, JSON.stringify({
                    ts:   Date.now(),
                    data: state.allIcons,
                }));
            } catch (_) {}

            onIconsLoaded();

        } catch (err) {
            console.warn('[MIE] Error cargando iconos via proxy:', err);
            showState('error', '⚠️ No se pudieron cargar los iconos. Revisa la consola para más detalles.');
        }
    }

    function onIconsLoaded() {
        $('#mie-count-all').text(state.allIcons.length.toLocaleString());
        applyFilters();
        hideState();
    }

    /* ── Filtrado y búsqueda ────────────────────────────────────────────────── */
    function applyFilters() {
        const q = state.searchQuery.toLowerCase().trim();

        let pool = state.activeTab === 'favorites'
            ? state.allIcons.filter(ic => state.favorites.includes(ic.name))
            : state.allIcons;

        if (q) {
            pool = pool.filter(ic =>
                ic.name.includes(q) ||
                (ic.tags && ic.tags.some(t => t.toLowerCase().includes(q)))
            );
        }

        state.filtered = pool;

        const count = pool.length;
        $('#mie-results-count').text(
            q ? `${count.toLocaleString()} resultado${count !== 1 ? 's' : ''} para "${q}"` : ''
        );

        updateFavCount();

        if (count === 0) {
            showState('empty', '🔍 No se encontraron iconos para "' + q + '"');
            $('#mie-spacer').hide();
        } else {
            hideState();
            $('#mie-spacer').show();
        }

        recalcLayout();
        state.scrollTop = 0;
        $('#mie-scroll').scrollTop(0);
        renderVirtualRows();
    }

    /* ── Virtual Scroll ─────────────────────────────────────────────────────── */
    function recalcLayout() {
        const containerWidth = $('#mie-scroll').width() - 40; // padding
        const itemMinWidth = 72;
        state.cols = Math.max(1, Math.floor(containerWidth / (itemMinWidth + 6)));
        const totalRows = Math.ceil(state.filtered.length / state.cols);
        const totalHeight = totalRows * ITEM_HEIGHT;
        $('#mie-spacer').height(totalHeight);
        $('#mie-grid').css('width', '100%');
    }

    function renderVirtualRows() {
        const scroll = $('#mie-scroll');
        const scrollTop = scroll.scrollTop();
        const containerH = scroll.height();

        const firstRow = Math.max(0, Math.floor(scrollTop / ITEM_HEIGHT) - BUFFER_ROWS);
        const visibleRows = Math.ceil(containerH / ITEM_HEIGHT) + BUFFER_ROWS * 2;
        const lastRow = firstRow + visibleRows;

        const firstIdx = firstRow * state.cols;
        const lastIdx  = Math.min(lastRow * state.cols, state.filtered.length);

        const offsetY = firstRow * ITEM_HEIGHT;
        $('#mie-grid').css('top', offsetY + 'px');

        let html = '';
        const variant = state.activeVariant;
        const fontClass = 'material-symbols-' + variant;

        for (let i = firstIdx; i < lastIdx; i++) {
            const ic = state.filtered[i];
            if (!ic) continue;
            const isSel  = state.selectedIcon === ic.name ? ' is-selected' : '';
            const isFav  = state.favorites.includes(ic.name);
            const favCls = isFav ? ' is-fav' : '';
            const favTip = isFav ? 'Quitar de favoritos' : 'Añadir a favoritos';

            html += `<div class="mie-item${isSel}" data-icon="${escHtml(ic.name)}" title="${escHtml(ic.name)}">
                <button class="mie-item__fav${favCls}" data-fav="${escHtml(ic.name)}" title="${favTip}" aria-label="${favTip}">★</button>
                <span class="${fontClass} mie-item__icon">${escHtml(ic.name)}</span>
                <span class="mie-item__label">${escHtml(ic.name.replace(/_/g, ' '))}</span>
            </div>`;
        }

        $('#mie-grid').html(html);
    }

    /* ── Abrir / cerrar modal ───────────────────────────────────────────────── */
    function openPicker(inputField) {
        state.inputField = inputField;
        state.isOpen = true;
        buildModal();

        // Pre-seleccionar el icono actual del widget
        const current = inputField.val().trim();
        if (current) selectIcon(current, false);

        $('#mie-overlay, #mie-modal').addClass('is-open');

        // Cargar iconos si aún no están
        if (state.allIcons.length === 0) {
            loadIcons();
        } else {
            applyFilters();
        }

        // Focus en búsqueda
        setTimeout(() => $('#mie-modal .mie-modal__search').focus(), 220);

        // Recalcular al abrir por si cambió el tamaño
        setTimeout(recalcLayout, 250);
    }

    function closePicker() {
        state.isOpen = false;
        $('#mie-overlay, #mie-modal').removeClass('is-open');
    }

    /* ── Seleccionar icono ──────────────────────────────────────────────────── */
    function selectIcon(name, updateDOM) {
        state.selectedIcon = name;

        // Preview en footer
        const fontClass = 'material-symbols-' + state.activeVariant;
        $('#mie-preview-icon')
            .attr('class', fontClass + ' mie-footer__icon-preview')
            .text(name);
        $('#mie-preview-name').text(name);
        $('#mie-btn-confirm').prop('disabled', false);

        if (updateDOM !== false) {
            renderVirtualRows();
        }
    }

    /* ── Favoritos ──────────────────────────────────────────────────────────── */
    function toggleFavorite(iconName) {
        const idx = state.favorites.indexOf(iconName);
        if (idx === -1) {
            state.favorites.push(iconName);
        } else {
            state.favorites.splice(idx, 1);
        }

        updateFavCount();

        // Si estamos en la pestaña favoritos, re-filtrar
        if (state.activeTab === 'favorites') {
            applyFilters();
        } else {
            renderVirtualRows();
        }

        // Persistir vía AJAX
        $.post(MIE_DATA.ajax_url, {
            action: 'mie_toggle_favorite',
            icon:   iconName,
            nonce:  MIE_DATA.nonce,
        });
    }

    function updateFavCount() {
        $('#mie-count-favs').text(state.favorites.length);
    }

    /* ── Utilidades ─────────────────────────────────────────────────────────── */
    function showState(type, message) {
        const icon = type === 'error' ? '⚠️' : type === 'empty' ? '🔍' : '';
        if (type === 'loading') {
            $('#mie-state').html('<div class="mie-spinner"></div><span>Cargando iconos…</span>').show();
        } else {
            $('#mie-state').html(`<span class="mie-state__icon">${icon}</span><span>${message}</span>`).show();
        }
        $('#mie-spacer').hide();
    }

    function hideState() {
        $('#mie-state').hide();
        $('#mie-spacer').show();
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    /* ── Event Listeners ────────────────────────────────────────────────────── */
    function bindEvents() {

        // Abrir picker desde Elementor (evento custom del botón BUTTON control)
        window.addEventListener('mie:open_picker', function (e) {
            // Buscar el input del control icon_name en el mismo panel
            const panel = document.querySelector('#elementor-controls');
            const inputs = panel ? panel.querySelectorAll('input[data-setting="icon_name"]') : [];
            const inputField = inputs.length ? $(inputs[inputs.length - 1]) : null;
            if (inputField) openPicker(inputField);
        });

        // Elementor también puede emitir el evento como CustomEvent en el panel
        $(document).on('click', '[data-event="mie:open_picker"] button, .elementor-control-open_picker button', function () {
            const control = $(this).closest('.elementor-control-field, .elementor-control');
            const prevControl = control.closest('.elementor-control').prevAll('.elementor-control').first();
            const inputField = prevControl.find('input');
            if (inputField.length) openPicker(inputField);
        });

        // Cerrar con overlay o botón X
        $(document).on('click', '#mie-overlay, .mie-modal__close', closePicker);

        // Evitar cierre al clicar dentro del modal
        $(document).on('click', '#mie-modal', function (e) { e.stopPropagation(); });

        // Escape para cerrar
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && state.isOpen) closePicker();
        });

        // Búsqueda con debounce
        let searchTimer;
        $(document).on('input', '.mie-modal__search', function () {
            clearTimeout(searchTimer);
            const val = $(this).val();
            searchTimer = setTimeout(() => {
                state.searchQuery = val;
                applyFilters();
            }, 180);
        });

        // Cambiar variante
        $(document).on('click', '.mie-filter-btn[data-variant]', function () {
            const variant = $(this).data('variant');
            state.activeVariant = variant;
            $('.mie-filter-btn[data-variant]').removeClass('is-active');
            $(this).addClass('is-active');
            // Actualizar preview footer
            if (state.selectedIcon) {
                $('#mie-preview-icon')
                    .attr('class', 'material-symbols-' + variant + ' mie-footer__icon-preview');
            }
            renderVirtualRows();
        });

        // Cambiar tab
        $(document).on('click', '.mie-tab[data-tab]', function () {
            state.activeTab = $(this).data('tab');
            $('.mie-tab').removeClass('is-active');
            $(this).addClass('is-active');
            applyFilters();
        });

        // Clic en icono para seleccionar
        $(document).on('click', '.mie-item', function (e) {
            if ($(e.target).hasClass('mie-item__fav')) return;
            selectIcon($(this).data('icon'));
        });

        // Doble clic = seleccionar y confirmar
        $(document).on('dblclick', '.mie-item', function (e) {
            if ($(e.target).hasClass('mie-item__fav')) return;
            selectIcon($(this).data('icon'));
            confirmSelection();
        });

        // Toggle favorito
        $(document).on('click', '.mie-item__fav', function (e) {
            e.stopPropagation();
            toggleFavorite($(this).data('fav'));
        });

        // Botón confirmar
        $(document).on('click', '#mie-btn-confirm', confirmSelection);

        // Virtual scroll
        $(document).on('scroll', '#mie-scroll', function () {
            renderVirtualRows();
        });

        // Recalcular al redimensionar ventana
        let resizeTimer;
        $(window).on('resize', function () {
            if (!state.isOpen) return;
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                recalcLayout();
                renderVirtualRows();
            }, 150);
        });
    }

    function confirmSelection() {
        if (!state.selectedIcon || !state.inputField) return;

        state.inputField.val(state.selectedIcon).trigger('input');

        // Forzar actualización del preview de Elementor
        state.inputField[0].dispatchEvent(new Event('input', { bubbles: true }));
        state.inputField[0].dispatchEvent(new Event('change', { bubbles: true }));

        closePicker();
    }

    /* ── Init ────────────────────────────────────────────────────────────────── */
    $(document).ready(function () {
        bindEvents();
    });

})(jQuery);
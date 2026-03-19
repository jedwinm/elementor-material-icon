jQuery(document).ready(function($){

    let icons = [];

    // Cargar JSON
    $.getJSON(MIE_DATA.icons_url, function(data){
        icons = data;
    });

    // Crear modal
    const modal = $(`
        <div class="mie-modal">
            <div class="mie-modal-content">
                <input type="text" class="mie-search" placeholder="Buscar icono...">
                <div class="mie-grid"></div>
            </div>
        </div>
    `);

    $('body').append(modal);

    // Evento abrir
    $(document).on('click', '.elementor-control-open_picker button', function(){

        modal.show();
        renderIcons(icons);

        let inputField = $(this).closest('.elementor-control').prev().find('input');

        modal.on('click', '.mie-item', function(){
            let icon = $(this).data('icon');
            inputField.val(icon).trigger('input');
            modal.hide();
        });

    });

    // Buscar
    modal.on('keyup', '.mie-search', function(){
        let val = $(this).val().toLowerCase();
        let filtered = icons.filter(i => i.includes(val));
        renderIcons(filtered);
    });

    function renderIcons(list){
        let html = '';
        list.forEach(icon => {
            html += `
                <div class="mie-item" data-icon="${icon}">
                    <span class="material-symbols-outlined">${icon}</span>
                    <small>${icon}</small>
                </div>
            `;
        });
        modal.find('.mie-grid').html(html);
    }

});
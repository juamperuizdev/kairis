// Variable para el host
const baseUrl = (window.location.hostname == 'localhost') ? 'http://localhost/kairis' : window.location.origin;

$(function () {

    // Tooltips para elementos con atributo data-tooltip
    initTooltips();

    // Cierre de ventanas modales
    $('.modal-close, .modal-background').on('click', function () {
        cierra_modales($(this).parent('.modal'));
    });

    // Selecciona todos los checkbox de un listado
    $(':checkbox[name="selectAll"]').on('click', function () {
        $(':checkbox').prop('checked', this.checked);
    });

    // Función para scroll-top
    $(window).scroll(function () {
        if ($(this).scrollTop() > 200) { $('.scroll-top').fadeIn(); } else { $('.scroll-top').fadeOut(); }
    });

    $('.scroll-top').click(function () {
        $("html, body").animate({ scrollTop: 0 }, 600);
        return false;
    });

    var acc = document.getElementsByClassName("accordion");
    var i;

    for (i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function () {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.maxHeight) {
                panel.style.maxHeight = null;
            } else {
                panel.style.maxHeight = panel.scrollHeight + "px";
            }
        });
    }

    checkTrumbowyg();

    // Locale Español para Moment.js
    moment.locale('es');

});

document.addEventListener('DOMContentLoaded', function () {

    // FancyApps Fancybox initialization
    Fancybox.bind("[data-fancybox]", {
        // Your custom options
        Thumbs: {
            autoStart: false,
        },
    });

});

// Comprueba la existencia de Trumbowyg y lo inicializa si está presente
function checkTrumbowyg() {

    if (!$.fn.trumbowyg) {
        return;
    }

    $('.trumbowyg').trumbowyg({
        lang: 'es',
        btns: [['viewHTML'], ['undo', 'redo'], ['formatting'], ['foreColor', 'backColor'], ['strong', 'em', 'underline', 'del'], ['superscript', 'subscript'], ['justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'], ['link'], ['upload'], ['horizontalRule'], ['unorderedList', 'orderedList'], ['removeformat'], ['fullscreen']],
        tagsToRemove: ['script', 'link'],
        imageWidthModalEdit: true,
        resetCss: true,
        removeformatPasted: true,
        autogrow: false,
        autogrowOnEnter: false,
        minimalLinks: true,
        linkTargets: ['_blank', '_self'],
        plugins: {
            upload: {
                serverPath: baseUrl + '/api/file',
                fileFieldName: 'image',
                urlPropertyName: 'file',
                imageWidthModalEdit: true
            }
        }
    });
}

// Se utiliza para actualizar el nombre del input de tipo File con el nombre del archivo seleccionado
function attachmentName(inputName) {
    let fileInput = document.querySelector('input[name="' + inputName + '"]');
    let id = 'attachment-' + inputName
    document.getElementById(id).innerHTML = fileInput.files[0].name;
}

// Función que genera un token o cadena alfabética (minúsculas y mayúsculas) con una longitud indicada
function generateToken(size) {

    let caracteres = [].concat(
        ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
        'abcdefghijklmnopqrstuvwxyz'.split(''),
        'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('')
    );

    let token = '';
    for (let i = 0; i < size; i++) { token += caracteres[Math.floor(Math.random() * caracteres.length)]; }

    return token;

}

// Función que muestra el nuevo alert de Toastify
function showToastify(type, message) {

    let toastStyle = {};

    switch (type) {
        case 'error':
            toastStyle = { background: 'linear-gradient(to right, #ec3058, #b0003b)' }; break;
        default:
            toastStyle = { background: 'linear-gradient(to right, #7333bb, #5502b1)' }; break;
    }

    new Toastify({
        text: message,
        duration: 3000,
        gravity: 'bottom',
        position: 'center',
        style: toastStyle
    }).showToast();

}

// Función para manejar los switches de toggle
function switchToggle(type, id, value) {

    $.ajax({
        url: window.location.href + '/status',
        type: 'POST',
        data: {
            id: id,
            switch: type,
            value: value
        },
        dataType: 'json',
        success: function (response) {

            if (response.status) {
                // Recargar la tabla después de actualizar
                // search();
            } else {
                showToastify('error', 'Error al actualizar el estado');
            }
        },
        error: function () {
            showToastify('error', 'Error de conexión');
        }
    });

}

// Restablecer filtros de búsqueda
function restablecer_filtros() {

    document.getElementById('form-busqueda').reset();
    $(':checkbox').prop('checked', false);
    buscar();
}

// Función que cierra el modal
function cierra_modales(modal = null) {

    if (modal == null) {

        // Si no hay modal en la llamada a la función
        var i = 0;
        var id = '';
        var modals = document.getElementsByClassName('modal');

        // Recogemos todos los modales que existen en la vista, y comprobaremos uno a uno cual es el que está activo, para desactivarlo.

        for (i = 0; i < modals.length; i++) {
            id = '#' + modals[i].id
            if ($(id).hasClass('is-active')) {
                animateCSS(id, 'animate__fadeOutDown', 'animate__faster', function () { $(id).removeClass('is-active') });
                return false;
            }
        }

    } else {

        // Si hemos especificado un modal
        id = '#' + modal[0].id
        if ($(id).hasClass('is-active')) {
            animateCSS(id, 'animate__fadeOutDown', 'animate__faster', function () { $(id).removeClass('is-active') });
            return false;
        }

    }

}

// Función para activar o desactivar animaciones del animate.css
function animateCSS(element, animationName, velocidad, callback) {
    const node = document.querySelector(element)
    node.classList.add('animate__animated', animationName, velocidad)

    function handleAnimationEnd() {
        node.classList.remove('animate__animated', animationName)
        node.removeEventListener('animationend', handleAnimationEnd)

        if (typeof callback === 'function') callback()
    }

    node.addEventListener('animationend', handleAnimationEnd)
}

// Elimina un registro al hacer clic en el icono de eliminar del listado
function eliminar(id, reload = false) {

    var callback = function (data, textStatus) {
        if (data.status) {
            showToastify('success', data.message);
            if (reload) { location.reload(true); }
            buscar();
        } else {
            showToastify('error', data.message);
        }
    };

    if (confirm('¿Estás seguro que deseas borrar el elemento seleccionado?') == true) { ajax(); }

    function ajax() {
        $.ajax({
            type: "POST",
            url: window.location.href + 'delete',
            dataType: "JSON",
            data: { id: id },
            success: callback,
            error: function (x, t, e) { showToastify('error', 'Error'); }
        });
    }

}

// Elimina una imagen asociada a un contenido
function eliminarImagen(id, archivo) {

    var callback = function (data, textStatus) {
        if (data.status) {
            showToastify('success', data.message);
            setTimeout(function () { window.location.href = ""; }, 500);
        } else {
            showToastify('error', data.message);
        }
    };

    if (confirm('¿Estás seguro que deseas borrar el elemento seleccionado?') == true) { ajax(); }

    function ajax() {
        $.ajax({
            type: "POST",
            url: window.location.href + '../../delete-image',
            dataType: "JSON",
            data: { id: id, nombre: archivo },
            success: callback,
            error: function (x, t, e) { showToastify('error', 'Error'); }
        });
    }

}

// Elimina una adjunto asociado a un contenido
function eliminarAdjunto(id, archivo) {

    var callback = function (data, textStatus) {
        if (data.status) {
            showToastify('success', data.message);
            setTimeout(function () { window.location.href = ""; }, 500);
        } else {
            showToastify('error', data.message);
        }
    };

    if (confirm('¿Estás seguro que deseas borrar el elemento seleccionado?') == true) { ajax(); }

    function ajax() {
        $.ajax({
            type: "POST",
            url: window.location.href + '../../delete-attachment',
            dataType: "JSON",
            data: { id: id, nombre: archivo },
            success: callback,
            error: function (x, t, e) { showToastify('error', 'Error'); }
        });
    }

}

// Elimina un registro al hacer clic en el icono de eliminar del listado
function eliminar_masivo() {

    var callback = function (data, textStatus) {
        if (data.status) {
            showToastify('success', data.message);
            buscar();
        } else {
            showToastify('error', data.message)
        }
    };

    var ids = $('.table tbody input:checkbox:checked').map(function () { return $(this).val(); }).get();
    if (ids.length == 0) { showToastify('error', 'Debe seleccionar al menos un elemento'); return false; }

    if (confirm('¿Estás seguro que deseas borrar los elementos seleccionados?') == true) { ajax(); }

    function ajax() {
        $.ajax({
            type: "POST",
            url: window.location.href + 'delete',
            dataType: "JSON",
            data: { id: ids },
            success: callback,
            error: function (x, t, e) { showToastify('error', 'Error'); }
        });
    }

}

// Exporta los listado en el formato indicado
function exportar(formato) {

    var ids = $('.table tbody input:checkbox:checked').map(function () { return $(this).val(); }).get();
    if (ids.length == 0) { showToastify('error', 'Debe seleccionar al menos un elemento'); return false; }

    $('#form-export #ids').val(ids);
    $('#form-export #formato').val(formato);
    $('#form-export').submit();
    $('#form-export #ids').val('');
    $('#form-export #formato').val('');

}

// Tooltips genéricos para cualquier elemento con atributo data-tooltip
function initTooltips() {

    var elements = document.querySelectorAll('[data-tooltip]');
    if (!elements.length) { return; }

    var tooltip = document.createElement('div');
    tooltip.className = 'hz-tooltip';
    document.body.appendChild(tooltip);

    var mostrar = function (element) {

        tooltip.textContent = element.getAttribute('data-tooltip');
        tooltip.classList.add('is-active');

        var rect = element.getBoundingClientRect();
        var tip = tooltip.getBoundingClientRect();

        var left = rect.left + (rect.width / 2) - (tip.width / 2);
        left = Math.max(8, Math.min(left, window.innerWidth - tip.width - 8));

        var top = rect.top - tip.height - 8;
        if (top < 8) { top = rect.bottom + 8; }

        tooltip.style.left = left + 'px';
        tooltip.style.top = top + 'px';
    };

    var ocultar = function () {
        tooltip.classList.remove('is-active');
    };

    elements.forEach(function (element) {
        element.addEventListener('mouseenter', function () { mostrar(element); });
        element.addEventListener('mouseleave', ocultar);
        element.addEventListener('focus', function () { mostrar(element); });
        element.addEventListener('blur', ocultar);
    });

    window.addEventListener('scroll', ocultar, true);
    window.addEventListener('resize', ocultar);
}
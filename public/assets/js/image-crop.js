/**
 * Recorte de imágenes sin dependencias externas.
 *
 * Uso:
 *   ImageCropper.open(file, function (croppedFile) { ... }, function () { ... });
 */
(function (window, document) {
    'use strict';

    var modal = null;
    var state = null;
    var MIN_SIZE = 20;

    function clamp(value, min, max) {
        return Math.max(min, Math.min(max, value));
    }

    function createModal() {

        if (modal) { return modal; }

        var wrapper = document.createElement('div');

        wrapper.innerHTML = `
            <div class="modal" id="image-crop-modal">
                <div class="modal-background" data-crop-cancel></div>
                <div class="modal-card" style="width: 92vw; max-width: 900px;">
                    <header class="modal-card-head">
                        <p class="modal-card-title">Recortar imagen</p>
                        <button type="button" class="delete" data-crop-cancel aria-label="Cerrar"></button>
                    </header>
                    <section class="modal-card-body">
                        <p class="is-size-7 mb-3">Arrastra el recuadro para seleccionar el área de recorte. Usa los tiradores de las esquinas y los bordes para ajustar el tamaño.</p>
                        <div class="has-text-centered">
                            <div id="image-crop-stage">
                                <img id="image-crop-image" alt="Imagen a recortar">
                                <div id="image-crop-box">
                                    <span class="image-crop-handle" data-handle="nw"></span>
                                    <span class="image-crop-handle" data-handle="n"></span>
                                    <span class="image-crop-handle" data-handle="ne"></span>
                                    <span class="image-crop-handle" data-handle="e"></span>
                                    <span class="image-crop-handle" data-handle="se"></span>
                                    <span class="image-crop-handle" data-handle="s"></span>
                                    <span class="image-crop-handle" data-handle="sw"></span>
                                    <span class="image-crop-handle" data-handle="w"></span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <footer class="modal-card-foot">
                        <div class="buttons">
                            <button type="button" class="button is-dark" data-crop-confirm>
                                <span class="icon"><i class="fa-solid fa-crop-simple"></i></span>
                                <span>Recortar</span>
                            </button>
                            <button type="button" class="button" data-crop-cancel>Cancelar</button>
                        </div>
                    </footer>
                </div>
            </div>
        `;

        modal = wrapper.firstElementChild;
        document.body.appendChild(modal);

        modal.addEventListener('click', function (e) {

            var target = e.target;

            if (target.closest && target.closest('[data-crop-cancel]')) {
                e.preventDefault();
                cancel();
                return;
            }

            if (target.closest && target.closest('[data-crop-confirm]')) {
                e.preventDefault();
                confirmCrop();
            }

        });

        modal.querySelector('#image-crop-box').addEventListener('pointerdown', onPointerDown);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('is-active')) { cancel(); }
        });

        return modal;

    }

    function open(file, onCrop, onCancel) {

        if (!file || !/^image\//.test(file.type)) {
            if (onCancel) { onCancel(); }
            return;
        }

        createModal();

        var current = {
            file: file,
            onCrop: onCrop,
            onCancel: onCancel,
            image: modal.querySelector('#image-crop-image'),
            stage: modal.querySelector('#image-crop-stage'),
            box: modal.querySelector('#image-crop-box'),
            drag: null
        };

        state = current;
        current.box.style.display = 'none';

        var reader = new FileReader();

        reader.onload = function (e) {

            if (state !== current) { return; }

            current.image.onload = function () {

                if (state !== current) { return; }

                current.image.onload = null;
                current.box.style.display = '';

                window.requestAnimationFrame(function () {

                    if (state !== current) { return; }

                    initBox();
                    modal.classList.add('is-active');

                });

            };

            current.image.onerror = function () {
                if (state !== current) { return; }
                current.image.onerror = null;
                closeModal();
                if (current.onCancel) { current.onCancel(); }
            };

            current.image.src = e.target.result;

        };

        reader.onerror = function () {
            if (state !== current) { return; }
            closeModal();
            if (current.onCancel) { current.onCancel(); }
        };

        reader.readAsDataURL(file);

    }

    function initBox() {

        if (!state) { return; }

        var width = state.image.clientWidth;
        var height = state.image.clientHeight;

        if (!width || !height) {
            window.setTimeout(initBox, 50);
            return;
        }

        var boxWidth = Math.min(width, Math.max(MIN_SIZE, Math.round(width * 0.8)));
        var boxHeight = Math.min(height, Math.max(MIN_SIZE, Math.round(height * 0.8)));

        state.box.style.left = Math.round((width - boxWidth) / 2) + 'px';
        state.box.style.top = Math.round((height - boxHeight) / 2) + 'px';
        state.box.style.width = boxWidth + 'px';
        state.box.style.height = boxHeight + 'px';

    }

    function onPointerDown(e) {

        if (!state) { return; }
        if (e.button !== undefined && e.button !== 0) { return; }

        var handle = (e.target.closest) ? e.target.closest('[data-handle]') : null;
        var box = state.box;

        state.drag = {
            mode: handle ? 'resize' : 'move',
            handle: handle ? handle.getAttribute('data-handle') : '',
            startX: e.clientX,
            startY: e.clientY,
            left: parseFloat(box.style.left) || 0,
            top: parseFloat(box.style.top) || 0,
            width: parseFloat(box.style.width) || 0,
            height: parseFloat(box.style.height) || 0
        };

        document.addEventListener('pointermove', onPointerMove);
        document.addEventListener('pointerup', onPointerUp);
        document.addEventListener('pointercancel', onPointerUp);

        e.preventDefault();
        e.stopPropagation();

    }

    function onPointerMove(e) {

        if (!state || !state.drag) { return; }

        e.preventDefault();

        var drag = state.drag;
        var maxWidth = state.image.clientWidth;
        var maxHeight = state.image.clientHeight;
        var dx = e.clientX - drag.startX;
        var dy = e.clientY - drag.startY;
        var left = drag.left;
        var top = drag.top;
        var width = drag.width;
        var height = drag.height;

        if (drag.mode === 'move') {

            left = clamp(drag.left + dx, 0, Math.max(0, maxWidth - width));
            top = clamp(drag.top + dy, 0, Math.max(0, maxHeight - height));

        } else {

            var right = drag.left + drag.width;
            var bottom = drag.top + drag.height;

            if (drag.handle.indexOf('w') !== -1) { left = clamp(drag.left + dx, 0, right - MIN_SIZE); }
            if (drag.handle.indexOf('e') !== -1) { right = clamp(drag.left + drag.width + dx, drag.left + MIN_SIZE, maxWidth); }
            if (drag.handle.indexOf('n') !== -1) { top = clamp(drag.top + dy, 0, bottom - MIN_SIZE); }
            if (drag.handle.indexOf('s') !== -1) { bottom = clamp(drag.top + drag.height + dy, drag.top + MIN_SIZE, maxHeight); }

            width = right - left;
            height = bottom - top;

        }

        state.box.style.left = left + 'px';
        state.box.style.top = top + 'px';
        state.box.style.width = width + 'px';
        state.box.style.height = height + 'px';

    }

    function onPointerUp() {

        if (state) { state.drag = null; }

        document.removeEventListener('pointermove', onPointerMove);
        document.removeEventListener('pointerup', onPointerUp);
        document.removeEventListener('pointercancel', onPointerUp);

    }

    function confirmCrop() {

        if (!state || !state.image.naturalWidth || !state.image.naturalHeight) { return; }

        var currentState = state;
        var sourceFile = state.file;
        var image = state.image;
        var displayWidth = image.clientWidth;
        var displayHeight = image.clientHeight;

        if (!displayWidth || !displayHeight) { return; }

        var left = parseFloat(state.box.style.left) || 0;
        var top = parseFloat(state.box.style.top) || 0;
        var width = parseFloat(state.box.style.width) || 0;
        var height = parseFloat(state.box.style.height) || 0;

        var scaleX = image.naturalWidth / displayWidth;
        var scaleY = image.naturalHeight / displayHeight;

        var sourceX = Math.max(0, Math.round(left * scaleX));
        var sourceY = Math.max(0, Math.round(top * scaleY));
        var sourceWidth = Math.max(1, Math.round(width * scaleX));
        var sourceHeight = Math.max(1, Math.round(height * scaleY));

        sourceWidth = Math.min(sourceWidth, image.naturalWidth - sourceX);
        sourceHeight = Math.min(sourceHeight, image.naturalHeight - sourceY);

        if (sourceWidth < 1 || sourceHeight < 1) { return; }

        var type = ['image/jpeg', 'image/png', 'image/webp'].indexOf(sourceFile.type) !== -1 ? sourceFile.type : 'image/png';
        var canvas = document.createElement('canvas');
        var context = canvas.getContext('2d');

        canvas.width = sourceWidth;
        canvas.height = sourceHeight;

        // Los JPEG no admiten transparencia: se rellena el fondo en blanco.
        if (type === 'image/jpeg') {
            context.fillStyle = '#ffffff';
            context.fillRect(0, 0, sourceWidth, sourceHeight);
        }

        context.drawImage(image, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, sourceWidth, sourceHeight);

        canvas.toBlob(function (blob) {

            // Si mientras se generaba el recorte se ha abierto otro, se descarta éste.
            if (state !== currentState) { return; }

            if (!blob) {
                cancel();
                return;
            }

            var extension = type === 'image/jpeg' ? 'jpg' : (type === 'image/webp' ? 'webp' : 'png');
            var baseName = sourceFile.name.replace(/\.[^.]+$/, '') || 'firma';
            var croppedFile = new File([blob], baseName + '.' + extension, { type: type, lastModified: Date.now() });
            var callback = currentState.onCrop;

            closeModal();

            if (callback) { callback(croppedFile); }

        }, type, 0.92);

    }

    function cancel() {

        if (!state) {
            closeModal();
            return;
        }

        var callback = state.onCancel;
        closeModal();

        if (callback) { callback(); }

    }

    function closeModal() {

        if (!modal) { return; }

        modal.classList.remove('is-active');

        if (state) {
            state.drag = null;
            state.onCrop = null;
            state.onCancel = null;
        }

        document.removeEventListener('pointermove', onPointerMove);
        document.removeEventListener('pointerup', onPointerUp);
        document.removeEventListener('pointercancel', onPointerUp);

    }

    window.ImageCropper = {
        open: open,
        close: closeModal
    };

})(window, document);

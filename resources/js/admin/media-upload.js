/*
 * Envio de imagens na administração: colar (Ctrl+V) e recortar antes de enviar.
 *
 * Usado em duas telas:
 * - Biblioteca de mídia (admin/media/index): envio por formulário comum.
 * - Cadastro de produto (janela "Biblioteca de mídia"): envio por AJAX, reaproveitando
 *   o botão de envio que já existe na janela.
 *
 * O recorte é feito no navegador, em canvas, sem biblioteca externa. O servidor
 * continua validando o arquivo (tipo, tamanho e dimensões); o recorte só reduz o
 * que é enviado.
 */

const MAX_UPLOAD_SIDE = 2000;
const PREVIEW_MAX_WIDTH = 640;
const PREVIEW_MAX_HEIGHT = 560;
const ASPECTS = { '3:4': 3 / 4, '1:1': 1, '4:3': 4 / 3 };

/**
 * Coloca um arquivo no campo de upload, como se o usuário tivesse escolhido.
 */
export function replaceInputFile(input, file) {
    const transfer = new DataTransfer();
    transfer.items.add(file);
    input.files = transfer.files;
}

/**
 * Painel de recorte. `onConfirm(file)` recebe o arquivo recortado, ou o original
 * quando a opção "Imagem inteira" está selecionada. `onCancel()` é chamado só
 * quando o usuário cancela pelo botão.
 */
export function createCropper(panel, { onConfirm, onCancel } = {}) {
    const canvas = panel.querySelector('[data-crop-canvas]');
    const ctx = canvas.getContext('2d');
    const aspectSelect = panel.querySelector('[data-crop-aspect]');
    const sizeRange = panel.querySelector('[data-crop-size]');
    const info = panel.querySelector('[data-crop-info]');
    const confirmButton = panel.querySelector('[data-crop-confirm]');
    const cancelButton = panel.querySelector('[data-crop-cancel]');

    // `rect` fica em pixels da imagem original; `scale` converte para o canvas.
    const state = { image: null, file: null, objectUrl: null, scale: 1, rect: null, drag: null };

    const aspect = () => (aspectSelect.value === 'original' ? null : ASPECTS[aspectSelect.value]);

    const showMessage = (text) => {
        info.textContent = text;
    };

    const revokeUrl = () => {
        if (state.objectUrl) {
            URL.revokeObjectURL(state.objectUrl);
            state.objectUrl = null;
        }
    };

    const close = () => {
        panel.hidden = true;
        state.image = null;
        state.file = null;
        state.rect = null;
        state.drag = null;
        revokeUrl();
    };

    // Maior retângulo com a proporção pedida que cabe na imagem inteira.
    const maxRect = (ratio) => {
        const { naturalWidth: W, naturalHeight: H } = state.image;

        if (!ratio) {
            return { x: 0, y: 0, w: W, h: H };
        }

        if (W / H > ratio) {
            return { x: 0, y: 0, w: H * ratio, h: H };
        }

        return { x: 0, y: 0, w: W, h: W / ratio };
    };

    // Retângulo com a proporção e o tamanho do controle, centrado no ponto dado
    // e sempre dentro da imagem.
    const fitRect = (centerX, centerY) => {
        const { naturalWidth: W, naturalHeight: H } = state.image;
        const max = maxRect(aspect());
        const factor = Number(sizeRange.value) / 100;
        const w = max.w * factor;
        const h = max.h * factor;
        const x = Math.min(Math.max(centerX - w / 2, 0), W - w);
        const y = Math.min(Math.max(centerY - h / 2, 0), H - h);

        return { x, y, w, h };
    };

    const clampRect = (rect) => {
        const { naturalWidth: W, naturalHeight: H } = state.image;

        return {
            ...rect,
            x: Math.min(Math.max(rect.x, 0), W - rect.w),
            y: Math.min(Math.max(rect.y, 0), H - rect.h),
        };
    };

    const updateButtonLabel = () => {
        confirmButton.textContent = aspect() ? 'Recortar e enviar' : 'Enviar imagem inteira';
    };

    const draw = () => {
        if (!state.image) {
            return;
        }

        const { rect, scale } = state;
        const width = canvas.width;
        const height = canvas.height;

        ctx.clearRect(0, 0, width, height);
        ctx.drawImage(state.image, 0, 0, width, height);

        if (!aspect()) {
            return;
        }

        const rx = rect.x * scale;
        const ry = rect.y * scale;
        const rw = rect.w * scale;
        const rh = rect.h * scale;

        ctx.fillStyle = 'rgba(0, 0, 0, 0.55)';
        ctx.fillRect(0, 0, width, height);
        // Redesenha só a área recortada, sem o escurecimento.
        ctx.drawImage(state.image, rect.x, rect.y, rect.w, rect.h, rx, ry, rw, rh);
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#ffffff';
        ctx.strokeRect(rx, ry, rw, rh);
    };

    const layout = () => {
        const { naturalWidth: W, naturalHeight: H } = state.image;
        state.scale = Math.min(PREVIEW_MAX_WIDTH / W, PREVIEW_MAX_HEIGHT / H, 1);
        canvas.width = Math.round(W * state.scale);
        canvas.height = Math.round(H * state.scale);
    };

    const resetRect = () => {
        const { naturalWidth: W, naturalHeight: H } = state.image;
        state.rect = aspect() ? fitRect(W / 2, H / 2) : { x: 0, y: 0, w: W, h: H };
    };

    const openFile = (file) => {
        revokeUrl();
        state.file = file;
        state.objectUrl = URL.createObjectURL(file);

        const img = new Image();
        img.onload = () => {
            state.image = img;
            panel.hidden = false;
            layout();
            resetRect();
            updateButtonLabel();
            showMessage(`${img.naturalWidth} × ${img.naturalHeight} px · ${(file.size / 1024 / 1024).toFixed(2)} MB`);
            draw();
            panel.focus();
        };
        img.onerror = () => {
            close();
            showMessage('Não foi possível ler esta imagem.');
        };
        img.src = state.objectUrl;
    };

    // Coordenadas do ponteiro convertidas para pixels da imagem original.
    const pointerToImage = (event) => {
        const bounds = canvas.getBoundingClientRect();
        const x = ((event.clientX - bounds.left) * canvas.width) / bounds.width;
        const y = ((event.clientY - bounds.top) * canvas.height) / bounds.height;

        return { x: x / state.scale, y: y / state.scale };
    };

    const insideRect = (point) => {
        const { rect } = state;

        return point.x >= rect.x && point.x <= rect.x + rect.w && point.y >= rect.y && point.y <= rect.y + rect.h;
    };

    canvas.addEventListener('pointerdown', (event) => {
        if (!state.image || !aspect()) {
            return;
        }

        const point = pointerToImage(event);

        if (!insideRect(point)) {
            return;
        }

        state.drag = { dx: point.x - state.rect.x, dy: point.y - state.rect.y };
        canvas.setPointerCapture(event.pointerId);
    });

    canvas.addEventListener('pointermove', (event) => {
        if (!state.drag) {
            return;
        }

        const point = pointerToImage(event);
        state.rect = clampRect({
            ...state.rect,
            x: point.x - state.drag.dx,
            y: point.y - state.drag.dy,
        });
        draw();
    });

    const endDrag = () => {
        state.drag = null;
    };

    canvas.addEventListener('pointerup', endDrag);
    canvas.addEventListener('pointercancel', endDrag);

    aspectSelect.addEventListener('change', () => {
        if (!state.image) {
            return;
        }

        resetRect();
        updateButtonLabel();
        draw();
    });

    sizeRange.addEventListener('input', () => {
        if (!state.image || !aspect()) {
            return;
        }

        const { rect } = state;
        state.rect = fitRect(rect.x + rect.w / 2, rect.y + rect.h / 2);
        draw();
    });

    const exportCrop = (rect) => {
        const factor = Math.min(1, MAX_UPLOAD_SIDE / Math.max(rect.w, rect.h));
        const out = document.createElement('canvas');
        out.width = Math.max(1, Math.round(rect.w * factor));
        out.height = Math.max(1, Math.round(rect.h * factor));

        const outCtx = out.getContext('2d');
        outCtx.imageSmoothingQuality = 'high';
        outCtx.drawImage(state.image, rect.x, rect.y, rect.w, rect.h, 0, 0, out.width, out.height);

        const isPng = state.file.type === 'image/png';
        const type = isPng ? 'image/png' : 'image/jpeg';

        return new Promise((resolve) => out.toBlob(resolve, type, 0.92)).then((blob) => {
            if (!blob) {
                return null;
            }

            const base = state.file.name.replace(/\.[^.]+$/, '') || 'imagem';

            return new File([blob], `${base}-recorte.${isPng ? 'png' : 'jpg'}`, { type });
        });
    };

    confirmButton.addEventListener('click', async () => {
        if (!state.image) {
            return;
        }

        // Imagem inteira: entrega o arquivo original, sem recorte.
        if (!aspect()) {
            onConfirm?.(state.file);
            return;
        }

        confirmButton.disabled = true;
        cancelButton.disabled = true;
        showMessage('Preparando o recorte…');

        try {
            const file = await exportCrop(state.rect);

            if (!file) {
                showMessage('Não foi possível gerar o recorte. Tente outra imagem ou envie a imagem inteira.');
                return;
            }

            onConfirm?.(file);
        } finally {
            confirmButton.disabled = false;
            cancelButton.disabled = false;
        }
    });

    cancelButton.addEventListener('click', () => {
        close();
        onCancel?.();
    });

    return {
        openFile,
        close,
        isOpen: () => !panel.hidden,
    };
}

/**
 * Chama `onImage(file)` quando o usuário cola uma imagem da área de transferência.
 * Colar texto em campos de formulário continua funcionando normalmente.
 */
export function enablePasteImages(onImage) {
    document.addEventListener('paste', (event) => {
        const target = event.target;

        if (target instanceof HTMLElement && (target.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName))) {
            return;
        }

        const item = Array.from(event.clipboardData?.items ?? []).find(
            (candidate) => candidate.kind === 'file' && candidate.type.startsWith('image/'),
        );
        const file = item?.getAsFile();

        if (!file) {
            return;
        }

        event.preventDefault();
        onImage(file);
    });
}

/**
 * Página da biblioteca de mídia: o formulário de envio passa pelo recorte.
 */
export function initMediaUpload(doc = document) {
    const form = doc.querySelector('[data-media-upload]');
    const panel = doc.querySelector('[data-crop-panel]');

    if (!form || !panel) {
        return;
    }

    const input = form.querySelector('input[type="file"]');
    const cropper = createCropper(panel, {
        onConfirm: (file) => {
            replaceInputFile(input, file);
            form.requestSubmit();
        },
        onCancel: () => {
            input.value = '';
        },
    });

    input.addEventListener('change', () => {
        const file = input.files?.[0];

        if (file) {
            cropper.openFile(file);
        } else {
            cropper.close();
        }
    });

    enablePasteImages((file) => {
        replaceInputFile(input, file);
        cropper.openFile(file);
    });
}

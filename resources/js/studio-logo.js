export function initStudioLogo() {
  const fileInput = document.getElementById('studio-logo-file');
  if (!fileInput) return;

  const dialog = document.getElementById('studio-logo-dialog');
  const form = document.getElementById('studio-logo-form');
  const canvas = document.getElementById('studio-logo-canvas');
  const zoom = document.getElementById('studio-logo-zoom');
  const save = document.getElementById('studio-logo-save');
  const fileError = document.getElementById('studio-logo-file-error');
  const cropError = document.getElementById('studio-logo-crop-error');
  const context = canvas.getContext('2d');
  const size = canvas.width;

  let image;
  let croppedLogo;
  let drag;
  let offsetX = 0;
  let offsetY = 0;

  function showError(element, message = '') {
    element.textContent = message;
    element.hidden = !message;
  }

  function drawCrop() {
    const scale = (size / Math.min(image.naturalWidth, image.naturalHeight)) * Number(zoom.value);
    const width = image.naturalWidth * scale;
    const height = image.naturalHeight * scale;
    const left = (size - width) / 2;
    const top = (size - height) / 2;
    const horizontalLimit = Math.abs(left);
    const verticalLimit = Math.abs(top);
    offsetX = Math.max(-horizontalLimit, Math.min(horizontalLimit, offsetX));
    offsetY = Math.max(-verticalLimit, Math.min(verticalLimit, offsetY));

    context.clearRect(0, 0, size, size);
    context.drawImage(image, left + offsetX, top + offsetY, width, height);
  }

  function resetCrop() {
    zoom.value = '1';
    offsetX = 0;
    offsetY = 0;
    drawCrop();
  }

  fileInput.addEventListener('change', async () => {
    const file = fileInput.files[0];
    fileInput.value = '';
    if (!file) return;

    showError(fileError);
    if (!/\.(png|jpe?g|webp)$/i.test(file.name) && !['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
      showError(fileError, 'Pilih gambar dalam format PNG, JPG, atau WebP.');
      return;
    }

    if (file.size > 8 * 1024 * 1024) {
      showError(fileError, 'Ukuran gambar tidak boleh melebihi 8 MB.');
      return;
    }

    if (!context) {
      showError(fileError, 'Browser ini tidak dapat membuka pemotong logo.');
      return;
    }

    fileInput.disabled = true;
    const source = URL.createObjectURL(file);
    try {
      const selectedImage = new Image();
      selectedImage.src = source;
      await selectedImage.decode();

      if (selectedImage.naturalWidth * selectedImage.naturalHeight > 24_000_000) {
        showError(fileError, 'Pilih gambar dengan resolusi maksimal 24 megapiksel.');
        return;
      }

      image = selectedImage;
      const fitScale =
        Math.min(image.naturalWidth, image.naturalHeight) / Math.max(image.naturalWidth, image.naturalHeight);
      zoom.min = String(Math.max(0.01, Math.min(0.5, Math.floor(fitScale * 100) / 100)));
      resetCrop();
      dialog.showModal();
    } catch {
      showError(fileError, 'Gambar tidak dapat dibaca. Pilih file lain.');
    } finally {
      URL.revokeObjectURL(source);
      fileInput.disabled = false;
    }
  });

  canvas.addEventListener('pointerdown', (event) => {
    if (!event.isPrimary || event.button !== 0) return;

    const { width } = canvas.getBoundingClientRect();
    drag = { x: event.clientX, y: event.clientY, offsetX, offsetY, scale: size / width };
    canvas.setPointerCapture(event.pointerId);
  });

  canvas.addEventListener('pointermove', (event) => {
    if (!drag || !canvas.hasPointerCapture(event.pointerId)) return;

    offsetX = drag.offsetX + (event.clientX - drag.x) * drag.scale;
    offsetY = drag.offsetY + (event.clientY - drag.y) * drag.scale;
    drawCrop();
  });

  canvas.addEventListener('lostpointercapture', () => {
    drag = null;
  });

  const cropDirections = {
    ArrowLeft: [-1, 0],
    ArrowRight: [1, 0],
    ArrowUp: [0, -1],
    ArrowDown: [0, 1],
  };

  canvas.addEventListener('keydown', (event) => {
    const direction = cropDirections[event.key];
    if (!direction) return;

    event.preventDefault();
    const step = event.shiftKey ? 12 : 3;
    offsetX += direction[0] * step;
    offsetY += direction[1] * step;
    drawCrop();
  });

  zoom.addEventListener('input', drawCrop);
  document.getElementById('studio-logo-reset').addEventListener('click', resetCrop);
  document.getElementById('studio-logo-cancel').addEventListener('click', () => dialog.close());

  dialog.addEventListener('close', () => {
    image = null;
    croppedLogo = null;
    save.disabled = false;
    showError(cropError);
    fileInput.focus({ preventScroll: true });
  });

  form.addEventListener('formdata', (event) => {
    if (croppedLogo) {
      event.formData.set('logo', croppedLogo, 'studio-logo.png');
    }
  });

  form.addEventListener('submit', (event) => {
    if (croppedLogo) return;

    event.preventDefault();
    if (!image || save.disabled) return;

    save.disabled = true;
    showError(cropError);
    const sourceImage = image;
    canvas.toBlob((blob) => {
      if (!dialog.open || image !== sourceImage) return;

      if (!blob) {
        showError(cropError, 'Hasil potongan tidak dapat dibuat. Coba lagi.');
        save.disabled = false;
        return;
      }

      croppedLogo = blob;
      form.requestSubmit();
    }, 'image/png');
  });
}

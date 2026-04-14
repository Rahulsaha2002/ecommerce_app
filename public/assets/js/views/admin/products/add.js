function previewImage(e) {
  const file = e.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = (ev) => {
    document.getElementById('previewImg').src = ev.target.result;
    document.getElementById('imagePreview').style.display = 'block';
  };
  reader.readAsDataURL(file);
}

function removeImage() {
  document.getElementById('imageInput').value = '';
  document.getElementById('previewImg').src = '';
  document.getElementById('imagePreview').style.display = 'none';
}

function previewGallery(e) {
  const wrap = document.getElementById('galleryPreview');
  wrap.innerHTML = '';

  const files = Array.from(e.target.files || []);
  if (!files.length) {
    wrap.style.display = 'none';
    return;
  }

  files.forEach((file) => {
    const reader = new FileReader();
    reader.onload = (ev) => {
      const img = document.createElement('img');
      img.src = ev.target.result;
      wrap.appendChild(img);
    };
    reader.readAsDataURL(file);
  });

  wrap.style.display = 'grid';
}

['uploadZone', 'galleryZone'].forEach((id) => {
  const zone = document.getElementById(id);
  if (!zone) return;

  zone.addEventListener('dragover', (e) => {
    e.preventDefault();
    zone.classList.add('dragover');
  });
  zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
  zone.addEventListener('drop', (e) => {
    e.preventDefault();
    zone.classList.remove('dragover');
  });
});

const nameInput = document.querySelector('input[name="name"]');
const slugInput = document.getElementById('slugInput');
if (nameInput && slugInput) {
  nameInput.addEventListener('input', () => {
    if (!slugInput.dataset.edited) {
      slugInput.value = nameInput.value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-');
    }
  });

  slugInput.addEventListener('input', () => {
    slugInput.dataset.edited = '1';
  });
}

function updateStatusDot() {
  const sel = document.getElementById('statusSelect');
  const dot = document.getElementById('statusDot');
  const text = document.getElementById('statusText');

  if (!sel || !dot || !text) return;

  if (sel.value === 'active') {
    dot.className = 'status-dot';
    text.textContent = 'Product is live and visible';
  } else {
    dot.className = 'status-dot draft';
    text.textContent = 'Saved as draft - not visible';
  }
}

updateStatusDot();

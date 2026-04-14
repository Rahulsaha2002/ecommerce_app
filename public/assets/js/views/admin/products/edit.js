function updateCharCount() {
  const input = document.getElementById('nameInput');
  const count = document.getElementById('charCount');
  if (input && count) {
    count.textContent = input.value.length;
  }
}

function previewImg(e) {
  const file = e.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = (ev) => {
    document.getElementById('previewImg').src = ev.target.result;
    document.getElementById('imgPreview').style.display = 'block';
  };
  reader.readAsDataURL(file);
}

function removeImg() {
  document.getElementById('imgInput').value = '';
  document.getElementById('previewImg').src = '';
  document.getElementById('imgPreview').style.display = 'none';
}

function previewGallery(e) {
  const wrap = document.getElementById('galleryGrid');
  const files = Array.from(e.target.files || []);

  files.forEach((file) => {
    const reader = new FileReader();
    reader.onload = (ev) => {
      const img = document.createElement('img');
      img.src = ev.target.result;
      img.alt = 'Gallery preview';
      wrap.appendChild(img);
    };
    reader.readAsDataURL(file);
  });
}

['uploadZone', 'galleryZone'].forEach((id) => {
  const zone = document.getElementById(id);
  if (!zone) return;

  zone.addEventListener('dragover', (e) => {
    e.preventDefault();
    zone.classList.add('over');
  });
  zone.addEventListener('dragleave', () => zone.classList.remove('over'));
  zone.addEventListener('drop', (e) => {
    e.preventDefault();
    zone.classList.remove('over');
  });
});

updateCharCount();

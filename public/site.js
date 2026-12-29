const toggle = document.querySelector('.toggle');
toggle.addEventListener('click', () => {
  const active = document.querySelector('.nav').classList.toggle('expanded');
  toggle.setAttribute('aria-expanded', String(active));
});
document.addEventListener('click', event => {
  document.querySelectorAll('.dropdown[open]').forEach(el => {
    if (!el.contains(event.target)) el.open = false;
  });
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') document.querySelectorAll('.dropdown[open]').forEach(el => el.open = false);
});
const upload = document.getElementById('upload');
if (upload) {
  const preview = document.getElementById('preview');
  const old = preview.getAttribute('src');
  upload.addEventListener('change', () => {
    if (preview.src.startsWith('blob:')) URL.revokeObjectURL(preview.src);
    const file = upload.files[0];
    upload.setCustomValidity(file && file.size > 4194304 ? 'Choose a file under 4 MB.' : '');
    preview.hidden = !file && !old;
    if (!preview.hidden) preview.src = file ? URL.createObjectURL(file) : old;
  });
}
document.querySelectorAll('.inline').forEach(form => {
  form.addEventListener('submit', event => {
    const key = form.elements.namedItem('action').value;
    if (['delete','withdraw','complete','remove'].includes(key) &&
      !confirm(form.querySelector('button').textContent.trim() + '?')) event.preventDefault();
  });
});

// Simple lightbox for Moodboard tiles
function ensureLightboxRoot() {
  let lb = document.querySelector('#lightbox');
  if (!lb) {
    lb = document.createElement('div');
    lb.id = 'lightbox';
    lb.className = 'lightbox';
    lb.innerHTML = `
      <button class="lightbox__close" aria-label="Close">×</button>
      <img alt="">
    `;
    document.body.appendChild(lb);

    // Close on backdrop or button
    lb.addEventListener('click', (e) => {
      if (e.target === lb || e.target.classList.contains('lightbox__close')) closeLightbox();
    });
    // Close on ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeLightbox();
    });
  }
  return lb;
}

function openLightbox(src, alt = '') {
  const lb = ensureLightboxRoot();
  const img = lb.querySelector('img');
  img.src = src;
  img.alt = alt;
  lb.classList.add('is-open');
  document.body.style.overflow = 'hidden';
}

function closeLightbox() {
  const lb = document.querySelector('#lightbox');
  if (lb) lb.classList.remove('is-open');
  document.body.style.overflow = '';
}

// Delegate clicks from any moodboard image/link
document.addEventListener('click', (e) => {
  const link = e.target.closest('.mood__frame');
  if (!link) return;
  // Only act on Moodboard pages
  if (!document.querySelector('.mood')) return;

  e.preventDefault();
  const img = link.querySelector('img');
  const full = link.getAttribute('href') || img?.currentSrc || img?.src;
  const alt  = img?.alt || '';
  if (full) openLightbox(full, alt);
});

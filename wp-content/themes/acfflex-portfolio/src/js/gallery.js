document.addEventListener('DOMContentLoaded', () => {
  const wrap = document.querySelector('.module-gallery');
  if (!wrap) return;
  const track = wrap.querySelector('.gallery-track');
  const prev  = wrap.querySelector('.gallery-prev');
  const next  = wrap.querySelector('.gallery-next');
  const card  = track.querySelector('figure');
  const step  = (card ? card.offsetWidth : 400) + 16; // width + gap

  prev.addEventListener('click', () => track.scrollBy({ left: -step, behavior: 'smooth' }));
  next.addEventListener('click', () => track.scrollBy({ left:  step, behavior: 'smooth' }));
});

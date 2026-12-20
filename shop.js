(() => {
  const track = document.querySelector('.mb26 #shop-track');
  if (!track) return;
  const slides = track.children;
  if (slides.length < 2) return;
  track.tabIndex = 0;
  track.setAttribute('role', 'group');
  track.setAttribute('aria-label', 'Shop photos');
  const row = track.parentElement;
  if (!row.querySelector('button')) {
    for (const previous of [true, false]) {
      const button = document.createElement('button');
      button.type = 'button';
      button.setAttribute('aria-controls', track.id);
      button.setAttribute('aria-label', previous ? 'Previous shop photo' : 'Next shop photo');
      if (previous) row.prepend(button);
      else row.append(button);
    }
  }
  function updateControls() {
    row.querySelectorAll('button').forEach(button => {
      button.hidden = track.scrollWidth <= track.clientWidth + 1;
    });
  }
  updateControls();
  window.addEventListener('resize', updateControls);
  function move(direction) {
    const step = slides[1].offsetLeft - slides[0].offsetLeft;
    const end = track.scrollWidth - track.clientWidth;
    const target = track.scrollLeft + step * direction;
    track.scrollTo({
      left: target < -2 ? end : target > end + 2 ? 0 : target,
      behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'
    });
  }
  track.parentElement.querySelectorAll('button').forEach((button, index) => {

    button.addEventListener('click', () => move(index ? 1 : -1));
  });
  track.addEventListener('keydown', event => {
    if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
    event.preventDefault();
    move(event.key === 'ArrowRight' ? 1 : -1);
  });
})();

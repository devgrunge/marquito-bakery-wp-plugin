(() => {
  const track = document.querySelector('.mb26 #shop-track');
  if (!track) return;
  const slides = track.children;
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
    button.hidden = false;
    button.addEventListener('click', () => move(index ? 1 : -1));
  });
  track.addEventListener('keydown', event => {
    if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
    event.preventDefault();
    move(event.key === 'ArrowRight' ? 1 : -1);
  });
})();

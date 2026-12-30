const $ = s => document.querySelectorAll(s);
document.getElementById('year').textContent = new Date().getFullYear();
if (window.MY_NAME) $('[data-name]').forEach(e => e.textContent = MY_NAME);
$('[data-link]').forEach(a => {
  const url = (window.LINKS || {})[a.dataset.link] || '';
  if (!url.startsWith('https://')) return a.hidden = true;
  a.href = url; a.target = '_blank'; a.rel = 'noopener noreferrer';
});
if ((window.WORKS || []).length) {
  $('#works,[data-worklink]').forEach(e => e.hidden = false);
  WORKS.forEach(w => {
    const card = document.createElement('article'), img = new Image(), box = document.createElement('div'),
          h = document.createElement('h3'), p = document.createElement('p');
    card.className = 'work'; img.src = w.image; img.alt = w.title; img.loading = 'lazy';
    h.textContent = w.title; p.textContent = w.text;
    box.append(h, p);
    if ((w.video || '').startsWith('https://')) {
      const v = document.createElement('a');
      v.className = 'btn'; v.href = w.video; v.target = '_blank'; v.rel = 'noopener noreferrer'; v.textContent = 'شاهد المعاينة';
      box.append(v);
    } card.append(img, box); document.getElementById('list').append(card);
  });
}

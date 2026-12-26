document.querySelectorAll('main table').forEach(function (table) {
  const rows = Array.from(table.rows).slice(1);

  const search = document.createElement('input');
  search.type = 'search';
  search.placeholder = 'Quick search...';
  search.setAttribute('aria-label', 'Quick search');
  table.before(search);
  search.addEventListener('input', function () {
    const text = search.value.toLowerCase();
    rows.forEach(r => r.hidden = !r.textContent.toLowerCase().includes(text));
  });

  Array.from(table.rows[0].cells).forEach(function (th, i) {
    let up = true;
    th.style.cursor = 'pointer';
    th.title = 'Click to sort';
    th.addEventListener('click', function () {
      rows.sort((a, b) => a.cells[i].textContent.localeCompare(
        b.cells[i].textContent, undefined, { numeric: true }) * (up ? 1 : -1));
      rows.forEach(r => r.parentNode.appendChild(r));
      up = !up;
    });
  });
});

const bar = document.querySelector('.topbar');
if (bar) {
  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'btn';
  btn.textContent = 'Dark / Light';
  bar.appendChild(btn);
  try { if (localStorage.getItem('dark') === '1') document.body.classList.add('dark'); } catch (e) {}
  btn.addEventListener('click', function () {
    const on = document.body.classList.toggle('dark');
    try { localStorage.setItem('dark', on ? '1' : '0'); } catch (e) {}
  });
}
const sideNav = document.querySelector('.shell nav');
if (sideNav) {
  try {
    sideNav.scrollTop = Number(sessionStorage.getItem('navScroll')) || 0;
  } catch (e) {}

  sideNav.addEventListener('click', function () {
    try {
      sessionStorage.setItem('navScroll', sideNav.scrollTop);
    } catch (e) {}
  });
}
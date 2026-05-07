(function () {
  const SELECT_NAME = 'type_val';
  const select = document.querySelector(`select[name="${SELECT_NAME}"]`);
  if (!select) return;

  const candidates = Array.from(document.querySelectorAll('[name]'))
    .filter(el => el !== select);

  function apply() {
    const v = select.value;
    candidates.forEach(el => {
      const name = el.getAttribute('name') || '';
      const wrap = el.closest('p') || el;
      wrap.style.display = name.includes(v) ? '' : 'none';
    });
  }

  select.addEventListener('change', apply);
  apply();
})();

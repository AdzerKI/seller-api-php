document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element) || !event.target.closest('[data-opotopo-add-place]')) return;
  const places = event.target.closest('[data-opotopo-dispatch]').querySelector('[data-opotopo-places]');
  const template = places.querySelector('template');
  const index = places.querySelectorAll('[data-opotopo-place]').length;
  template.insertAdjacentHTML(
    'beforebegin',
    template.innerHTML.replaceAll('__index__', String(index)).replaceAll('__number__', String(index + 1)),
  );
});

document.addEventListener('change', (event) => {
  const form = event.target instanceof Element && event.target.closest('[data-opotopo-dispatch]');
  const courier = form && form.querySelector('[data-opotopo-courier]');
  if (!courier) return;
  courier.hidden = form.querySelector('[data-opotopo-drop-off]').value !== '';
  const date = courier.querySelector('[data-opotopo-courier-date]').value;
  courier.querySelectorAll('[data-opotopo-courier-day]').forEach((day) => {
    day.hidden = day.dataset.opotopoCourierDay !== date;
    const [from, to] = day.querySelectorAll('select');
    [...to.options].forEach((option, index) => {
      option.disabled = index < from.selectedIndex;
    });
    to.selectedIndex = Math.max(from.selectedIndex, to.selectedIndex);
  });
});

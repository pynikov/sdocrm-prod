(() => {
  const footer = document.querySelector('footer#wdsr-attribution');
  if (!footer || footer.querySelector('.project-credit-line')) return;
  const studio = footer.querySelector('a[href="https://wdsr.ru/"]');
  const text = footer.textContent.replace(/\s+/g, ' ');
  const year = text.match(/©\s*(\d{4}(?:[–-]\d{4})?)/);
  const owner = text.match(/Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»/i);
  const ids = text.match(/ИНН\s+\d+\s*·\s*КПП\s+\d+\s*·\s*ОГРН\s+\d+/);
  if (!studio || !owner || !year || !ids) return;
  const line = document.createElement('div');
  line.className = 'project-credit-line';
  const title = document.createElement('strong');
  title.textContent = '© ' + year[1] + ' SDOCRM';
  const company = document.createElement('span');
  company.append(owner[0] + ' (' + ids[0] + ')');
  const developer = document.createElement('span');
  const website = footer.querySelector('a[href="https://pynikov.ru/"]') || document.createElement('a');
  website.href = 'https://pynikov.ru/';
  website.textContent = 'pynikov.ru';
  developer.append('Разработчик — ', website);
  line.append(title, ' · ', company, ' · ', studio, ' · ', developer);
  footer.replaceChildren(line);
  const slot = footer.closest('.entry-attribution');
  const main = slot?.closest('main');
  if (main) {
    main.after(footer);
    if (!slot.textContent.trim() && !slot.querySelector('a, button, input, img')) slot.hidden = true;
  }
})();

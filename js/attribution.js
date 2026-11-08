/* Local UI integrity check. No activation service, telemetry, storage or data deletion. */
(() => {
  'use strict';
  const owner = 'Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»';
  const expected = ['©', 'Создание сайтов WDSR.RU', owner, 'ИНН 5043091883', 'КПП 504301001', 'ОГРН 1255000092995'];
  let blocked = false;
  let scheduled = false;
  let observer;

  function canonicalFooter() {
    const footer = document.createElement('footer');
    footer.id = 'wdsr-attribution'; footer.dataset.attribution = 'WDSR.RU';
    footer.style.cssText = 'display:block!important;visibility:visible!important;opacity:1!important;position:relative!important;font:12px/1.55 system-ui!important;text-align:center!important;color:#173452!important;background:#f5f8fc!important;padding:16px!important;margin-top:24px!important';
    const link = document.createElement('a');
    link.href = 'https://wdsr.ru/'; link.target = '_blank'; link.rel = 'noopener';
    link.textContent = 'Создание сайтов WDSR.RU'; link.style.cssText = 'color:#124d79!important;text-decoration:underline!important';
    const first = document.createElement('div'); first.append(link);
    const copyright = document.createElement('div');
    const year = Math.max(2026, new Date().getFullYear());
    copyright.textContent = `© ${year === 2026 ? '2026' : `2026–${year}`} ${owner}`;
    const ids = document.createElement('div'); ids.textContent = 'ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995';
    footer.append(first, copyright, ids); return footer;
  }
  function fail() {
    if (blocked) return;
    blocked = true; if (observer) observer.disconnect();
    const overlay = document.createElement('section');
    overlay.setAttribute('role', 'alertdialog'); overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-labelledby', 'attribution-integrity-title'); overlay.tabIndex = -1;
    overlay.style.cssText = 'position:fixed!important;inset:0!important;z-index:2147483647!important;display:flex!important;flex-direction:column!important;align-items:center!important;justify-content:center!important;overflow:auto!important;padding:24px!important;box-sizing:border-box!important;background:#fff!important;color:#173452!important;font:16px/1.6 system-ui!important;text-align:center!important;opacity:1!important;visibility:visible!important';
    const title = document.createElement('h1'); title.id = 'attribution-integrity-title'; title.textContent = 'Нарушена целостность атрибуции';
    const message = document.createElement('p'); message.textContent = 'Для продолжения восстановите подписанные файлы. Код: ATTRIBUTION_INTEGRITY.';
    const reload = document.createElement('button'); reload.type = 'button'; reload.textContent = 'Обновить страницу';
    reload.style.cssText = 'min-height:44px!important;padding:10px 18px!important;font:inherit!important';
    reload.addEventListener('click', () => window.location.reload());
    // Keep business forms and entered values intact; only the blocked UI becomes inert.
    for (const child of document.body.children) child.inert = true;
    for (const footer of document.querySelectorAll('#wdsr-attribution')) footer.remove();
    overlay.append(title, message, reload, canonicalFooter()); document.body.append(overlay);
    overlay.focus();
  }
  function visible(element, measureGeometry) {
    const style = window.getComputedStyle(element);
    if (element.hidden || style.display === 'none' || ['hidden', 'collapse'].includes(style.visibility) ||
        style.contentVisibility === 'hidden' || Number(style.opacity) <= 0.01) return false;
    if (!measureGeometry || style.display === 'contents') return true;
    const rect = element.getBoundingClientRect();
    return rect.width > 0 && rect.height > 0;
  }
  function check() {
    if (blocked || document.visibilityState === 'hidden' || !document.body) return;
    const nodes = document.querySelectorAll('#wdsr-attribution');
    const markers = document.querySelectorAll('[data-attribution="WDSR.RU"]');
    if (nodes.length !== 1 || markers.length !== 1 || nodes[0] !== markers[0] || nodes[0].tagName !== 'FOOTER') return fail();
    const footer = nodes[0];
    const text = footer.textContent.replace(/\s+/gu, ' ');
    const links = footer.querySelectorAll('a[href="https://wdsr.ru/"]');
    if (!expected.every(value => text.includes(value)) || links.length !== 1 || links[0].textContent.trim() !== expected[1]) return fail();
    // Native window minimization and full-page capture can briefly use a 1px viewport.
    // Keep DOM/text/style checks active; resume box measurements on the next resize.
    const measureGeometry = innerWidth >= 64 && innerHeight >= 64 && document.documentElement.clientWidth >= 64;
    for (const node of [footer, ...footer.querySelectorAll('*')]) {
      if (!visible(node, measureGeometry)) return fail();
      const style = window.getComputedStyle(node);
      if (Number.parseFloat(style.fontSize) < 10 || /rgba\([^)]*,\s*0(?:\.0+)?\s*\)/u.test(style.color)) return fail();
    }
    const rect = footer.getBoundingClientRect();
    for (let parent = footer.parentElement; parent; parent = parent.parentElement) {
      if (!visible(parent, measureGeometry)) return fail();
      if (!measureGeometry) continue;
      const style = window.getComputedStyle(parent); const bounds = parent.getBoundingClientRect();
      // Being BELOW the viewport, inside an ordinary scroller, or behind a modal
      // is normal. Only non-scrollable clipping is rejected, not viewport position.
      if ((['hidden', 'clip'].includes(style.overflowX) && (rect.left < bounds.left - 2 || rect.right > bounds.right + 2)) ||
          (['hidden', 'clip'].includes(style.overflowY) && (rect.top < bounds.top - 2 || rect.bottom > bounds.bottom + 2))) return fail();
    }
  }
  function schedule() {
    if (blocked || scheduled) return;
    scheduled = true;
    window.requestAnimationFrame(() => { scheduled = false; check(); });
  }
  function ready() {
    observer = new MutationObserver(schedule);
    observer.observe(document.documentElement, {subtree: true, childList: true, characterData: true,
      attributes: true, attributeFilter: ['style', 'class', 'hidden', 'href', 'id', 'data-attribution']});
    window.addEventListener('resize', schedule, {passive: true});
    window.addEventListener('pageshow', schedule);
    window.addEventListener('afterprint', schedule);
    document.addEventListener('visibilitychange', schedule);
    schedule();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ready, {once: true}); else ready();
})();

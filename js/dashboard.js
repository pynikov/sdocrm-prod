'use strict';
// Numbers are server-rendered and remain useful without JavaScript.
document.addEventListener('DOMContentLoaded',()=>{
 const counters=Array.from(document.querySelectorAll('.dashboard-container .js-count[data-count]'));
 const frames=new Set(),format=new Intl.NumberFormat('ru-RU');let stopped=false,observer=null;
 function finish(){stopped=true;observer?.disconnect();frames.forEach(id=>cancelAnimationFrame(id));frames.clear();counters.forEach(node=>{const target=Number(node.dataset.count);if(Number.isFinite(target))node.textContent=format.format(target);});}
 window.addEventListener('beforeprint',finish);
 if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
 function animate(node){
  if(stopped)return;const target=Number(node.dataset.count);if(!Number.isFinite(target)||target<=0)return;
  node.setAttribute('aria-label',node.textContent);const start=performance.now(),duration=650;let frameId=null;
  function schedule(){frameId=requestAnimationFrame(frame);frames.add(frameId);}
  function frame(now){if(frameId!==null)frames.delete(frameId);if(stopped)return;const progress=Math.max(0,Math.min(1,(now-start)/duration)),eased=1-Math.pow(1-progress,3);node.textContent=format.format(Math.round(target*eased));if(progress<1)schedule();}
  schedule();
 }
 if('IntersectionObserver' in window){observer=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){animate(entry.target);observer.unobserve(entry.target);}});},{threshold:.2});counters.forEach(node=>observer.observe(node));}else counters.forEach(animate);
});

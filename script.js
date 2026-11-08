'use strict';
document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.getElementById('menuToggle'),nav=document.getElementById('navbar'),close=document.getElementById('menuClose'),backdrop=document.getElementById('navBackdrop'),main=document.getElementById('main-content');
 const mobile=window.matchMedia('(max-width:1024px)');
 function drawer(open,restore=true){
  if(!nav||!toggle)return;
  if(!mobile.matches)open=false;
  nav.classList.toggle('show',open);backdrop?.classList.toggle('show',open);document.body.classList.toggle('drawer-open',open);
  toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Закрыть навигацию':'Открыть навигацию');
  if(main)main.inert=open;
  document.querySelector('.app-footer-wrap')?.toggleAttribute('inert',open);
  if(open){nav.setAttribute('role','dialog');nav.setAttribute('aria-modal','true');close?.focus();}
  else{nav.removeAttribute('role');nav.removeAttribute('aria-modal');if(restore&&mobile.matches)toggle.focus();}
 }
 toggle?.addEventListener('click',()=>drawer(!nav.classList.contains('show')));
 close?.addEventListener('click',()=>drawer(false));backdrop?.addEventListener('click',()=>drawer(false));
 mobile.addEventListener('change',()=>drawer(false,mobile.matches));
 document.addEventListener('keydown',event=>{
  if(event.key==='Escape'){if(nav?.classList.contains('show')){drawer(false);return;}document.querySelectorAll('.modal.show').forEach(modal=>modal.classList.remove('show'));}
  if(event.key==='Tab'&&nav?.classList.contains('show')){
   const items=Array.from(nav.querySelectorAll('button,a[href]')).filter(item=>item.getClientRects().length);const first=items[0],last=items[items.length-1];
   if(event.shiftKey&&document.activeElement===first){event.preventDefault();last?.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first?.focus();}
  }
 });
 document.addEventListener('click',event=>{
  const target=event.target.closest('a.delete-link,[data-confirm]');if(target&&!confirm(target.dataset.confirm||'Удалить запись?'))event.preventDefault();
  const modalClose=event.target.closest('.modal-close,.modal .close');if(modalClose){const modal=modalClose.closest('.modal');if(modal){modal.classList.remove('show');document.querySelector(`[data-modal-target="${modal.id}"]`)?.focus();}}
 });
 if(document.body.dataset?.demoReadonly==='true'){
  const notice=document.querySelector('[data-demo-status]');
  const explain=()=>{if(notice)notice.textContent='Это демонстрация: данные и настройки можно изучать, но нельзя изменять. Для своей организации скачайте и установите программу.';};
  const protectedForm=form=>{const action=form.getAttribute('action')||window.location.pathname;const method=(form.getAttribute('method')||'get').toLowerCase();return !form.classList.contains('logout-form')&&!/(?:^|\/)(?:login|logout)\.php(?:[?#]|$)/.test(action)&&(method==='post'||form.id==='sdo-quick-form');};
  document.querySelectorAll('form').forEach(form=>{if(!protectedForm(form))return;form.classList.add('demo-readonly-form');Array.from(form.elements).forEach(control=>{if(control.type==='hidden')return;if(control.tagName==='BUTTON'||['submit','button','file','checkbox','radio'].includes(control.type)||control.tagName==='SELECT'){control.disabled=true;control.setAttribute('aria-disabled','true');}else control.readOnly=true;});});
  document.querySelectorAll('.sdo-quick-add').forEach(button=>{button.disabled=true;button.setAttribute('aria-disabled','true');});
  document.addEventListener('submit',event=>{if(protectedForm(event.target)){event.preventDefault();event.stopImmediatePropagation();explain();}},true);
  document.addEventListener('drop',event=>{if(event.target.closest('.file-upload-component')){event.preventDefault();event.stopImmediatePropagation();explain();}},true);
  document.querySelectorAll('a[href]').forEach(link=>{const path=link.getAttribute('href')?.split(/[?#]/)[0]||'';if(/(?:^|\/)(?:backup_db|backup_files)\.php$|\/admin\/(?:backup|download)\.php$/.test(path)||link.classList.contains('delete-link')){link.setAttribute('aria-disabled','true');link.classList.add('demo-disabled-link');link.addEventListener('click',event=>{event.preventDefault();event.stopImmediatePropagation();explain();},true);}});
 }
 document.querySelectorAll('.container table').forEach(table=>{
  if(table.classList.contains('visually-hidden'))return;
  let wrapper=table.closest('.table-scroll');
  if(!wrapper){wrapper=document.createElement('div');wrapper.className='table-scroll';table.parentNode.insertBefore(wrapper,table);wrapper.appendChild(table);}
  if(!wrapper.hasAttribute('tabindex'))wrapper.tabIndex=0;
  if(!wrapper.hasAttribute('role'))wrapper.setAttribute('role','region');
  if(!wrapper.hasAttribute('aria-label')&&!wrapper.hasAttribute('aria-labelledby')){
   const caption=table.caption?.textContent?.trim();
   wrapper.setAttribute('aria-label',caption||table.getAttribute('aria-label')||'Таблица: прокрутка по горизонтали');
  }
 });
});


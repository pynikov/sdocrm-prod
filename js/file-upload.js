'use strict';
document.addEventListener('DOMContentLoaded',()=>{
    const input=document.getElementById('attachments'), area=document.getElementById('fileUploadArea');
    if(!input||!area) return;
    const error=document.getElementById('file-upload-error'), preview=document.getElementById('filePreview'), list=document.getElementById('fileList');
    let selected=Array.from(input.files);
    function sync(files) {
        const maximum=Number(input.dataset.maxFiles)||20;
        const perFile=Number(input.dataset.maxFileSize)||20*1024*1024, totalLimit=Number(input.dataset.maxTotalSize)||24*1024*1024;
        const allowed=(input.accept||'').split(',').map(ext=>ext.trim().toLowerCase()).filter(Boolean);
        let issue='';
        if(files.some(file=>file.size>perFile)) issue='Один из файлов превышает 20 МБ.';
        if(files.reduce((sum,file)=>sum+file.size,0)>totalLimit) issue='Общий размер файлов превышает 24 МБ.';
        if(allowed.length && files.some(file=>!allowed.some(ext=>file.name.toLowerCase().endsWith(ext)))) issue='Один из файлов имеет неподдерживаемое расширение.';
        if(files.length>maximum) issue=`Можно выбрать не больше ${maximum} файлов.`;
        if(issue) {error.textContent=issue; files=selected;}
        else {error.textContent='';selected=Array.from(files);}
        const transfer=new DataTransfer(); selected.forEach(file=>transfer.items.add(file)); input.files=transfer.files;
        list.replaceChildren(); preview.hidden=!selected.length;
        selected.forEach((file,index)=>{
            const item=document.createElement('li'), text=document.createElement('span'), remove=document.createElement('button');
            text.textContent=`${file.name} (${Math.ceil(file.size/1024)} КБ)`;
            remove.type='button';remove.className='btn btn-secondary';remove.textContent='Убрать';remove.setAttribute('aria-label','Убрать '+file.name);
            remove.addEventListener('click',()=>sync(selected.filter((_,i)=>i!==index)));
            item.append(text,remove);list.append(item);
        });
    }
    input.addEventListener('change',()=>sync(Array.from(input.files)));
    area.addEventListener('dragover',event=>{event.preventDefault();area.classList.add('dragover');});
    area.addEventListener('dragleave',()=>area.classList.remove('dragover'));
    area.addEventListener('drop',event=>{event.preventDefault();area.classList.remove('dragover');sync([...selected,...Array.from(event.dataTransfer.files)]);});
});


'use strict';
class Calendar {
    constructor(containerId) {
        this.container = document.getElementById(containerId);
        this.readOnly=document.body?.dataset?.demoReadonly==='true';
        this.currentDate = new Date(); this.currentDate.setDate(1);
        this.selectedDate = this.formatDate(new Date());
        this.tasks = {}; this.editingTask = null; this.loadSequence = 0; this.saving = false; this.modalGeneration = 0; this.uncertainSave = false; this.conflictedSave = false;
        this.api = (document.querySelector('meta[name="app-base"]')?.content || '') + '/api/calendar.php';
        this.monthNames = ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
        this.render(); this.setupEventListeners(); this.loadTasks();
    }
    formatDate(date) {
        return [date.getFullYear(), String(date.getMonth()+1).padStart(2,'0'), String(date.getDate()).padStart(2,'0')].join('-');
    }
    formatDateForDisplay(value) {
        return new Date(value+'T12:00:00').toLocaleDateString('ru-RU');
    }
    escapeHtml(value) { const node = document.createElement('span'); node.textContent = String(value); return node.innerHTML; }
    render() {
        this.container.innerHTML = `<div class="calendar-widget"><h3>Личный календарь задач</h3><p class="text-muted">Задачи видны только вам.</p><div class="calendar-nav-section"><strong id="currentMonth" aria-live="polite"></strong><div class="calendar-nav"><button type="button" id="prevMonth" aria-label="Предыдущий месяц">‹</button><button type="button" id="todayMonth">Сегодня</button><button type="button" id="nextMonth" aria-label="Следующий месяц">›</button></div></div><div class="calendar-grid" id="calendarGrid" aria-label="Выберите дату"></div><div id="calendarMessage" role="status" aria-live="polite"></div><div class="tasks-header"><h4 id="tasksHeading">Задачи</h4><button type="button" id="addTaskBtn" class="btn" ${this.readOnly?'disabled aria-disabled="true" title="В демонстрации доступен только просмотр"':''}>+ Добавить</button></div><div id="tasksList" aria-labelledby="tasksHeading"></div></div><dialog id="taskModal" class="crm-dialog" aria-labelledby="modalTitle"><form id="taskForm"><div class="dialog-heading"><h3 id="modalTitle">Новая задача</h3><button type="button" id="closeModal" aria-label="Закрыть">×</button></div><div class="form-group"><label for="taskDate">Дата</label><input type="date" name="taskDate" id="taskDate" required min="1900-01-01" max="2100-12-31"></div><div class="form-group"><label for="taskTitle">Название задачи</label><input type="text" name="taskTitle" id="taskTitle" required maxlength="255"></div><div class="form-group"><label for="taskDescription">Описание</label><textarea name="taskDescription" id="taskDescription" maxlength="10000" rows="4"></textarea></div><p id="taskStatus" class="text-muted" role="status" aria-live="polite"></p><p id="taskError" role="alert" class="form-error"></p><div class="form-actions"><button type="button" id="cancelTask" class="btn btn-secondary">Отмена</button><button type="submit" class="btn" id="saveTaskBtn">Сохранить</button></div></form></dialog>`;
    }
    renderCalendarGrid() {
        const year=this.currentDate.getFullYear(), month=this.currentDate.getMonth();
        const start=new Date(year,month,1); start.setDate(1-(start.getDay()+6)%7);
        const today=this.formatDate(new Date());
        let html=['Пн','Вт','Ср','Чт','Пт','Сб','Вс'].map(d=>`<div class="calendar-day-header">${d}</div>`).join('');
        for(let i=0;i<42;i++) {
            const day=new Date(start); day.setDate(start.getDate()+i);
            const key=this.formatDate(day), count=(this.tasks[key]||[]).length, outsideRange=key<'1900-01-01'||key>'2100-12-31';
            const classes=['calendar-day',day.getMonth()!==month?'other-month':'',key===today?'today':'',key===this.selectedDate?'selected':'',count?'has-tasks':''].filter(Boolean).join(' ');
            html+=`<button type="button" class="${classes}" data-date="${key}" aria-label="${this.formatDateForDisplay(key)}${count?', задач: '+count:''}" aria-pressed="${key===this.selectedDate}" tabindex="${key===this.selectedDate?0:-1}" ${outsideRange?'disabled':''}>${day.getDate()}${count?'<span class="task-indicator" aria-hidden="true"></span>':''}</button>`;
        }
        return html;
    }
    updateCalendar() {
        document.getElementById('currentMonth').textContent=this.monthNames[this.currentDate.getMonth()]+' '+this.currentDate.getFullYear();
        const grid=document.getElementById('calendarGrid');
        const active=document.activeElement;
        const focusedDate=active && grid.contains(active) ? active.dataset?.date : null;
        grid.innerHTML=this.renderCalendarGrid();
        // Preserve keyboard position only if focus was still inside this grid.
        if(focusedDate) grid.querySelector(`[data-date="${focusedDate}"]:not(:disabled)`)?.focus({preventScroll:true});
    }
    setupEventListeners() {
        document.getElementById('prevMonth').addEventListener('click',()=>this.changeMonth(-1));
        document.getElementById('nextMonth').addEventListener('click',()=>this.changeMonth(1));
        document.getElementById('todayMonth').addEventListener('click',()=>{
            const today=new Date(); this.currentDate=new Date(today.getFullYear(),today.getMonth(),1); this.selectedDate=this.formatDate(today); this.loadTasks();
        });
        document.getElementById('calendarGrid').addEventListener('click',e=>{
            const button=e.target.closest('[data-date]'); if(button && !button.disabled) this.selectDate(button.dataset.date);
        });
        document.getElementById('calendarGrid').addEventListener('keydown',e=>{
            const button=e.target.closest('[data-date]'); const offsets={ArrowLeft:-1,ArrowRight:1,ArrowUp:-7,ArrowDown:7};
            if(!button || offsets[e.key]===undefined) return;
            e.preventDefault(); const day=new Date(button.dataset.date+'T12:00:00'); day.setDate(day.getDate()+offsets[e.key]);
            const key=this.formatDate(day); const next=document.querySelector(`[data-date="${key}"]`); if(next && !next.disabled) next.focus();
        });
        document.getElementById('calendarGrid').addEventListener('focusin',e=>{const button=e.target.closest('[data-date]');if(button) document.querySelectorAll('#calendarGrid [data-date]').forEach(day=>day.tabIndex=day===button?0:-1);});
        document.getElementById('taskModal').addEventListener('cancel',e=>{if(this.saving)e.preventDefault();else this.editingTask=null;});
        document.getElementById('addTaskBtn').addEventListener('click',()=>this.openTaskModal());
        document.getElementById('closeModal').addEventListener('click',()=>this.closeTaskModal());
        document.getElementById('cancelTask').addEventListener('click',()=>this.closeTaskModal());
        document.getElementById('taskForm').addEventListener('submit',e=>{ e.preventDefault(); this.saveTask(); });
        document.getElementById('tasksList').addEventListener('click',e=>{
            const button=e.target.closest('button[data-task-id]'); if(!button) return;
            if(button.dataset.action==='edit') this.editTask(Number(button.dataset.taskId)); else this.deleteTask(Number(button.dataset.taskId));
        });
    }
    changeMonth(offset) {
        const year=this.currentDate.getFullYear(), month=this.currentDate.getMonth();
        const next=new Date(year,month+offset,1); if(next.getFullYear()<1900||next.getFullYear()>2100) return;
        this.currentDate=next; this.selectedDate=this.formatDate(next); this.loadTasks();
    }
    selectDate(key) {
        if(key<'1900-01-01'||key>'2100-12-31')return;
        this.selectedDate=key;
        const day=new Date(key+'T12:00:00');
        if(day.getMonth()!==this.currentDate.getMonth()||day.getFullYear()!==this.currentDate.getFullYear()) {
            this.currentDate=new Date(day.getFullYear(),day.getMonth(),1); this.loadTasks();
        } else { this.updateCalendar(); this.displayTasksForDate(key); }
    }
    displayTasksForDate(key) {
        document.getElementById('tasksHeading').textContent='Задачи на '+this.formatDateForDisplay(key);
        const list=document.getElementById('tasksList'), tasks=this.tasks[key]||[];
        const active=document.activeElement;
        const taskFocus=active && list.contains(active) ? {id:active.dataset?.taskId,action:active.dataset?.action} : null;
        list.innerHTML=tasks.length?tasks.map(task=>`<article class="task-item"><h4>${this.escapeHtml(task.title)}</h4><p class="task-description">${this.escapeHtml(task.description||'')}</p><div class="task-actions"><button type="button" class="btn btn-secondary" data-action="edit" data-task-id="${Number(task.id)}" ${this.readOnly?'disabled aria-disabled="true"':''}>Изменить</button><button type="button" class="btn btn-danger" data-action="delete" data-task-id="${Number(task.id)}" ${this.readOnly?'disabled aria-disabled="true"':''}>Удалить</button></div></article>`).join(''):'<p class="no-tasks">Нет задач на эту дату.</p>';
        if(taskFocus){const replacement=taskFocus.id?list.querySelector(`[data-task-id="${Number(taskFocus.id)}"][data-action="${taskFocus.action==='delete'?'delete':'edit'}"]`):null;(replacement||document.getElementById('addTaskBtn')).focus({preventScroll:true});}
    }
    async request(method,path='',body) {
        const controller=new AbortController();
        const timeout=setTimeout(()=>controller.abort(),20000);
        try {
            const response=await fetch(this.api+path,{method,signal:controller.signal,credentials:'same-origin',headers:{'Accept':'application/json',...(body?{'Content-Type':'application/json','X-CSRF-Token':document.querySelector('meta[name="csrf-token"]')?.content||''}:{})},...(body?{body:JSON.stringify(body)}:{})});
            let data;
            try { data=await response.json(); }
            catch { const error=new Error(method==='GET'?'Сессия истекла или сервер недоступен. Обновите страницу.':'Результат изменения не подтверждён. Закройте окно и проверьте задачи перед повтором.');error.uncertain=method!=='GET';throw error; }
            if(!response.ok || data.error){const error=new Error(data.error||'Не удалось выполнить запрос.');error.status=response.status;throw error;}
            return data;
        } catch(error) {
            if(error.name==='AbortError'||error instanceof TypeError){const message=method==='GET'?'Не удалось загрузить задачи за отведённое время. Обновите календарь.':'Результат изменения не подтверждён. Закройте окно и проверьте задачи перед повтором.';const networkError=new Error(message);networkError.uncertain=method!=='GET';throw networkError;}
            throw error;
        } finally { clearTimeout(timeout); }
    }
    async loadTasks() {
        const sequence=++this.loadSequence; this.updateCalendar();
        const message=document.getElementById('calendarMessage'); message.textContent='Загрузка задач…';
        document.getElementById('tasksList').setAttribute('aria-busy','true');
        try {
            const data=await this.request('GET',`?year=${this.currentDate.getFullYear()}&month=${this.currentDate.getMonth()+1}`);
            if(sequence!==this.loadSequence) return;
            this.tasks={}; for(const task of data.tasks) (this.tasks[task.task_date]??=[]).push(task);
            message.textContent=''; this.updateCalendar(); this.displayTasksForDate(this.selectedDate);
        } catch(error) {
            if(sequence!==this.loadSequence) return;
            this.tasks={}; this.updateCalendar(); document.getElementById('tasksList').textContent='Задачи не загружены.'; message.textContent=error.message;
        } finally { if(sequence===this.loadSequence) document.getElementById('tasksList').removeAttribute('aria-busy'); }
    }
    demoNotice(){document.getElementById('calendarMessage').textContent='В демонстрации задачи доступны только для просмотра.';}
    openTaskModal(task=null) {
        if(this.readOnly){this.demoNotice();return;}
        if(this.saving)return;
        this.modalGeneration++;this.uncertainSave=false;this.conflictedSave=false;
        ['saveTaskBtn','cancelTask','closeModal'].forEach(id=>document.getElementById(id).disabled=false);
        document.getElementById('taskForm').removeAttribute('aria-busy');
        document.getElementById('taskForm').querySelectorAll('input,textarea,select').forEach(field=>field.disabled=false);
        document.getElementById('taskStatus').textContent='';
        this.editingTask=task?{id:Number(task.id),revision:typeof task.revision==='string'?task.revision:''}:null; document.getElementById('taskForm').reset();
        document.getElementById('modalTitle').textContent=task?'Редактирование задачи':'Новая задача';
        document.getElementById('taskDate').value=task?.task_date||this.selectedDate;
        document.getElementById('taskTitle').value=task?.title||'';
        document.getElementById('taskDescription').value=task?.description||'';
        document.getElementById('taskError').textContent='';
        document.getElementById('taskModal').showModal(); document.getElementById('taskTitle').focus();
    }
    closeTaskModal() { if(this.saving)return;document.getElementById('taskModal').close();this.editingTask=null; }
    async saveTask() {
        if(this.readOnly){this.demoNotice();return;}
        if(this.saving||this.uncertainSave||this.conflictedSave)return;
        const form=document.getElementById('taskForm');if(!form.reportValidity())return;
        const data={task_date:form.elements.taskDate.value,title:form.elements.taskTitle.value.trim(),description:form.elements.taskDescription.value};
        if(!data.title){document.getElementById('taskError').textContent='Введите название задачи.';return;}
        const editingId=this.editingTask?Number(this.editingTask.id):null,generation=this.modalGeneration;
        if(editingId){data.id=editingId;data.revision=this.editingTask.revision;}
        this.saving=true;form.setAttribute('aria-busy','true');form.querySelectorAll('input,textarea,select').forEach(field=>field.disabled=true);
        ['saveTaskBtn','cancelTask','closeModal'].forEach(id=>document.getElementById(id).disabled=true);
        document.getElementById('taskError').textContent='';document.getElementById('taskStatus').textContent='Сохранение… Дождитесь ответа сервера.';
        try {
            await this.request(editingId?'PUT':'POST','',data);
            if(generation!==this.modalGeneration)return;
            this.saving=false;this.closeTaskModal();
            this.selectedDate=data.task_date;const date=new Date(data.task_date+'T12:00:00');this.currentDate=new Date(date.getFullYear(),date.getMonth(),1);
            await this.loadTasks();
        } catch(error) {
            if(generation===this.modalGeneration){
                this.uncertainSave=!!error.uncertain;this.conflictedSave=error.status===409;
                document.getElementById('taskError').textContent=this.conflictedSave?'Задача изменена или удалена в другом окне. Ваш черновик сохранён здесь. Скопируйте нужные изменения и откройте актуальную задачу заново для сравнения.':error.message;
                if(this.conflictedSave){document.getElementById('taskStatus').textContent='Обновление списка задач… Черновик не будет заменён.';await this.loadTasks();}
            }
        } finally {
            if(generation===this.modalGeneration){this.saving=false;form.removeAttribute('aria-busy');form.querySelectorAll('input,textarea,select').forEach(field=>field.disabled=false);document.getElementById('taskStatus').textContent='';['cancelTask','closeModal'].forEach(id=>document.getElementById(id).disabled=false);document.getElementById('saveTaskBtn').disabled=this.uncertainSave||this.conflictedSave;}
        }
    }
    editTask(id) { const task=Object.values(this.tasks).flat().find(task=>Number(task.id)===id); if(task) this.openTaskModal(task); }
    async deleteTask(id) {
        if(this.readOnly){this.demoNotice();return;}
        const task=Object.values(this.tasks).flat().find(item=>Number(item.id)===id);
        if(!task){document.getElementById('calendarMessage').textContent='Задача больше не найдена. Обновите список задач.';return;}
        // Capture the exact version the user saw before any confirmation or async work.
        const revision=typeof task.revision==='string'?task.revision:'';
        if(!confirm('Удалить задачу?'))return;
        const buttons=document.querySelectorAll(`[data-task-id="${id}"]`);buttons.forEach(button=>button.disabled=true);
        try{await this.request('DELETE','',{id,revision});await this.loadTasks();}
        catch(error){if(error.status===409){await this.loadTasks();document.getElementById('calendarMessage').textContent='Задача изменилась в другом окне. Удаление отменено; список обновлён. Проверьте актуальную версию.';}else document.getElementById('calendarMessage').textContent=error.message;}
        finally{buttons.forEach(button=>button.disabled=false);}
    }

}
if(typeof document!=='undefined') document.addEventListener('DOMContentLoaded',()=>{if(document.getElementById('calendarContainer')) window.calendar=new Calendar('calendarContainer');});


/**
 * Модальные окна для быстрого добавления сущностей
 */

class Modal {
    constructor(modalId) {
        this.modal = document.getElementById(modalId);
        this.content = this.modal.querySelector('.modal-content');
        this.closeBtn = this.modal.querySelector('.modal-close');
        
        // Закрытие по клику на крестик
        this.closeBtn.addEventListener('click', () => this.close());
        
        // Закрытие по клику вне модального окна
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) {
                this.close();
            }
        });
        
        // Закрытие по Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.modal.classList.contains('show')) {
                this.close();
            }
        });
    }
    
    show() {
        this.modal.classList.add('show');
        document.body.style.overflow = 'hidden';
        
        // Фокус на первое поле ввода
        const firstInput = this.modal.querySelector('input, textarea, select');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 100);
        }
    }
    
    close() {
        this.modal.classList.remove('show');
        document.body.style.overflow = '';
        
        // Очистка формы
        const form = this.modal.querySelector('form');
        if (form) {
            form.reset();
        }
    }
}

// Функции для работы с контрагентами
function showCounterpartyModal() {
    const modal = new Modal('counterpartyModal');
    modal.show();
}

function addCounterparty() {


    const form = document.getElementById('counterpartyForm');

    if (!form.reportValidity()) return;
    const formData = new FormData(form);
    
    // Показать индикатор загрузки
    const submitBtn = form.querySelector('button[type="button"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Добавление...';
    submitBtn.disabled = true;
    
    fetch('/api/add_counterparty.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''}
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Добавить новый вариант в select
            const select = document.getElementById('counterparty_id');
            const option = new Option(data.name, data.id, true, true);
            select.add(option);
            
            // Закрыть модальное окно
            const modal = new Modal('counterpartyModal');
            modal.close();
            
            // Показать уведомление
            showNotification('Контрагент успешно добавлен', 'success');
        } else {
            showNotification('Ошибка: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Произошла ошибка при добавлении контрагента', 'error');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}

// Функции для работы с исполнителями
function showResponsibleModal() {
    const modal = new Modal('responsibleModal');
    modal.show();
}

function addResponsible() {

    const form = document.getElementById('responsibleForm');

    if (!form.reportValidity()) return;
    const formData = new FormData(form);
    
    // Показать индикатор загрузки
    const submitBtn = form.querySelector('button[type="button"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Добавление...';
    submitBtn.disabled = true;
    
    fetch('/api/add_responsible.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''}
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Добавить новый вариант в select
            const select = document.getElementById('responsible_id');
            const option = new Option(data.name, data.id, true, true);
            select.add(option);
            
            // Закрыть модальное окно
            const modal = new Modal('responsibleModal');
            modal.close();
            
            // Показать уведомление
            showNotification('Исполнитель успешно добавлен', 'success');
        } else {
            showNotification('Ошибка: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Произошла ошибка при добавлении исполнителя', 'error');
    })
    .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
}

// Система уведомлений
function showNotification(message, type = 'info') {
    // Создать элемент уведомления
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <span></span>
        <button class="notification-close">&times;</button>
    `;
    
    notification.querySelector('span').textContent = message;
    notification.setAttribute('role', type === 'error' ? 'alert' : 'status');
    // Добавить стили если их еще нет
    if (!document.getElementById('notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 1001;
                display: flex;
                align-items: center;
                gap: 10px;
                animation: slideInRight 0.3s ease-out;
                max-width: 400px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            }
            
            .notification-success {
                background: linear-gradient(135deg, #10b981, #059669);
            }
            
            .notification-error {
                background: linear-gradient(135deg, #ef4444, #dc2626);
            }
            
            .notification-info {
                background: linear-gradient(135deg, #14b8a6, #0f766e);
            }
            
            .notification-close {
                background: none;
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                padding: 0;
                margin-left: auto;
            }
            
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(styles);
    }
    
    // Добавить на страницу
    document.body.appendChild(notification);
    
    // Обработчик закрытия
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    });
    
    // Автоматическое закрытие через 5 секунд
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Предотвращение отправки форм в модальных окнах по Enter
    document.querySelectorAll('.modal form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
        });
    });
});

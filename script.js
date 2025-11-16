document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input, select, textarea');
    
    // Додаємо обробники подій для усіх полів
    inputs.forEach(input => {
        // Валідація при втраті фокусу
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        // Прибирання помилки при вводі
        input.addEventListener('input', function() {
            clearError(this);
        });
    });
    
    // Валідація форми при відправці
    form.addEventListener('submit', function(event) {
        if (!validateForm()) {
            event.preventDefault();
            showNotification('Будь ласка, виправте помилки у формі!', 'error');
        } else {
            showNotification('Форма перевірена! Відправляємо...', 'success');
        }
    });
    
    function validateField(field) {
        clearError(field);
        
        // Перевірка обов'язкових полів
        if (field.hasAttribute('required') && !field.value.trim()) {
            showError(field, 'Це поле обов\'язкове для заповнення');
            return false;
        }
        
        // Перевірка email
        if (field.type === 'email' && field.value.trim()) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(field.value)) {
                showError(field, 'Введіть коректний email адрес');
                return false;
            }
        }
        
        // Перевірка текстового поля (мінімум 2 символи для імені)
        if (field.name === 'name' && field.value.trim().length < 2) {
            showError(field, 'Ім\'я має містити щонайменше 2 символи');
            return false;
        }
        
        return true;
    }
    
    function validateForm() {
        let isValid = true;
        const fields = form.querySelectorAll('input[required], select[required], textarea[required]');
        
        fields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    
    function showError(field, message) {
        field.classList.add('error');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        errorDiv.style.color = '#ff0000';
        errorDiv.style.fontSize = '14px';
        errorDiv.style.marginTop = '5px';
        
        field.parentNode.appendChild(errorDiv);
    }
    
    function clearError(field) {
        field.classList.remove('error');
        const errorMessage = field.parentNode.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    }
    
    function showNotification(message, type) {
        // Видаляємо попередні сповіщення
        const oldNotification = document.querySelector('.form-notification');
        if (oldNotification) {
            oldNotification.remove();
        }
        
        const notification = document.createElement('div');
        notification.className = `form-notification ${type}`;
        notification.textContent = message;
        notification.style.padding = '10px';
        notification.style.margin = '10px 0';
        notification.style.borderRadius = '4px';
        notification.style.textAlign = 'center';
        notification.style.fontWeight = 'bold';
        
        if (type === 'error') {
            notification.style.backgroundColor = '#ffebee';
            notification.style.color = '#c62828';
            notification.style.border = '1px solid #ffcdd2';
        } else {
            notification.style.backgroundColor = '#e8f5e8';
            notification.style.color = '#2e7d32';
            notification.style.border = '1px solid #c8e6c9';
        }
        
        form.insertBefore(notification, form.firstChild);
        
        // Автоматичне видалення сповіщення через 3 секунди
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
    
    // Додаткова функція для підрахунку символів у тексті
    const recommendations = document.getElementById('recommendations');
    if (recommendations) {
        const charCounter = document.createElement('div');
        charCounter.className = 'char-counter';
        charCounter.style.fontSize = '12px';
        charCounter.style.color = '#666';
        charCounter.style.textAlign = 'right';
        charCounter.style.marginTop = '5px';
        recommendations.parentNode.appendChild(charCounter);
        
        function updateCharCounter() {
            const length = recommendations.value.length;
            charCounter.textContent = `${length} символів`;
            
            if (length > 200) {
                charCounter.style.color = '#ff0000';
            } else if (length > 100) {
                charCounter.style.color = '#ff9800';
            } else {
                charCounter.style.color = '#666';
            }
        }
        
        recommendations.addEventListener('input', updateCharCounter);
        updateCharCounter(); // Ініціалізація при завантаженні
    }
});
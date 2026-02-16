
// Переменная для предотвращения множественных запросов
let sendRequest = false;

// Функция для получения счетчика корзины (если функция существует)
function getCartCount() {
    if (typeof window.getCartCount === 'function') {
        window.getCartCount();
    }
}

// Функция для показа уведомлений
function showNotification(message, type = 'info') {
    // Удаляем старое уведомление если есть
    const oldNotification = document.querySelector('.notification');
    if (oldNotification) {
        oldNotification.remove();
    }
    
    // Создаем новое уведомление
    const notification = document.createElement('div');
    notification.className = 'notification notification-' + type;
    
    // Определяем иконку в зависимости от типа
    let icon = 'ℹ';
    if (type === 'success') icon = '✓';
    if (type === 'error') icon = '✗';
    
    notification.innerHTML = `
        <span class="notification-icon">${icon}</span>
        <span class="notification-text">${message}</span>
    `;
    
    // Добавляем на страницу
    document.body.appendChild(notification);
    
    // Показываем с анимацией
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Убираем через 3 секунды
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 3000);
}

// Добавляем CSS для уведомлений
function addNotificationStyles() {
    if (!document.querySelector('.notification-styles')) {
        const style = document.createElement('style');
        style.className = 'notification-styles';
        style.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                padding: 15px 25px;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                display: flex;
                align-items: center;
                gap: 12px;
                z-index: 9999;
                transform: translateX(120%);
                transition: transform 0.3s ease;
                max-width: 350px;
            }
            
            .notification.show {
                transform: translateX(0);
            }
            
            .notification-success {
                border-left: 4px solid #48bb78;
            }
            
            .notification-error {
                border-left: 4px solid #f56565;
            }
            
            .notification-info {
                border-left: 4px solid #667eea;
            }
            
            .notification-icon {
                font-size: 20px;
                font-weight: bold;
            }
            
            .notification-success .notification-icon {
                color: #48bb78;
            }
            
            .notification-error .notification-icon {
                color: #f56565;
            }
            
            .notification-info .notification-icon {
                color: #667eea;
            }
            
            .notification-text {
                color: #333;
                font-size: 14px;
                line-height: 1.4;
            }
        `;
        document.head.appendChild(style);
    }
}

// Обработка кнопки добавления в корзину
function handleAddToCartClick(e) {
    e.preventDefault();
    
    if (sendRequest) {
        return;
    }

    const button = e.currentTarget;
    const originalText = button.textContent;
    const url = button.getAttribute('href');
    
    sendRequest = true;
    
    // Меняем текст кнопки и блокируем
    button.textContent = "Добавляем...";
    button.disabled = true;
    
    // Отправляем запрос
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Обновляем счетчик корзины
        getCartCount();
        
        // Показываем успешное сообщение
        button.textContent = "✓ Добавлено";
        button.classList.remove("btn-outline-primary");
        button.classList.add("btn-success");
        
        // Возвращаем исходное состояние через 2 секунды
        setTimeout(() => {
            button.textContent = originalText;
            button.classList.remove("btn-success");
            button.classList.add("btn-outline-primary");
            button.disabled = false;
            sendRequest = false;
        }, 2000);
        
        showNotification("Товар добавлен в корзину!", "success");
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Показываем ошибку
        button.textContent = "Ошибка!";
        button.classList.remove("btn-outline-primary");
        button.classList.add("btn-danger");
        
        // Возвращаем исходное состояние через 2 секунды
        setTimeout(() => {
            button.textContent = originalText;
            button.classList.remove("btn-danger");
            button.classList.add("btn-outline-primary");
            button.disabled = false;
            sendRequest = false;
        }, 2000);
        
        showNotification("Ошибка при добавлении в корзину", "error");
    });
}

// Обработка кнопки избранного
function handleFavouriteClick(e) {
    e.preventDefault();
    
    if (sendRequest) {
        return;
    }

    const button = e.currentTarget;
    const originalHtml = button.innerHTML;
    const url = button.getAttribute('href');
    
    sendRequest = true;
    
    // Анимация
    button.style.transform = "scale(1.3)";
    
    // Отправляем запрос
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.is_favourite) {
                button.innerHTML = "💗";
                showNotification("Товар добавлен в избранное!", "success");
            } else {
                button.innerHTML = "🤍";
                showNotification("Товар удален из избранного", "info");
            }
        } else {
            showNotification(data.message || "Ошибка", "error");
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification("Ошибка соединения", "error");
    })
    .finally(() => {
        setTimeout(() => {
            button.style.transform = "scale(1)";
            sendRequest = false;
        }, 300);
    });
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Добавляем стили для уведомлений
    addNotificationStyles();
    
    // Находим все кнопки добавления в корзину
    const addCartButtons = document.querySelectorAll('.btn-add-cart');
    addCartButtons.forEach(button => {
        button.addEventListener('click', handleAddToCartClick);
    });
    
    // Находим все кнопки избранного
    const favouriteButtons = document.querySelectorAll('.btn-favourite');
    favouriteButtons.forEach(button => {
        button.addEventListener('click', handleFavouriteClick);
    });
    
    // Обработчик для динамически добавленных элементов
    document.addEventListener('click', function(e) {
        // Проверяем, была ли нажата кнопка добавления в корзину
        if (e.target.closest('.btn-add-cart')) {
            handleAddToCartClick(e);
        }
        
        // Проверяем, была ли нажата кнопка избранного
        if (e.target.closest('.btn-favourite')) {
            handleFavouriteClick(e);
        }
    });
});

// Альтернативный вариант с делегированием событий
// (если элементы добавляются динамически после загрузки страницы)
function initEventDelegation() {
    document.addEventListener('click', function(e) {
        // Для кнопки добавления в корзину
        const addCartBtn = e.target.closest('.btn-add-cart');
        if (addCartBtn && !sendRequest) {
            e.preventDefault();
            
            const button = addCartBtn;
            const originalText = button.textContent;
            const url = button.getAttribute('href');
            
            sendRequest = true;
            
            // Меняем текст кнопки
            button.textContent = "Добавляем...";
            button.disabled = true;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                getCartCount();
                
                button.textContent = "✓ Добавлено";
                button.classList.remove("btn-outline-primary");
                button.classList.add("btn-success");
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.classList.remove("btn-success");
                    button.classList.add("btn-outline-primary");
                    button.disabled = false;
                    sendRequest = false;
                }, 2000);
                
                showNotification("Товар добавлен в корзину!", "success");
            })
            .catch(error => {
                console.error('Error:', error);
                
                button.textContent = "Ошибка!";
                button.classList.remove("btn-outline-primary");
                button.classList.add("btn-danger");
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.classList.remove("btn-danger");
                    button.classList.add("btn-outline-primary");
                    button.disabled = false;
                    sendRequest = false;
                }, 2000);
                
                showNotification("Ошибка при добавлении в корзину", "error");
            });
        }
        
        // Для кнопки избранного
        const favouriteBtn = e.target.closest('.btn-favourite');
        if (favouriteBtn && !sendRequest) {
            e.preventDefault();
            
            const button = favouriteBtn;
            const originalHtml = button.innerHTML;
            const url = button.getAttribute('href');
            
            sendRequest = true;
            
            button.style.transform = "scale(1.3)";
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.is_favourite) {
                        button.innerHTML = "💗";
                        showNotification("Товар добавлен в избранное!", "success");
                    } else {
                        button.innerHTML = "🤍";
                        showNotification("Товар удален из избранного", "info");
                    }
                } else {
                    showNotification(data.message || "Ошибка", "error");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification("Ошибка соединения", "error");
            })
            .finally(() => {
                setTimeout(() => {
                    button.style.transform = "scale(1)";
                    sendRequest = false;
                }, 300);
            });
        }
    });
}

// Вызываем инициализацию делегирования
initEventDelegation();

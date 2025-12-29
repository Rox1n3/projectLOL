@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="admin-dashboard">
    <!-- Заголовок -->
    <div class="admin-header">
        <h1 class="admin-title">
            <i class="fas fa-shield-alt"></i>
            Админ-панель
        </h1>
        <p class="admin-subtitle">Управление системой</p>
    </div>

    <!-- Основные кнопки -->
    <div class="admin-buttons-grid">
        <!-- Пользователи -->
        <a href="{{ route('admin.users') }}" class="admin-btn btn-users">
            <div class="btn-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="btn-content">
                <h3>Все пользователи</h3>
                <p>Управление пользователями системы</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </a>

        <!-- Администраторы -->
        <a href="{{ route('admin.addadmin') }}" class="admin-btn btn-admins">
            <div class="btn-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="btn-content">
                <h3>Управление админами</h3>
                <p>Добавление и управление администраторами</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </a>

        <!-- 3D модели -->
        <a href="{{ route('admin.editcontact') }}" class="admin-btn btn-models">
            <div class="btn-icon">
                <i class="fas fa-cube"></i>
            </div>
            <div class="btn-content">
                <h3>Контакты
                </h3>
                <p>Управление контактной информацией сайта</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </a>

        <!-- Модерация -->
        <!-- <a href="#" class="admin-btn btn-moderation">
            <div class="btn-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="btn-content">
                <h3>Модерация</h3>
                <p>Проверка новых моделей</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </a> -->

        <!-- Статистика -->
        <a href="admin/info" class="admin-btn btn-stats">
            <div class="btn-icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="btn-content">
                <h3>Статистика</h3>
                <p>Сервера</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </a>

        <!-- Настройки -->
        <a href="/fastcmd" class="admin-btn btn-settings">
            <div class="btn-icon">
                <i class="fas fa-cogs"></i>
            </div>
            <div class="btn-content">
                <h3>Быстрые команды</h3>
                <p>Основные параметры</p>
            </div>
            <div class="btn-arrow">
                <i class="fas fa-arrow-right"></i>
            </div>
        </a>

        
    </div>

    <!-- Быстрые действия -->
  

<style>
.admin-dashboard {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px;
}

/* Заголовок */
.admin-header {
    text-align: center;
    margin-bottom: 50px;
    padding: 30px;
    background: linear-gradient(135deg, #FF6B35 0%, #FF8E53 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.3);
    color: white;
    position: relative;
    overflow: hidden;
}

.admin-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: movePattern 20s linear infinite;
}

@keyframes movePattern {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.admin-title {
    font-size: 2.8rem;
    font-weight: 800;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    position: relative;
    z-index: 2;
}

.admin-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    position: relative;
    z-index: 2;
}

/* Сетка кнопок */
.admin-buttons-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 50px;
}

.admin-btn {
    background: white;
    border-radius: 16px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    text-decoration: none;
    color: #333;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    border: 2px solid transparent;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.admin-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.7s;
}

.admin-btn:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 40px rgba(255, 107, 53, 0.2);
    border-color: #FF6B35;
}

.admin-btn:hover::before {
    left: 100%;
}

/* Стили для каждой кнопки */
.btn-users { border-left: 6px solid #4CAF50; }
.btn-admins { border-left: 6px solid #2196F3; }
.btn-models { border-left: 6px solid #FF6B35; }
.btn-moderation { border-left: 6px solid #FFC107; }
.btn-stats { border-left: 6px solid #9C27B0; }
.btn-settings { border-left: 6px solid #795548; }
.btn-payments { border-left: 6px solid #00BCD4; }
.btn-backup { border-left: 6px solid #607D8B; }

/* Иконка кнопки */
.btn-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
    transition: all 0.3s;
}

.btn-users .btn-icon { background: #e8f5e8; color: #4CAF50; }
.btn-admins .btn-icon { background: #e3f2fd; color: #2196F3; }
.btn-models .btn-icon { background: #fff3e0; color: #FF6B35; }
.btn-moderation .btn-icon { background: #fff8e1; color: #FFC107; }
.btn-stats .btn-icon { background: #f3e5f5; color: #9C27B0; }
.btn-settings .btn-icon { background: #efebe9; color: #795548; }
.btn-payments .btn-icon { background: #e0f7fa; color: #00BCD4; }
.btn-backup .btn-icon { background: #eceff1; color: #607D8B; }

.admin-btn:hover .btn-icon {
    transform: scale(1.1) rotate(5deg);
    background: #FF6B35;
    color: white;
}

/* Контент кнопки */
.btn-content {
    flex: 1;
}

.btn-content h3 {
    margin: 0 0 5px 0;
    font-size: 1.3rem;
    font-weight: 700;
    color: #333;
}

.btn-content p {
    margin: 0;
    font-size: 0.9rem;
    color: #666;
    line-height: 1.4;
}

/* Стрелка */
.btn-arrow {
    color: #ddd;
    font-size: 18px;
    transition: all 0.3s;
}

.admin-btn:hover .btn-arrow {
    color: #FF6B35;
    transform: translateX(5px);
}

/* Быстрые действия */
.quick-actions {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

.section-title {
    font-size: 1.8rem;
    color: #333;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #FF6B35;
}

.quick-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.quick-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s;
    background: #f8f9fa;
    color: #333;
    border: 2px solid transparent;
}

.quick-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.2);
    background: #FF6B35;
    color: white;
    border-color: #FF6B35;
}

.quick-btn i {
    font-size: 16px;
}

.btn-add-user:hover { background: #4CAF50; border-color: #4CAF50; }
.btn-add-model:hover { background: #2196F3; border-color: #2196F3; }
.btn-email:hover { background: #FFC107; border-color: #FFC107; }
.btn-ban:hover { background: #f44336; border-color: #f44336; }

/* Адаптивность */
@media (max-width: 768px) {
    .admin-dashboard {
        padding: 15px;
    }
    
    .admin-header {
        padding: 20px;
        margin-bottom: 30px;
    }
    
    .admin-title {
        font-size: 2rem;
        flex-direction: column;
        gap: 10px;
    }
    
    .admin-buttons-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .admin-btn {
        padding: 20px;
    }
    
    .btn-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
    }
    
    .quick-buttons {
        flex-direction: column;
    }
    
    .quick-btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 1200px) and (min-width: 769px) {
    .admin-buttons-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Анимации */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.admin-btn {
    animation: fadeInUp 0.6s ease-out;
    animation-fill-mode: both;
}

.admin-btn:nth-child(1) { animation-delay: 0.1s; }
.admin-btn:nth-child(2) { animation-delay: 0.2s; }
.admin-btn:nth-child(3) { animation-delay: 0.3s; }
.admin-btn:nth-child(4) { animation-delay: 0.4s; }
.admin-btn:nth-child(5) { animation-delay: 0.5s; }
.admin-btn:nth-child(6) { animation-delay: 0.6s; }
.admin-btn:nth-child(7) { animation-delay: 0.7s; }
.admin-btn:nth-child(8) { animation-delay: 0.8s; }

/* Эффект наведения на сетку */
.admin-buttons-grid:hover .admin-btn {
    opacity: 0.7;
}

.admin-buttons-grid .admin-btn:hover {
    opacity: 1;
    z-index: 10;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Анимация при наведении на кнопки
    const adminButtons = document.querySelectorAll('.admin-btn');
    
    adminButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.zIndex = '100';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.zIndex = '1';
        });
    });
    
    // Эффект нажатия на быстрые кнопки
    const quickButtons = document.querySelectorAll('.quick-btn');
    
    quickButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Эффект пульсации
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
});

function quickAction(action) {
    switch(action) {
        case 'addUser':
            // Редирект или модальное окно для добавления пользователя
            alert('Добавление нового пользователя');
            break;
        case 'addModel':
            alert('Добавление новой 3D модели');
            break;
        case 'sendEmail':
            alert('Отправка email рассылки');
            break;
        case 'banUser':
            alert('Блокировка пользователя');
            break;
    }
}

// Добавляем звуковой эффект (опционально)
function playClickSound() {
    const audio = new Audio('data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEAQB8AAEAfAAABAAgAZGF0YQ');
    audio.volume = 0.1;
    audio.play().catch(e => console.log('Audio play failed'));
}

// Привязываем звук к кнопкам
document.querySelectorAll('.admin-btn, .quick-btn').forEach(btn => {
    btn.addEventListener('click', playClickSound);
});
</script>
@endsection